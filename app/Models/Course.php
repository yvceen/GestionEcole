<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Course extends Model
{
    protected $table = 'courses';

    protected $fillable = [
        'school_id',
        'classroom_id',
        'teacher_id',
        'created_by_user_id',
        'title',
        'description',
        'published_at',
        'status',
        'approved_at',
        'approved_by',
        'rejected_at',
        'rejected_by',
        'file',
    ];

    protected $casts = [
        'published_at' => 'datetime',
        'approved_at' => 'datetime',
        'rejected_at' => 'datetime',
    ];

    public function classroom()
    {
        return $this->belongsTo(Classroom::class);
    }

    public function teacher()
    {
        return $this->belongsTo(User::class, 'teacher_id');
    }

    public function attachments()
    {
        return $this->hasMany(CourseAttachment::class, 'course_id');
    }
}
