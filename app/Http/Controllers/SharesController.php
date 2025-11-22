<?php

namespace App\Http\Controllers;

use App\Models\Member;
use App\Models\Transactions;
use App\Services\SmsService;
use Illuminate\Http\Request;

use App\Models\AccountNumber;
use App\Models\SharesAccount;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use function Flasher\Toastr\Prime\toastr;
use App\Notifications\SharesIncreasedNotification;

class SharesController extends Controller
{
    public function index()
    {
        // Get all members
        $members = Member::all();

        // Get shares summary with last transaction
        $shareSummary = DB::table('shares_accounts')
            ->join('account_numbers', 'account_numbers.id', '=', 'shares_accounts.account_number_id')
            ->join('members', 'members.id', '=', 'account_numbers.member_id')
            ->leftJoin('transactions as t', function ($join) {
                $join->on('t.account_number_id', '=', 'account_numbers.id')
                    ->where('t.wallet_type', '=', 'shares')
                    ->whereRaw('t.id = (SELECT id FROM transactions WHERE account_number_id = account_numbers.id AND wallet_type="shares" ORDER BY transaction_date DESC LIMIT 1)');
            })
            ->select(
                DB::raw("CONCAT(members.first_name, ' ', members.last_name) as member_name"),
                'shares_accounts.id as shares_account_id',
                'shares_accounts.balance as total_shares',
                't.amount as last_transaction_amount',
                't.type as last_transaction_type',
                't.transaction_date as last_transaction_date'
            )
            ->orderBy('members.first_name')
            ->get();

        // Calculate totals
        $totalSharesValue = $shareSummary->sum('total_shares');
        $totalShareholders = $shareSummary->count();

        // Active shareholders (balance > 0)
        $activeShareholders = $shareSummary->where('total_shares', '>', 0)->count();

        // Get all shares accounts with member info
        $shares = SharesAccount::with('accountNumber.member')->paginate(10);

        return view('shares.index', compact(
            'members',
            'shareSummary',
            'totalSharesValue',
            'totalShareholders',
            'activeShareholders',
            'shares'
        ));
    }

    // Credit shares method
    public function increaseShares(Request $request)
    {
        // Validate input
        $request->validate([
            'account_number_id' => 'required|exists:account_numbers,id',
            'amount' => 'required|numeric|min:1',
        ]);

        $accountNumberId = $request->account_number_id;
        $amount = $request->amount;

        Log::info("increaseShares START: AccountNumber ID={$accountNumberId}, Amount={$amount}");

        // Fetch account with relationships
        $account = AccountNumber::with('sharesAccount', 'member')->find($accountNumberId);

        if (!$account) {
            Log::error("AccountNumber ID {$accountNumberId} not found.");
            toastr()->error('Account not found.');
            return redirect()->back();
        }

        try {
            // Wrap everything in a DB transaction
            DB::transaction(function () use ($account, $amount) {
                // Fetch or create SharesAccount
                $sharesAccount = $account->sharesAccount ?? SharesAccount::create([
                    'account_number_id' => $account->id,
                    'balance' => 0,
                    'status' => 'active',
                ]);

                $balanceBefore = $sharesAccount->balance;

                // Increment balance
                $sharesAccount->balance += $amount;
                $sharesAccount->save();

                Log::info("SharesAccount updated: ID={$sharesAccount->id}, Before={$balanceBefore}, Credited={$amount}, After={$sharesAccount->balance}");

                // Record transaction
                Transactions::create([
                    'account_number_id' => $account->id,
                    'amount' => $amount,
                    'type' => 'credit',
                    'wallet_type' => 'shares',
                    'balance_before' => $balanceBefore,
                    'balance_after' => $sharesAccount->balance,
                    'reference' => 'Shares credited via dashboard',
                    'transaction_date' => now(),
                ]);

                Log::info("Transaction recorded for SharesAccount ID={$sharesAccount->id}");

                // Send SMS/notification once
                if ($account->member && $account->member->number) {
                    $account->member->notify(new SharesIncreasedNotification($amount, $sharesAccount->balance));
                    Log::info("Shares SMS sent to Member ID={$account->member->id}, Phone={$account->member->number}");
                } else {
                    Log::warning("Member or phone not found for AccountNumber ID={$account->id}");
                }
            });

            toastr()->success('Shares credited successfully!');
            Log::info("increaseShares END: AccountNumber ID={$accountNumberId}");
        } catch (\Exception $e) {
            Log::error("Failed to credit shares for AccountNumber ID={$accountNumberId}: " . $e->getMessage());
            toastr()->error('Failed to credit shares. Please try again.');
        }

        return redirect()->back();
    }


    public function show(Member $member)
    {
        // Fetch member's account number
        $accountNumber = AccountNumber::where('member_id', $member->id)->first();

        if (!$accountNumber) {
            toastr()->error('Account number not found for this member.');
            return redirect()->back();
        }

        // Fetch shares account
        $sharesAccount = SharesAccount::where('account_number_id', $accountNumber->id)->first();

        if (!$sharesAccount) {
            toastr()->error('Shares account not found for this member.');
            return redirect()->back();
        }

        // Fetch transactions
        $transactions = Transactions::where('account_number_id', $accountNumber->id)
            ->where('wallet_type', 'shares')
            ->orderBy('transaction_date', 'desc')
            ->get();

        return view('shares.show', compact('member', 'sharesAccount', 'transactions'));
    }
}
