<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

use App\Models\Concerns\BelongsToSchool;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Assessment extends Model
{
    use HasFactory, BelongsToSchool;

    protected $table = 'assessments';

    /**
     * ⚠️ حسب DB ديالك دابا:
     * assessments فيها: id, school_id, teacher_id, date, created_at, updated_at
     *
     * إلى زدتي من بعد: classroom_id, subject_id, title, type, coefficient
     * غير خلّيهم فـ fillable راه ما كيكسروش شي حاجة.
     */
    protected $fillable = [
        'school_id',
        'teacher_id',
        'classroom_id',
        'subject_id',
        'title',
        'type',
        'date',
        'coefficient',
    ];

    protected $casts = [
        'date' => 'date',
        'coefficient' => 'float',
    ];

    // -----------------------------
    // Relations
    // -----------------------------

    public function teacher(): BelongsTo
    {
        return $this->belongsTo(User::class, 'teacher_id');
    }

    public function classroom(): BelongsTo
    {
        // كيخدم ملي كتكون classroom_id فـ table
        return $this->belongsTo(Classroom::class, 'classroom_id');
    }

    public function subject(): BelongsTo
    {
        // كيخدم ملي كتكون subject_id فـ table
        return $this->belongsTo(Subject::class, 'subject_id');
    }

    public function grades(): HasMany
    {
        return $this->hasMany(Grade::class, 'assessment_id');
    }

    // -----------------------------
    // Scopes (باش ما نكررّوش where)
    // -----------------------------

    public function scopeForTeacher($query, int $teacherId)
    {
        return $query->where('teacher_id', $teacherId);
    }

    public function scopeForSchool($query, ?int $schoolId)
    {
        // إلا BelongsToSchool ديالك كيطبق global scope راه هادشي زايد وما كيضرش
        return $schoolId ? $query->where('school_id', $schoolId) : $query;
    }

    public function scopeLatestFirst($query)
    {
        // إذا ماكانش date ف DB قديمة (ولا null)، كيرجع created_at
        return $query->orderByDesc('date')->orderByDesc('id');
    }
}