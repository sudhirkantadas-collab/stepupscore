<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Lead extends Model
{
    protected $fillable = [
        'telecaller_id',
        'file',
        'lead_date',
    ];

    public function telecaller()
    {
        return $this->belongsTo(User::class, 'telecaller_id');
    }
}
