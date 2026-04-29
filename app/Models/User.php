<?php

namespace App\Models;

use App\Enums\Department;
use App\Enums\Designation;
use App\Enums\Gender;
use App\Enums\UserRole;
use App\Enums\UserStatus;
use Filament\Models\Contracts\HasName;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Mattiverse\Userstamps\Traits\Userstamps;

class User extends Authenticatable implements HasName
{
    use HasFactory, Notifiable, SoftDeletes, Userstamps;

    protected $fillable = [
        'first_name',
        'last_name',
        'email',
        'user_role',
        'employee_code',
        'department',
        'designation',
        'password',
        'mobile_number',
        'date_of_birth',
        'gender',
        'aadhaar_number',
        'pan_number',
        'state',
        'city',
        'address',
        'status', // ✅ Added — required for activate/suspend actions to work
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $appends = [
        'full_name',
    ];

    public function getFullNameAttribute(): string
    {
        return $this->first_name . ' ' . $this->last_name;
    }

    public function getNameAttribute(): string
    {
        return $this->getFullNameAttribute();
    }

    public function getFilamentName(): string
    {
        return $this->getFullNameAttribute();
    }

    // ──────────────────────────────────────────
    // Role Helpers
    // ──────────────────────────────────────────

    public function isAdmin(): bool
    {
        return $this->user_role === UserRole::ADMIN;
    }

    public function isHR(): bool
    {
        return $this->user_role === UserRole::HR;
    }

    public function isExecutive(): bool
    {
        return $this->user_role === UserRole::EXECUTIVE;
    }

    public function isBanker(): bool
    {
        return $this->user_role === UserRole::BANKER;
    }

    public function isPartner(): bool
    {
        return $this->user_role === UserRole::PARTNER;
    }

    // ──────────────────────────────────────────
    // Status Helpers
    // ──────────────────────────────────────────

    public function isActive(): bool
    {
        return $this->status === UserStatus::ACTIVE;
    }

    public function isInactive(): bool
    {
        return $this->status === UserStatus::INACTIVE;
    }

    public function isSuspended(): bool
    {
        return $this->status === UserStatus::SUSPENDED;
    }

    public function canLogin(): bool
    {
        return $this->status->canLogin(); // delegates to UserStatus enum
    }

    // ──────────────────────────────────────────
    // Casts
    // ──────────────────────────────────────────

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password'          => 'hashed',
            'date_of_birth'     => 'datetime',
            'user_role'         => UserRole::class,
            'department'        => Department::class,
            'designation'       => Designation::class,
            'gender'            => Gender::class,
            'status'            => UserStatus::class,
        ];
    }
}