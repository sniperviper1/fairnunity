<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SpecialContribution extends Model
{
    protected $fillable = [
        'account_number_id',
        'balance',
        'status',
    ];

    public function accountNumber()
    {
        return $this->belongsTo(AccountNumber::class);
    }

    public function transactions()
    {
        return $this->hasMany(Transactions::class, 'account_number_id');
    }
}
