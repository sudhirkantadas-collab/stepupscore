<?php

namespace App\Models;

use App\Enums\ApplicantStatus;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Applicant extends Model
{
    use HasFactory;

    protected $fillable = [
        'applicant_code',
        'name',
        'position',
        'apply_date',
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
        'status',
    ];

    protected function casts(): array
    {
        return [
            'apply_date' => 'datetime',
            'date_of_joining' => 'datetime',
            'salary' => 'decimal:2',
            'status' => ApplicantStatus::class,
        ];
    }
}
