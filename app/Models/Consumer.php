<?php

namespace App\Models;

use App\Enums\ConsumerCibilReportStatus;
use App\Enums\ConsumerStatus;
use App\Enums\Gender;
use Filament\Models\Contracts\HasName;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Mattiverse\Userstamps\Traits\Userstamps;

class Consumer extends Authenticatable implements HasName
{
    use HasFactory, Notifiable, SoftDeletes, Userstamps;

    protected $fillable = [
        'email_id',
        'email_verified_at',
        'mobile_number',
        'first_name',
        'last_name',
        'city',
        'state',
        'address',
        'pin_code',
        'date_of_birth',
        'gender',
        'occupation',
        'nominee_name',
        'nominee_dob',
        'nominee_relation',
        'utm_source',
        'utm_medium',
        'utm_campaign',
        'referred_by',
        'is_verified',
        'status',
        'aadhaar_number',
        'aadhaar_document',
        'pan_number',
        'pan_document',
        'other_document_name',
        'other_document_file',
        'cibil_document',
        'cibil_parse_status',
        'cibil_parse_data',
    ];

    protected $appends = [
        'full_name',
        'unique_id',
    ];

    public function getUniqueIdAttribute(): string
    {
        return str_pad(strval($this->id), 6, '0', STR_PAD_LEFT);
    }

    public function getFullNameAttribute(): string
    {
        if (! $this->first_name && ! $this->last_name) {
            return $this->mobile_number;
        }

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

    public function isProfileComplete(): bool
    {
        $requiredFields = [
            'first_name',
            'last_name',
            'city',
            'state',
            'pin_code',
            'date_of_birth',
            'gender',
        ];

        foreach ($requiredFields as $field) {
            if (empty($this->$field)) {
                return false;
            }
        }

        return true;
    }

    protected function casts(): array
    {
        return [
            'aadhaar_document' => 'array',
            'pan_document' => 'array',
            'email_verified_at' => 'datetime',
            'date_of_birth' => 'date',
            'nominee_dob' => 'date',
            'gender' => Gender::class,
            'status' => ConsumerStatus::class,
            'cibil_parse_status' => ConsumerCibilReportStatus::class,
            'cibil_parse_data' => 'array',
        ];
    }
}
