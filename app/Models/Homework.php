<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Homework extends Model
{
    // 🔴 هذا هو السطر اللي كان ناقص
    protected $table = 'homeworks';

    protected $fillable = [
        'school_id',
        'classroom_id',
        'teacher_id',
        'title',
        'description',
        'due_at',
        'created_at',
        'updated_at',
    ];

    protected $casts = [
        'due_at' => 'datetime',
    ];
}
