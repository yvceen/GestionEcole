<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SchoolLife extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'status',
        'date',
    ];

    protected $casts = [
        'date' => 'date',
    ];
}
