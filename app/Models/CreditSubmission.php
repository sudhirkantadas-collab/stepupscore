<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CreditSubmission extends Model
{
    protected $fillable = [
        'name',
        'date_of_birth',
        'pan_number',
        'mobile',
        'email',
        'address',
        'proposer_type',
        'proposer_value',
        'report_proposer_type',
        'report_proposer_value',
        'report_path',
        'consent',
        'status',
        'admin_notes',
    ];
 
    protected $casts = [
        'date_of_birth' => 'date',
        'consent'       => 'boolean',
    ];
 
    public function getStatusColorAttribute(): string
    {
        return match($this->status) {
            'pending'   => 'warning',
            'in_review' => 'info',
            'completed' => 'success',
            'rejected'  => 'danger',
            default     => 'gray',
        };
    }
}