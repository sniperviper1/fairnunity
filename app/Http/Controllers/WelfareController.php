<?php

namespace App\Http\Controllers;

use App\Models\Member;
use App\Models\Members;
use App\Models\Transactions;
use Illuminate\Http\Request;

use App\Models\AccountNumber;
use App\Models\WelfareAccount;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use function Flasher\Toastr\Prime\toastr;
use App\Notifications\WelfareCreditNotification;

class WelfareController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->input('search');

        // Welfare statistics
        $totalWelfareValue = WelfareAccount::sum('balance');
        $totalWelfareAccounts = WelfareAccount::count();
        $activeWelfareAccounts = WelfareAccount::where('status', 'active')->count();

        // Search members by account number or phone number
        $members = Member::with('accountNumber')
            ->when($search, function ($query, $search) {
                $query->where('number', 'like', "%{$search}%")
                    ->orWhereHas('accountNumber', function ($q) use ($search) {
                        $q->where('account_number', 'like', "%{$search}%");
                    });
            })
            ->get()
            ->filter(fn($member) => $member->accountNumber !== null); // Only members with account

        // Welfare accounts with member info
        $welfareAccounts = WelfareAccount::with('accountNumber.member')
            ->orderBy('updated_at', 'desc')
            ->paginate(10);

        return view('welfare.index', compact(
            'members',
            'totalWelfareValue',
            'totalWelfareAccounts',
            'activeWelfareAccounts',
            'welfareAccounts',
            'search'
        ));
    }



    public function creditWelfare(Request $request)
    {
        $request->validate([
            'member_id' => 'required|exists:members,id',
            'account_number_id' => 'required|exists:account_numbers,id',
            'amount' => 'required|numeric|min:1',
        ]);

        $memberId = $request->member_id;
        $accountNumberId = $request->account_number_id;
        $amount = $request->amount;

        Log::info("Welfare credit START: MemberID={$memberId}, AccountNumberID={$accountNumberId}, Amount={$amount}");

        // Fetch Account with member + welfareAccount
        $account = AccountNumber::with('welfareAccount', 'member')
            ->where('id', $accountNumberId)
            ->where('member_id', $memberId)
            ->first();

        if (!$account) {
            Log::error("AccountNumber {$accountNumberId} does not belong to Member {$memberId}");
            toastr()->error('Selected account does not belong to this member.');
            return redirect()->back();
        }

        try {
            DB::transaction(function () use ($account, $amount) {

                // create or get welfare account
                $welfareAccount = $account->welfareAccount
                    ?? WelfareAccount::create([
                        'account_number_id' => $account->id,
                        'balance' => 0,
                        'status' => 'active',
                    ]);

                $before = $welfareAccount->balance;
                $welfareAccount->balance += $amount;
                $welfareAccount->save();

                Log::info("WelfareAccount updated: ID={$welfareAccount->id}, Before={$before}, After={$welfareAccount->balance}");

                // record transaction
                Transactions::create([
                    'account_number_id' => $account->id,
                    'amount' => $amount,
                    'type' => 'credit',
                    'wallet_type' => 'welfare',
                    'balance_before' => $before,
                    'balance_after' => $welfareAccount->balance,
                    'transaction_date' => now(),
                ]);

                Log::info("Welfare transaction recorded for AccountNumber {$account->id}");

                // SMS notification
                if ($account->member && $account->member->number) {
                    $account->member->notify(
                        new WelfareCreditNotification($amount, $welfareAccount->balance)
                    );
                    Log::info("Welfare SMS sent to Member ID {$account->member->id}");
                } else {
                    Log::warning("No phone number found for member {$account->member_id}");
                }
            });

            toastr()->success('Welfare credited successfully!');
            Log::info("Welfare credit END: AccountNumber ID {$accountNumberId}");
        } catch (\Exception $e) {
            Log::error("Error crediting welfare: " . $e->getMessage());
            toastr()->error('Failed to credit welfare. Try again.');
            return redirect()->back();
        }

        return redirect()->route('welfare.index');
    }

    public function show($memberId)
    {
        //fetch member's account number
        $accountNumber = AccountNumber::where('member_id', $memberId)->first();
        if (!$accountNumber) {
            toastr()->error('Account number not found for this member.');
            return redirect()->back();
        }

        //fetch welfare account
        $welfareAccount = WelfareAccount::where('account_number_id', $accountNumber->id)->first();
        if (!$welfareAccount) {
            toastr()->error('Welfare account not found for this member.');
            return redirect()->back();
        }

        //fetch transactions
        $transactions = Transactions::where('account_number_id', $accountNumber->id)
            ->where('wallet_type', 'welfare')
            ->orderBy('transaction_date', 'desc')
            ->get();

        return view('welfare.show', compact('memberId', 'welfareAccount', 'transactions'));
    }



    // Search members by account number or member number

    // WelfareController.php
    public function searchMembers(Request $request)
    {
        $q = trim($request->q);

        if (!$q || strlen($q) < 2) {
            return response()->json([]);
        }

        $members = Member::with('accountNumber')
            ->where('number', 'like', "%{$q}%")
            ->whereHas('accountNumber') // only members with account_number
            ->limit(10)
            ->get()
            ->map(function ($m) {
                return [
                    'id' => $m->id,
                    'number' => $m->number,
                    'account_number' => $m->accountNumber->account_number ?? null,
                    'account_number_id' => $m->accountNumber->id ?? null,
                ];
            });

        return response()->json($members);
    }









    // public function searchMembers(Request $request)
    // {
    //     $q = $request->query('q');

    //     // Get raw data to see what's actually in the database
    //     $directMembers = Member::where('number', 'like', "%{$q}%")
    //         ->select('id', 'first_name', 'last_name', 'number')
    //         ->get();

    //     $directAccounts = DB::table('account_numbers')
    //         ->where('account_number', 'like', "%{$q}%")
    //         ->get();

    //     // Get the SQL query being generated
    //     $query = Member::leftJoin('account_numbers', 'account_numbers.member_id', '=', 'members.id')
    //         ->where(function($query) use ($q) {
    //             $query->where('members.number', 'like', "%{$q}%")
    //                   ->orWhere('account_numbers.account_number', 'like', "%{$q}%");
    //         })
    //         ->select('members.*', 'account_numbers.id as account_number_id', 'account_numbers.account_number');

    //     $sql = $query->toSql();
    //     $bindings = $query->getBindings();

    //     return response()->json([
    //         'search_term' => $q,
    //         'sql_query' => $sql,
    //         'bindings' => $bindings,
    //         'direct_members_found' => $directMembers,
    //         'direct_accounts_found' => $directAccounts,
    //         'joined_results' => $query->get(),
    //     ]);
    // }



}
