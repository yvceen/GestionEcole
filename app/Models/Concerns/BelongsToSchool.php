<?php

namespace App\Models\Concerns;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\App;

trait BelongsToSchool
{
    protected static function bootBelongsToSchool(): void
    {
        // ✅ Global scope: filter by current school
        static::addGlobalScope('school', function (Builder $builder) {
            if (App::runningInConsole()) return;

            // If not bound, don't crash (super admin pages / guests)
            if (!app()->bound('current_school_id')) return;

            $schoolId = app('current_school_id');

            // if null (super admin), don't scope
            if (!$schoolId) return;

            $builder->where($builder->getModel()->getTable() . '.school_id', $schoolId);
        });

        // ✅ Auto set school_id on create
        static::creating(function ($model) {
            if (App::runningInConsole()) return;

            if (!app()->bound('current_school_id')) return;

            $schoolId = app('current_school_id');
            if ($schoolId && empty($model->school_id)) {
                $model->school_id = $schoolId;
            }
        });
    }

    public function school()
    {
        return $this->belongsTo(\App\Models\School::class);
    }
}
