<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;
use App\Models\User;

class Message extends Model
{
    protected $fillable = [
        'school_id',
        'sender_id',
        'sender_role',
        'target_type',       // user | classroom
        'target_id',         // user_id OR classroom_id OR null when target_user_ids is used
        'target_user_ids',   // json array of user ids (optional)
        'subject',
        'body',
        'approval_required',
        'status',            // pending | approved | rejected
        'approved_by',
        'approved_at',
        'rejected_by',
        'rejected_at',
        'rejection_reason',
    ];

    protected $casts = [
        'target_user_ids'     => 'array',
        'approval_required'   => 'boolean',
        'approved_at'         => 'datetime',
        'rejected_at'         => 'datetime',
    ];

    // =========================
    // Relations
    // =========================
    public function sender()
    {
        return $this->belongsTo(User::class, 'sender_id');
    }

    public function approver()
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    public function rejecter()
    {
        return $this->belongsTo(User::class, 'rejected_by');
    }

    // =========================
    // Scopes
    // =========================
    public function scopeForSchool(Builder $q, int $schoolId): Builder
    {
        return $q->where('school_id', $schoolId);
    }

    public function scopeApproved(Builder $q): Builder
    {
        return $q->where('status', 'approved');
    }

    public function scopePending(Builder $q): Builder
    {
        return $q->where('status', 'pending');
    }

    public function scopeRejected(Builder $q): Builder
    {
        return $q->where('status', 'rejected');
    }

    // ✅ Message addressed to a user (direct target_id OR inside JSON list)
    public function scopeAddressedToUser(Builder $q, int $userId): Builder
    {
        return $q->where('target_type', 'user')
            ->where(function ($x) use ($userId) {
                $x->where('target_id', $userId)
                  ->orWhere(function ($j) use ($userId) {
                      $j->whereNotNull('target_user_ids')
                        ->whereJsonContains('target_user_ids', $userId);
                  });
            });
    }

    // Helpers
    public function isForUser(int $userId): bool
    {
        if ($this->target_type !== 'user') return false;

        if (!empty($this->target_id) && (int)$this->target_id === (int)$userId) return true;

        $ids = $this->target_user_ids ?? [];
        return in_array((int)$userId, array_map('intval', $ids), true);
    }
}