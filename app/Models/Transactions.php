<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Transactions extends Model
{
    protected $fillable = [
        'account_number_id',
        'amount',
        'type',
        'wallet_type',
        'balance_before',
        'balance_after',
        'reference',
        'transaction_date',
    ];

    public function accountNumber()
    {
        return $this->belongsTo(AccountNumber::class);
    }

    
}
