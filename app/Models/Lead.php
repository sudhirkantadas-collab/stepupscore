<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Lead extends Model
{
    protected $fillable = [
        'telecaller_id',
        'partner_id',   // 👈 added
        'file',
        'lead_date',
    ];

    public function telecaller()
    {
        return $this->belongsTo(User::class, 'telecaller_id');
    }

    public function partner()
    {
        return $this->belongsTo(User::class, 'partner_id'); // 👈 added
    }
}