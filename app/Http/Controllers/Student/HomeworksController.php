<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Homework;
use App\Models\Student;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;

class HomeworksController extends Controller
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

        $homeworks = Homework::query()
            ->where('school_id', $schoolId)
            ->where('classroom_id', $student->classroom_id)
            ->when(Schema::hasTable('homeworks') && Schema::hasColumn('homeworks', 'status'), function ($query) {
                $query->whereIn('status', ['approved', 'confirmed']);
            })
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

        return view('student.homeworks.index', compact('student', 'homeworks', 'q'));
    }
}
