<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Schema;

class Homework extends Model
{
    protected $table = 'homeworks';

    protected $fillable = [
        'school_id',
        'classroom_id',
        'teacher_id',
        'title',
        'description',
        'due_at',
        'status',
        'approved_at',
        'approved_by',
        'rejected_at',
        'rejected_by',
        'created_at',
        'updated_at',
    ];

    protected $casts = [
        'due_at' => 'datetime',
        'approved_at' => 'datetime',
        'rejected_at' => 'datetime',
    ];

    public function classroom()
    {
        return $this->belongsTo(Classroom::class, 'classroom_id');
    }

    public function teacher()
    {
        return $this->belongsTo(User::class, 'teacher_id');
    }

    public function attachments()
    {
        return $this->hasMany(HomeworkAttachment::class, 'homework_id');
    }

    public function getNormalizedStatusAttribute(): string
    {
        $value = strtolower(trim((string) ($this->attributes['status'] ?? '')));

        return match ($value) {
            '', 'draft', 'pending' => 'pending',
            'confirmed', 'approved' => 'approved',
            'archived', 'cancelled', 'rejected' => 'rejected',
            default => 'pending',
        };
    }

    public function setStatusAttribute(?string $value): void
    {
        $normalized = strtolower(trim((string) $value));

        $this->attributes['status'] = match ($normalized) {
            '', 'draft', 'pending' => 'pending',
            'confirmed', 'approved' => 'approved',
            'archived', 'cancelled', 'rejected' => 'rejected',
            default => 'pending',
        };
    }

    public function scopePending(Builder $query): Builder
    {
        if (!Schema::hasTable('homeworks') || !Schema::hasColumn('homeworks', 'status')) {
            return $query;
        }

        return $query->where(function (Builder $q) {
            $q->whereNull('status')
                ->orWhere('status', '')
                ->orWhereIn('status', ['draft', 'pending']);
        });
    }

    public function scopeApproved(Builder $query): Builder
    {
        if (!Schema::hasTable('homeworks') || !Schema::hasColumn('homeworks', 'status')) {
            return $query;
        }

        return $query->whereIn('status', ['approved', 'confirmed']);
    }
}
