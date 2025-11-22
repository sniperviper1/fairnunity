<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Notifications\Notifiable;


class Member extends Model
{
    use HasFactory, Notifiable;
    protected $fillable = [
        'membershipId',
        'first_name',
        'middle_name',
        'last_name',
        'date_of_birth',
        'gender',
        'email',
        'number',
        'address',
        'membership_type',
        'gps_address',
        'card_type',
        'card_number',
        'nationality',
        'city_town',
        'religion',
        'occupation',
        'marital_status',
        'passport_photo',
    ];
    public function nextOfKin()
    {
        return $this->hasMany(NextOfKin::class, 'member_id');
    }
    public function parentInfo()
    {
        return $this->hasOne(ParentInfo::class, 'member_id');
    }

    public function accountNumber()
    {
        return $this->hasOne(AccountNumber::class, 'member_id');
    }

    public function memberAccount()
    {
        return $this->hasOne(MemberAccount::class, 'member_id');
    }

    public function welfareAccount()
{
    return $this->hasOneThrough(
        WelfareAccount::class,  // Final table
        AccountNumber::class,   // Intermediate table
        'member_id',            // Foreign key on intermediate table pointing to Members
        'account_number_id',    // Foreign key on final table pointing to AccountNumber
        'id',                   // Local key on Members
        'id'                    // Local key on AccountNumber
    );
}

    public function sharesAccount()
    {
        return $this->hasOneThrough(SharesAccount::class, AccountNumber::class, 'member_id', 'account_number_id', 'id', 'id');
    }

    public function specialContribution()
    {
        return $this->hasOneThrough(SpecialContribution::class, AccountNumber::class, 'member_id', 'account_number_id', 'id', 'id');
    }
}
