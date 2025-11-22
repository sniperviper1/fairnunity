<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class NextOfKin extends Model
{
    protected $table = 'next_of_kin';

    protected $fillable = [
        'member_id',
        'name',
        'date_of_birth',
        'relationship',
        'contact_number',
        'address',
    ];  

    public function member()
    {
        return $this->belongsTo(Member::class);
    }
}
