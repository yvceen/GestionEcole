<?php

namespace App\Http\Controllers\Teacher;

use App\Http\Controllers\Controller;
use App\Models\Course;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $schoolId = app()->bound('current_school_id') ? app('current_school_id') : null;
        if (!$schoolId) abort(403, 'School context missing.');

        $teacherId = auth()->id();

        // ✅ Safe: إذا كانت courses فيها teacher_id نستعملها
        if (Schema::hasColumn('courses', 'teacher_id')) {
            $coursesCount = Course::where('school_id', $schoolId)
                ->where('teacher_id', $teacherId)
                ->count();
        } else {
            // ✅ Fallback: نحسب عدد الأقسام (classes) المعطاة للأستاذ
            $coursesCount = auth()->user()
                ->teacherClassrooms()
                ->where('classrooms.school_id', $schoolId)
                ->count();
        }

        return view('teacher.dashboard', compact('coursesCount'));
    }
}