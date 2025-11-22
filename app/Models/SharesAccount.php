<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SharesAccount extends Model
{
    protected $fillable = [
        'account_number_id',
        'balance',
        'status',
    ];

    /**
     * The account number this shares account belongs to
     */
    public function accountNumber()
    {
        return $this->belongsTo(AccountNumber::class);
    }

    /**
     * Transactions related to this shares account
     */
    public function transactions()
    {
        return $this->hasMany(Transactions::class, 'account_number_id');
    }

    /**
     * The member who owns this shares account
     */
    // AccountNumber.php
    public function member()
    {
        return $this->belongsTo(Member::class, 'member_id', 'id'); // only if member_id exists
    }
}
