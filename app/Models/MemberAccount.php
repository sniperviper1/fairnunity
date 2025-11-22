<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MemberAccount extends Model
{
    protected $fillable = [
        'member_id',
        'account_number_id',
        'balance',
        'status',
    ];

    public function member()
    {
        return $this->belongsTo(Member::class);
    }
    public function accountNumber()
    {
        return $this->belongsTo(AccountNumber::class);
    }
    
}
