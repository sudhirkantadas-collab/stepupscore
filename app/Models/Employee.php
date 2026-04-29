<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Mattiverse\Userstamps\Traits\Userstamps;

class Employee extends Model
{
    use HasFactory, SoftDeletes, Userstamps;

    protected $fillable = [
        'employee_code',
        'applicant_id',
        'employee_name',
        'position',
        'department',
        'job_role',
        'job_type',
        'branch_name',
        'city',
        'state',
        'location',
        'experience',
        'email_id',
        'mobile_number',
        'address',
        'date_of_joining',
        'salary',
    ];

    protected function casts(): array
    {
        return [
            'date_of_joining' => 'datetime',
            'salary' => 'decimal:2',
        ];
    }

    public function applicant()
    {
        return $this->belongsTo(Applicant::class);
    }
}