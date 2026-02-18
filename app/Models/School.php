<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;

class School extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'slug',
        'logo_path',
        'is_active',
    ];

    public function users()
    {
        return $this->hasMany(User::class);
    }

    protected static function booted()
    {
        static::deleting(function (School $school) {

            DB::transaction(function () use ($school) {

                $schoolId = $school->id;

                // ✅ Order مهم: attachments -> content -> finance -> structure -> users
                $tablesInOrder = [
                    // courses/homeworks attachments
                    'course_attachments',
                    'homework_attachments',

                    // courses/homeworks
                    'courses',
                    'homeworks',

                    // finance related (if exist)
                    'payment_items',
                    'payments',
                    'receipts',

                    // plans/fees
                    'parent_student_fees',
                    'student_fee_plans',
                    'classroom_fees',
                    'fee_items',

                    // parent profiles (if exist)
                    'parent_profiles',

                    // students
                    'students',

                    // structure
                    'classrooms',
                    'levels',

                    // users (admins/teachers/parents…)
                    'users',
                ];

                foreach ($tablesInOrder as $table) {
                    if (Schema::hasTable($table) && Schema::hasColumn($table, 'school_id')) {
                        DB::table($table)->where('school_id', $schoolId)->delete();
                    }
                }

                // ✅ delete storage folder (public disk)
                // folder: storage/app/public/schools/{id}/...
                try {
                    Storage::disk('public')->deleteDirectory("schools/{$schoolId}");
                } catch (\Throwable $e) {
                    // ignore storage errors (optional)
                }
            });
        });
    }
}
