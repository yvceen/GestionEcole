<?php

namespace App\Http\Controllers\Parent;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\CourseAttachment;
use App\Models\Student;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;

class CoursesController extends Controller
{
    private function schoolIdOrFail(): int
    {
        $schoolId = app()->bound('current_school_id') ? (int) app('current_school_id') : 0;
        if (!$schoolId) {
            abort(403, 'School context missing.');
        }

        return $schoolId;
    }

    private function resolveOwnedStudent(Student $student): Student
    {
        $schoolId = $this->schoolIdOrFail();
        $parentId = auth()->id();

        abort_unless((int) $student->school_id === $schoolId, 404);
        abort_unless((int) $student->parent_user_id === (int) $parentId, 403);

        return $student;
    }

    public function index(Request $request)
    {
        $user = auth()->user();
        $schoolId = $this->schoolIdOrFail();

        // children ديال parent (scoped)
        $children = Student::query()
            ->where('school_id', $schoolId)
            ->where('parent_user_id', $user->id)
            ->with(['classroom.level'])
            ->orderBy('full_name')
            ->get();

        $classroomIds = $children->pluck('classroom_id')->filter()->unique()->values();

        // filters
        $q = (string) $request->get('q', '');
        $childId = $request->get('child_id');

        // إذا اختار child معين => نحددو classroom_id ديالو (وبشرط يكون ديالو)
        $selectedClassroomId = null;
        if ($childId) {
            $child = $children->firstWhere('id', (int)$childId);
            $selectedClassroomId = $child?->classroom_id;
        }

        // ماعندوش classes => رجع collection خاوية (باش blade ما يطيحش)
        if ($classroomIds->isEmpty()) {
            return view('parent.courses', [
                'children' => $children,
                'courses'  => collect(),
                'q'        => $q,
                'childId'  => $childId,
            ]);
        }

        $courses = Course::query()
            ->where('school_id', $schoolId)
            ->whereIn('classroom_id', $classroomIds)
            ->when(Schema::hasTable('courses') && Schema::hasColumn('courses', 'status'), function ($query) {
                $query->whereIn('status', ['approved', 'confirmed']);
            })
            ->when($selectedClassroomId, fn($qq) => $qq->where('classroom_id', $selectedClassroomId))
            ->when($q !== '', function ($qq) use ($q) {
                $qq->where(function ($w) use ($q) {
                    $w->where('title', 'like', "%{$q}%")
                      ->orWhere('description', 'like', "%{$q}%");
                });
            })
            ->with(['classroom.level', 'teacher', 'attachments'])
            ->latest()
            ->paginate(12)
            ->withQueryString();

        return view('parent.courses', [
            'children' => $children,
            'courses'  => $courses,
            'q'        => $q,
            'childId'  => $childId,
        ]);
    }

    public function childCourses(Request $request, Student $student)
    {
        $student = $this->resolveOwnedStudent($student);
        $request->merge(['child_id' => $student->id]);

        return $this->index($request);
    }

    public function download(CourseAttachment $attachment)
    {
        $user = auth()->user();
        $schoolId = app()->bound('current_school_id') ? app('current_school_id') : null;
        if (!$schoolId) abort(403, 'School context missing.');

        // attachment لازم يكون ديال نفس school
        if ((int)$attachment->school_id !== (int)$schoolId) {
            abort(403, 'Not allowed (school mismatch).');
        }

        // جيب classes ديال ولاد parent
        $classroomIds = Student::query()
            ->where('school_id', $schoolId)
            ->where('parent_user_id', $user->id)
            ->pluck('classroom_id')
            ->filter()
            ->unique()
            ->values();

        // جيب course ديال هاد attachment وتأكد classroom_id داخل classroomIds
        $course = Course::query()
            ->where('id', $attachment->course_id)
            ->where('school_id', $schoolId)
            ->firstOrFail();

        if (!$classroomIds->contains($course->classroom_id)) {
            abort(403, 'Not allowed.');
        }

        $disk = Storage::disk('public');
        if (!$disk->exists($attachment->path)) {
            abort(404, 'File not found.');
        }

        // تنزيل بالاسم الأصلي
        return $disk->download($attachment->path, $attachment->original_name);
    }
}
