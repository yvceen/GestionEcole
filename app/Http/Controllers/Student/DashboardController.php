<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\Homework;
use App\Models\Student;

class DashboardController extends Controller
{
    public function index()
    {
        $schoolId = app()->bound('current_school_id') ? (int) app('current_school_id') : 0;
        if (!$schoolId) {
            abort(403, 'School context missing.');
        }

        $student = Student::query()
            ->with(['classroom.level', 'parentUser'])
            ->where('school_id', $schoolId)
            ->where('user_id', auth()->id())
            ->firstOrFail();

        $coursesCount = Course::query()
            ->where('school_id', $schoolId)
            ->where('classroom_id', $student->classroom_id)
            ->count();

        $homeworksCount = Homework::query()
            ->where('school_id', $schoolId)
            ->where('classroom_id', $student->classroom_id)
            ->count();

        return view('student.dashboard', compact('student', 'coursesCount', 'homeworksCount'));
    }
}
