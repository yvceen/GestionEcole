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
        'title',
        'description',
        'file', // خليها حتى إلا ما كنستعملوهاش
    ];

    // ✅ Relations

    public function classroom()
    {
        return $this->belongsTo(Classroom::class);
    }

    public function teacher()
    {
        return $this->belongsTo(User::class, 'teacher_id');
    }

    // ✅ هذا هو اللي ناقص عندك وسبب الخطأ
    public function attachments()
    {
        return $this->hasMany(CourseAttachment::class, 'course_id');
    }
}
