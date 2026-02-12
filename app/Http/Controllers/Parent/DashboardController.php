<?php

namespace App\Http\Controllers\Parent;

use App\Http\Controllers\Controller;
use App\Models\Student;
use App\Models\Course;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $user = Auth::user();
        $schoolId = app()->bound('current_school_id') ? app('current_school_id') : null;

        if (!$schoolId) {
            abort(403, 'School context missing.');
        }

        // 1️⃣ Children ديال parent
        $children = Student::query()
            ->where('school_id', $schoolId)
            ->where('parent_user_id', $user->id)
            ->with(['classroom.level'])
            ->orderBy('full_name')
            ->get();

        // 2️⃣ classroom_ids
        $classroomIds = $children
            ->pluck('classroom_id')
            ->filter()
            ->unique()
            ->values();

        // 3️⃣ Courses ديال هاد classes
        $courses = $classroomIds->isEmpty()
            ? collect()
            : Course::withoutGlobalScopes()
                ->where('school_id', $schoolId)
                ->whereIn('classroom_id', $classroomIds)
                ->latest()
                ->get();

        return view('parent.dashboard', [
            'children' => $children,
            'courses'  => $courses,
        ]);
    }
}
