<?php

namespace App\Models;

use App\Enums\ApplicantStatus;
use App\Enums\Department;
use App\Enums\Gender;
use App\Enums\UserRole;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Partner extends Model
{
    protected $fillable = [
        'partner_code',
        'partner_name',
        'partner_type',   // ← make sure this is in fillable
        'refer_id',
        'position',
        'department',
        'job_role',
        'job_type',
        'apply_date',
        'date_of_birth',
        'gender',
        'aadhaar_number',
        'pan_number',
        'branch_name',
        'city',
        'state',
        'location',
        'experience',
        'email_id',
        'mobile_number',
        'address',
        'status',
        'date_of_joining',
        'salary',
        'created_by',
        'updated_by',
    ];

    protected $casts = [
        'refer_id'        => 'integer',   // ← added: ensures int comparison with auth()->id()
        'apply_date'      => 'date',
        'date_of_birth'   => 'date',
        'date_of_joining' => 'date',
        'salary'          => 'decimal:2',
        'status'          => ApplicantStatus::class,
        'department'      => Department::class,
        'gender'          => Gender::class,
    ];

    /*
    |--------------------------------------------------------------------------
    | Relationships
    |--------------------------------------------------------------------------
    */

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function editor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'updated_by');
    }

    public function executive(): BelongsTo
    {
        return $this->belongsTo(User::class, 'refer_id');
    }

    public function applicant(): HasOne
    {
        return $this->hasOne(Applicant::class, 'applicant_code', 'partner_code');
    }

    /*
    |--------------------------------------------------------------------------
    | Booted
    |--------------------------------------------------------------------------
    */

    protected static function booted(): void
    {
        static::created(function (Partner $partner) {
            if ($partner->partner_type === 'bank') {
                // Bank → create employee + user directly (skip applicant flow)
                $partner->createEmployeeForBank();
            } else {
                // Person → existing flow (applicant → employee → user)
                if (! Applicant::where('applicant_code', $partner->partner_code)->exists()) {
                    $partner->createApplicant();
                }
            }
        });
    }

    public static function generatePartnerCode(): string
    {
        $last = static::query()
            ->where('partner_code', 'like', 'SSP-%')
            ->orderByDesc('id')
            ->first();

        $nextNumber = $last
            ? ((int) substr($last->partner_code, 4)) + 1
            : 1;

        return 'SSP-' . str_pad($nextNumber, 4, '0', STR_PAD_LEFT);
    }

    /*
    |--------------------------------------------------------------------------
    | Methods
    |--------------------------------------------------------------------------
    */

    public function createApplicant(): Applicant
    {
        return Applicant::create([
            'applicant_code'  => $this->partner_code,
            'applicant_name'  => $this->partner_name,
            'position'        => $this->position,
            'department'      => $this->department,
            'job_role'        => $this->job_role,
            'job_type'        => $this->job_type,
            'apply_date'      => $this->apply_date,
            'date_of_birth'   => $this->date_of_birth,
            'gender'          => $this->gender,
            'aadhaar_number'  => $this->aadhaar_number,
            'pan_number'      => $this->pan_number,
            'branch_name'     => $this->branch_name,
            'city'            => $this->city,
            'state'           => $this->state,
            'location'        => $this->location,
            'experience'      => $this->experience,
            'email_id'        => $this->email_id,
            'mobile_number'   => $this->mobile_number,
            'address'         => $this->address,
            'date_of_joining' => $this->date_of_joining,
            'salary'          => $this->salary,
            'status'          => ApplicantStatus::INITIATED,
        ]);
    }

    public function createEmployeeForBank(): Employee
    {
        $lastEmployee = Employee::withTrashed()->latest('id')->first();
        $nextNumber   = $lastEmployee ? ((int) substr($lastEmployee->employee_code, 4)) + 1 : 1;
        $employeeCode = 'EMP-' . str_pad($nextNumber, 4, '0', STR_PAD_LEFT);

        $employee = Employee::create([
            'employee_code'   => $employeeCode,
            'employee_name'   => $this->partner_name,
            'position'        => $this->position,
            'department'      => $this->department,
            'job_role'        => $this->job_role,
            'job_type'        => $this->job_type,
            'branch_name'     => $this->branch_name,
            'city'            => $this->city,
            'state'           => $this->state,
            'location'        => $this->location,
            'experience'      => $this->experience,
            'email_id'        => $this->email_id,
            'mobile_number'   => $this->mobile_number,
            'address'         => $this->address,
            'date_of_joining' => $this->date_of_joining,
            'salary'          => $this->salary,
        ]);

        $this->createUserForBank($employeeCode);

        return $employee;
    }

    public function createUserForBank(string $employeeCode): User
    {
        $jobRole = $this->job_role instanceof \BackedEnum
            ? $this->job_role->value
            : $this->job_role;

        $nameParts = explode(' ', trim($this->partner_name), 2);
        $firstName = $nameParts[0];
        $lastName  = $nameParts[1] ?? $nameParts[0];

        return User::create([
            'first_name'     => $firstName,
            'last_name'      => $lastName,
            'email'          => $this->email_id,
            'employee_code'  => $employeeCode,
            'department'     => $this->department,
            'designation'    => $jobRole,
            'mobile_number'  => $this->mobile_number,
            'date_of_birth'  => $this->date_of_birth,
            'gender'         => $this->gender,
            'aadhaar_number' => $this->aadhaar_number,
            'pan_number'     => $this->pan_number,
            'state'          => $this->state,
            'city'           => $this->city,
            'address'        => $this->address,
            'user_role'      => UserRole::tryFrom($jobRole) ?? UserRole::EXECUTIVE,
            'password'       => bcrypt('Welcome@123'),
        ]);
    }
}