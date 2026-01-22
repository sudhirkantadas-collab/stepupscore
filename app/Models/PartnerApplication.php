<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PartnerApplication extends Model
{
        protected $fillable = [
        'profile_type',
        'first_name',
        'last_name',
        'mobile',
        'email',
        'pan',
        'aadhaar',
        'dob',
        'gender',
        'company_name',
        'authorized_person',
        'pan_file',
        'aadhaar_file',
        'photo'
    ];
}
