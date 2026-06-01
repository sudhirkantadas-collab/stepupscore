<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Upload extends Model
{
    protected $fillable = [
        'user_id',
        'title',
        'file',
        'description',
    ];

    protected static function booted(): void
    {
        static::creating(function (Upload $upload) {
            $upload->user_id = auth()->id(); 
        });
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}