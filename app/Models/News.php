<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class News extends Model
{
    use HasFactory;

    protected $fillable = [
        'school_id',
        'scope',
        'classroom_id',
        'title',
        'status',
        'date',
    ];

    protected $casts = [
        'date' => 'date',
    ];
}
