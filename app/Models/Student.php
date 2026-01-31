<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Concerns\BelongsToSchool;
use Illuminate\Database\Eloquent\Relations\HasMany;
class Student extends Model
{
    use BelongsToSchool;
    use HasFactory, BelongsToSchool;
   
    protected $fillable = [
        'school_id',
        'full_name',
        'birth_date',
        'gender',
        'parent_user_id',
        'classroom_id',
    ];

    public function parentUser()
    {
        return $this->belongsTo(User::class, 'parent_user_id');
    }

    public function classroom()
    {
        return $this->belongsTo(\App\Models\Classroom::class);
    }

    public function feePlan()
    {
        return $this->hasOne(\App\Models\StudentFeePlan::class);
    }

    public function parentFee()
    {
        return $this->hasOne(\App\Models\ParentStudentFee::class, 'student_id');
    }
   
    public function notes(): HasMany
    {
        return $this->hasMany(StudentNote::class);
    }

    
}
