<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;

class Telecaller extends Model
{
    protected $fillable = [
    'customer_name',
    'mobile_number',
    'email',
    'address',
    'current_civil_score',
    'gender',
    'occupation',
    'annual_income',
    'status',           
     'partner_id', 
    'employee_code',
    'created_by',
];

    protected static function booted(): void
    {
        static::creating(function (Telecaller $telecaller) {
            if (Auth::check()) {
                $user = Auth::user();
                $telecaller->employee_code = $user->employee_code;
                $telecaller->created_by    = $user->id;
            }
        });
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }
        public function partner()
    {
        return $this->belongsTo(User::class, 'partner_id'); 
    }
}