<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Concerns\BelongsToSchool;

class Grade extends Model
{
    use BelongsToSchool;

    protected $fillable = [
        'school_id',
        'student_id',
        'classroom_id',
        'teacher_id',
        'subject_id',
        'assessment_id',
        'score',
        'max_score',
        'comment',
    ];

    protected $casts = [
        'score'     => 'decimal:2',
        'max_score' => 'integer',
    ];

    public function student()
    {
        return $this->belongsTo(Student::class);
    }

    public function classroom()
    {
        return $this->belongsTo(Classroom::class);
    }

    public function teacher()
    {
        return $this->belongsTo(User::class, 'teacher_id');
    }

    public function subject()
    {
        return $this->belongsTo(Subject::class);
    }

    public function assessment()
    {
        return $this->belongsTo(Assessment::class);
    }
}