<?php
namespace App\Services;

use App\Models\Member;
use App\Models\AccountNumber;
use App\Models\MemberAccount;
use App\Models\SharesAccount;
use App\Models\WelfareAccount;
use Illuminate\Support\Facades\DB;
use App\Models\SpecialContribution;

class MemberAccountService
{
    /**
     * Generate a unique 16-digit account number
     */
    public function generateAccountNumber(): string
    {
        $prefix = '621821'; // numeric version of FAIR&UNITY
        $datePart = now()->format('ymd');

        $lastAccount = AccountNumber::where('account_number', 'like', $prefix . $datePart . '%')
            ->orderBy('account_number', 'desc')
            ->first();

        $nextSequence = $lastAccount
            ? intval(substr($lastAccount->account_number, -4)) + 1
            : 1;

        $sequencePart = str_pad($nextSequence, 4, '0', STR_PAD_LEFT);

        return $prefix . $datePart . $sequencePart;
    }

    /**
     * Create all accounts for a member
     */
    public function createMemberAccounts(Member $member)
    {
        DB::transaction(function () use ($member) {

            // 1️⃣ Create AccountNumber record
            $accountNumberStr = $this->generateAccountNumber();
            $accountNumber = AccountNumber::create([
                'member_id' => $member->id,
                'account_number' => $accountNumberStr,
            ]);

            // 2️⃣ Create general member account
            MemberAccount::create([
                'member_id' => $member->id,
                'account_number_id' => $accountNumber->id,
                'balance' => 0,
                'status' => 'active',
            ]);

            // 3️⃣ Create specific wallets
            WelfareAccount::create(['account_number_id' => $accountNumber->id, 'balance' => 0]);
            SharesAccount::create(['account_number_id' => $accountNumber->id, 'balance' => 50]);
            SpecialContribution::create(['account_number_id' => $accountNumber->id, 'balance' => 0]);
        });
    }
}
