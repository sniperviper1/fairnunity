<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AccountNumber extends Model
{
    protected $fillable = [
        'member_id',
        'account_number',
    ];

    // Each account belongs to one member
    public function member()
    {
        return $this->belongsTo(Member::class);
    }

    // Each account has **one** shares account
    public function sharesAccount()
    {
        return $this->hasOne(SharesAccount::class, 'account_number_id');
    }

    // Other relationships
    public function transactions()
    {
        return $this->hasMany(Transactions::class, 'account_number_id');
    }

    public function welfareAccounts()
    {
        return $this->hasMany(WelfareAccount::class, 'account_number_id');
    }

    public function specialContributions()
    {
        return $this->hasMany(SpecialContribution::class, 'account_number_id');
    }
}
