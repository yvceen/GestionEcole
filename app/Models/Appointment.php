<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Appointment extends Model
{
    protected $fillable = [
        'school_id',
        'parent_id',
        'parent_name',
        'parent_phone',
        'parent_email',
        'title',
        'message',
        'scheduled_at',
        'status',
        'admin_notes',
    ];

    protected $casts = [
        'scheduled_at' => 'datetime',
    ];
}