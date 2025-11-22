<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ParentInfo extends Model
{
    protected $fillable = [
        'member_id',
        'father_name',
        'father_status',
        'father_replacement',
        'father_address',
        'mother_name',
        'mother_status',
        'mother_replacement',
        'mother_address',

    ];

    public function member()
    {
        return $this->belongsTo(Member::class);
    }
}
