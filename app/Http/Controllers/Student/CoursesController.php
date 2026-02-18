<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\Student;
use Illuminate\Http\Request;

class CoursesController extends Controller
{
    public function index(Request $request)
    {
        $schoolId = app()->bound('current_school_id') ? (int) app('current_school_id') : 0;
        if (!$schoolId) {
            abort(403, 'School context missing.');
        }

        $student = Student::query()
            ->where('school_id', $schoolId)
            ->where('user_id', auth()->id())
            ->firstOrFail();

        $q = trim((string) $request->get('q', ''));

        $courses = Course::query()
            ->where('school_id', $schoolId)
            ->where('classroom_id', $student->classroom_id)
            ->when($q !== '', function ($query) use ($q) {
                $query->where(function ($w) use ($q) {
                    $w->where('title', 'like', "%{$q}%")
                        ->orWhere('description', 'like', "%{$q}%");
                });
            })
            ->with(['classroom.level', 'teacher', 'attachments'])
            ->latest()
            ->paginate(12)
            ->withQueryString();

        return view('student.courses.index', compact('student', 'courses', 'q'));
    }
}
