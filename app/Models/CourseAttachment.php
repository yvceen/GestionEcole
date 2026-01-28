<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CourseAttachment extends Model
{
    protected $fillable = [
        'school_id',
        'course_id',
        'original_name',
        'path',
        'mime',
        'size',
    ];

    public function course()
    {
        return $this->belongsTo(Course::class);
    }
}
