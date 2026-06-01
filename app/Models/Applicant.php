<?php

namespace App\Models;

use App\Enums\ApplicantStatus;
use App\Enums\Gender;
use App\Enums\UserRole;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Mattiverse\Userstamps\Traits\Userstamps;

class Applicant extends Model
{
    use HasFactory, SoftDeletes, Userstamps;

    protected $fillable = [
        'applicant_code',
        'applicant_name',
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
        'department',
        'job_role',
        'job_type',
        'date_of_birth',
        'gender',
        'aadhaar_number',
        'pan_number',
    ];

    protected function casts(): array
    {
        return [
            'apply_date'      => 'datetime',
            'date_of_joining' => 'datetime',
            'date_of_birth'   => 'date',
            'salary'          => 'decimal:2',
            'status'          => ApplicantStatus::class,
            'gender'          => Gender::class,
        ];
    }

    /*
    |--------------------------------------------------------------------------
    | Relationships
    |--------------------------------------------------------------------------
    */

    public function employee()
    {
        return $this->hasOne(Employee::class);
    }

    /*
    |--------------------------------------------------------------------------
    | Booted
    |--------------------------------------------------------------------------
    */

    protected static function booted(): void
    {
        // ✅ Auto-generate applicant_code before creating
        static::creating(function (Applicant $applicant): void {
            if (empty($applicant->applicant_code)) {
                $applicant->applicant_code = static::generateApplicantCode();
            }
        });

        static::updated(function (Applicant $applicant) {
            if (! $applicant->wasChanged('status')) {
                return;
            }

            // ✅ When appointment letter is sent → create employee + activate partner
            if ($applicant->status === ApplicantStatus::APPOINTMENT_LETTER_SENT) {

                if (! $applicant->employee()->exists()) {
                    $applicant->createEmployee();
                }

                // Sync partner status to APPOINTMENT_LETTER_SENT (activated)
                Partner::where('partner_code', $applicant->applicant_code)
                    ->update(['status' => ApplicantStatus::APPOINTMENT_LETTER_SENT]);
            }
        });
    }

    /*
    |--------------------------------------------------------------------------
    | Methods
    |--------------------------------------------------------------------------
    */

    public static function generateApplicantCode(): string
    {
        $latest = static::withTrashed()  // include soft-deleted so codes never repeat
            ->lockForUpdate()            // prevent race condition on concurrent inserts
            ->max('id') ?? 0;

        $next = $latest + 1;

        return 'SSA-' . str_pad($next, 4, '0', STR_PAD_LEFT);
    }

    public function createEmployee(): Employee
    {
        $lastEmployee = Employee::withTrashed()->latest('id')->first();
        $nextNumber   = $lastEmployee ? ((int) substr($lastEmployee->employee_code, 4)) + 1 : 1;
        $employeeCode = 'EMP-' . str_pad($nextNumber, 4, '0', STR_PAD_LEFT);

        $employee = Employee::create([
            'employee_code'   => $employeeCode,
            'applicant_id'    => $this->id,
            'employee_name'   => $this->applicant_name,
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

        $this->createUser($employeeCode);

        return $employee;
    }

    // public function createUser(string $employeeCode): User
    // {
    //     $nameParts = explode(' ', trim($this->applicant_name), 2);
    //     $firstName = $nameParts[0];
    //     $lastName  = $nameParts[1] ?? $nameParts[0];

    //     return User::create([
    //         'first_name'     => $firstName,
    //         'last_name'      => $lastName,
    //         'email'          => $this->email_id,
    //         'employee_code'  => $employeeCode,
    //         'department'     => $this->department,
    //         'designation'    => $this->job_role,
    //         'mobile_number'  => $this->mobile_number,
    //         'date_of_birth'  => $this->date_of_birth,
    //         'gender'         => $this->gender,
    //         'aadhaar_number' => $this->aadhaar_number,
    //         'pan_number'     => $this->pan_number,
    //         'state'          => $this->state,
    //         'city'           => $this->city,
    //         'address'        => $this->address,
    //         'user_role'      => UserRole::tryFrom($this->job_role) ?? UserRole::EXECUTIVE,
    //         'password'       => bcrypt('Welcome@123'),
    //     ]);
    // }
    public function createUser(string $employeeCode): User
{
    $nameParts = explode(' ', trim($this->applicant_name), 2);
    $firstName = $nameParts[0];
    $lastName  = $nameParts[1] ?? $nameParts[0];

    // Safely resolve job_role string value
    $jobRoleValue = is_string($this->job_role)
        ? $this->job_role
        : $this->job_role->value;

    // Safely resolve department string value
    $departmentValue = is_string($this->department)
        ? $this->department
        : $this->department->value;

    return User::create([
        'first_name'     => $firstName,
        'last_name'      => $lastName,
        'email'          => $this->email_id,
        'employee_code'  => $employeeCode,
        'department'     => \App\Enums\Department::tryFrom($departmentValue),
        'designation'    => $this->mapJobRoleToDesignation($jobRoleValue),
        'mobile_number'  => $this->mobile_number,
        'date_of_birth'  => $this->date_of_birth,
        'gender'         => $this->gender,
        'aadhaar_number' => $this->aadhaar_number,
        'pan_number'     => $this->pan_number,
        'state'          => $this->state,
        'city'           => $this->city,
        'address'        => $this->address,
        'user_role'      => UserRole::tryFrom($jobRoleValue) ?? UserRole::EXECUTIVE,
        'password'       => bcrypt('Welcome@123'),
    ]);
}

private function mapJobRoleToDesignation(string $value): ?\App\Enums\Designation
{
    return match ($value) {
        'admin'           => \App\Enums\Designation::HUMAN_RESOURCES,
        'hr'              => \App\Enums\Designation::HUMAN_RESOURCES,
        'banker'          => \App\Enums\Designation::EXECUTIVE,
        'manager'         => \App\Enums\Designation::MANAGER,
        'business_head'   => \App\Enums\Designation::BUSINESS_HEAD,
        'human_resources' => \App\Enums\Designation::HUMAN_RESOURCES,
        'executive'       => \App\Enums\Designation::EXECUTIVE,
        'channel_partner' => \App\Enums\Designation::CHANNEL_PARTNER,
        'partner'         => \App\Enums\Designation::PARTNER,
        'telecaller'      => \App\Enums\Designation::TELECALLER,
        default           => null,
    };
}
}