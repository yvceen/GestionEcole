<?php

namespace App\Models;

use App\Models\Concerns\BelongsToSchool;
use Illuminate\Database\Eloquent\Model;

class TimetableSetting extends Model
{
    use BelongsToSchool;

    protected $fillable = [
        'school_id',
        'day_start_time',
        'day_end_time',
        'slot_minutes',
        'lunch_start',
        'lunch_end',
    ];

    public static function forSchool(int $schoolId): self
    {
        $setting = static::query()
            ->where(function ($q) use ($schoolId) {
                $q->where('school_id', $schoolId)->orWhereNull('school_id');
            })
            ->orderByRaw('school_id IS NULL')
            ->first();

        if ($setting) {
            return $setting;
        }

        return static::create([
            'school_id' => $schoolId,
            'day_start_time' => '08:00:00',
            'day_end_time' => '18:00:00',
            'slot_minutes' => 60,
        ]);
    }
}

