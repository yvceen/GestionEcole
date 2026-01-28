<?php

namespace App\Http\Controllers\Teacher;

use App\Http\Controllers\Controller;
use App\Models\Course;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $schoolId = app()->bound('current_school_id') ? app('current_school_id') : null;
        if (!$schoolId) abort(403, 'School context missing.');

        $teacherId = auth()->id();

        $coursesCount = Course::where('school_id', $schoolId)
            ->where('teacher_id', $teacherId)
            ->count();

        return view('teacher.dashboard', compact('coursesCount'));
    }
}
