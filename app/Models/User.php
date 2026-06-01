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
use Illuminate\Support\Facades\Hash; // ✅ Use facade, not bare Hash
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
        'status',
        'otp',
        'otp_expires_at',
    ];

    protected $hidden = [
        'password',
        'remember_token',
        'otp',           // ✅ Never expose hashed OTP in API responses / serialization
    ];

    protected $appends = [
        'full_name',
    ];

    // ──────────────────────────────────────────
    // Casts
    // ──────────────────────────────────────────

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password'          => 'hashed',
            'date_of_birth'     => 'datetime',
            'otp_expires_at'    => 'datetime',   // ✅ Moved here with other datetimes
            'user_role'         => UserRole::class,
            'department'        => Department::class,
            'designation'       => Designation::class,
            'gender'            => Gender::class,
            'status'            => UserStatus::class,
        ];
    }

    // ──────────────────────────────────────────
    // Accessors
    // ──────────────────────────────────────────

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
        return $this->status->canLogin();
    }

    // ──────────────────────────────────────────
    // OTP Helpers
    // ──────────────────────────────────────────

    public function generateOtp(): string
    {
        $otp = str_pad(random_int(0, 999999), 6, '0', STR_PAD_LEFT);

        $this->update([
            'otp'            => Hash::make($otp), // ✅ Hash facade, consistent with isOtpValid
            'otp_expires_at' => now()->addMinutes(10),
        ]);

        return $otp;
    }

    public function isOtpValid(string $otp): bool
    {
        return $this->otp_expires_at?->isFuture()
            && Hash::check($otp, $this->otp);
    }

    public function clearOtp(): void
    {
        $this->update([
            'otp'            => null,
            'otp_expires_at' => null,
        ]);
    }
}