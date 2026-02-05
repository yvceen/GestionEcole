<?php

namespace App\Models\Concerns;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\App;

trait BelongsToSchool
{
    protected static function bootBelongsToSchool(): void
    {
        // ✅ Global scope: auto filter by current school (web requests)
        static::addGlobalScope('school', function (Builder $builder) {
            // In console (tinker/seeders/migrations) don't force scope
            if (App::runningInConsole()) {
                return;
            }

            // If no current_school_id bound, don't scope (guest, super admin context, etc.)
            if (!app()->bound('current_school_id')) {
                return;
            }

            $schoolId = app('current_school_id');

            // If null/empty, don't scope
            if (empty($schoolId)) {
                return;
            }

            $table = $builder->getModel()->getTable();
            $builder->where($table . '.school_id', (int) $schoolId);
        });

        // ✅ Auto set school_id on create (web requests)
        static::creating(function (Model $model) {
            // In console, allow seeding/testing freely
            if (App::runningInConsole()) {
                return;
            }

            if (!app()->bound('current_school_id')) {
                return;
            }

            $schoolId = app('current_school_id');

            if (!empty($schoolId) && empty($model->school_id)) {
                $model->school_id = (int) $schoolId;
            }
        });
    }

    /**
     * ✅ Helper: get current school id (null if not available)
     */
    public static function currentSchoolId(): ?int
    {
        if (App::runningInConsole()) return null;
        if (!app()->bound('current_school_id')) return null;

        $id = app('current_school_id');
        return $id ? (int) $id : null;
    }

    /**
     * ✅ Relationship
     */
    public function school()
    {
        return $this->belongsTo(\App\Models\School::class);
    }
}