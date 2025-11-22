<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WelfareAccount extends Model
{
    protected $fillable = [
        'account_number_id',
        'balance',
        'status',
    ];

    public function accountNumber()
    {
        return $this->hasOne(AccountNumber::class, 'id', 'account_number_id');
    }

    public function transactions()
    {
        return $this->hasMany(Transactions::class, 'account_number_id');
    }

    public function member()
    {
        return $this->belongsTo(Member::class, 'member_id', 'id'); // only if member_id exists
    }
}
