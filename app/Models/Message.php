<?php

namespace App\Models;

use App\Models\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Schema;

class Message extends Model
{
    protected $fillable = [
        'school_id',
        'sender_id',
        'sender_role',
        'target_type',
        'target_id',
        'target_user_ids',
        'subject',
        'body',
        'approval_required',
        'status',
        'approved_by',
        'approved_at',
        'rejected_by',
        'rejected_at',
        'rejection_reason',
    ];

    protected $casts = [
        'target_user_ids' => 'array',
        'approval_required' => 'boolean',
        'approved_at' => 'datetime',
        'rejected_at' => 'datetime',
    ];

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

    public function scopeAddressedToUser(Builder $q, int $userId): Builder
    {
        $columns = Schema::hasTable('messages') ? Schema::getColumnListing('messages') : [];
        $hasTarget = in_array('target_type', $columns, true) && in_array('target_id', $columns, true);
        $hasRecipient = in_array('recipient_type', $columns, true) && in_array('recipient_id', $columns, true);

        if ($hasTarget) {
            return $q->where('target_type', 'user')
                ->where(function ($x) use ($userId, $columns) {
                    $x->where('target_id', $userId);

                    if (in_array('target_user_ids', $columns, true)) {
                        $x->orWhere(function ($j) use ($userId) {
                            $j->whereNotNull('target_user_ids')
                                ->whereJsonContains('target_user_ids', $userId);
                        });
                    }
                });
        }

        if ($hasRecipient) {
            return $q->where('recipient_type', 'user')
                ->where('recipient_id', $userId);
        }

        return $q->whereRaw('1 = 0');
    }

    public function isForUser(int $userId): bool
    {
        if (
            array_key_exists('recipient_type', $this->attributes)
            && array_key_exists('recipient_id', $this->attributes)
        ) {
            return (($this->attributes['recipient_type'] ?? null) === 'user')
                && ((int) ($this->attributes['recipient_id'] ?? 0) === (int) $userId);
        }

        if (($this->target_type ?? null) !== 'user') {
            return false;
        }

        if (!empty($this->target_id) && (int) $this->target_id === (int) $userId) {
            return true;
        }

        $ids = $this->target_user_ids ?? [];

        return in_array((int) $userId, array_map('intval', $ids), true);
    }
}
