<?php

namespace App\Http\Controllers\Teacher;

use App\Http\Controllers\Controller;
use App\Models\Course;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;

class CourseController extends Controller
{
    public function index(Request $request)
    {
        $schoolId = app()->bound('current_school_id') ? app('current_school_id') : null;
        if (!$schoolId) abort(403, 'School context missing.');

        $teacher = auth()->user();
        $teacherId = $teacher->id;

        $q = Course::query()
            ->where('school_id', $schoolId)
            ->with(['classroom.level', 'attachments']);

        // ✅ ما نستعملوش teacher_id إلا كان كاين ف DB
        if (Schema::hasColumn('courses', 'teacher_id')) {
            $q->where('teacher_id', $teacherId);
        }

        // ✅ latest() خاصو يكون على created_at (كاين دائما)
        $courses = $q->latest('created_at')->paginate(12);

        return view('teacher.courses.index', compact('courses'));
    }

    public function create(Request $request)
    {
        $schoolId = app()->bound('current_school_id') ? app('current_school_id') : null;
        if (!$schoolId) abort(403, 'School context missing.');

        $teacher = auth()->user();

        // ✅ الأستاذ يشوف غير الأقسام لي متعيّنين ليه
        $classrooms = $teacher->teacherClassrooms()
            ->select('classrooms.id','classrooms.name','classrooms.level_id')
            ->with('level:id,name,school_id')
            ->orderBy('classrooms.name')
            ->get();

        return view('teacher.courses.create', compact('classrooms'));
    }

    public function store(Request $request)
    {
        $schoolId = app()->bound('current_school_id') ? app('current_school_id') : null;
        if (!$schoolId) abort(403, 'School context missing.');

        $teacher = auth()->user();
        $teacherId = $teacher->id;

        $data = $request->validate([
            'classroom_id' => ['required','integer','exists:classrooms,id'],
            'title'        => ['required','string','max:255'],
            'description'  => ['nullable','string'],
            'files.*'      => ['nullable','file','max:10240'], // 10MB
        ]);

        // ✅ حماية: الأستاذ ما يقدرش يختار قسم ما متعيّنش ليه
        $allowedClassroom = $teacher->teacherClassrooms()
            ->where('classrooms.id', $data['classroom_id'])
            ->exists();

        if (!$allowedClassroom) {
            abort(403, "Vous n'êtes pas affecté à cette classe.");
        }

        // ✅ payload مرن حسب columns اللي كاينين ف DB
        $payload = [
            'school_id'    => $schoolId,
            'classroom_id' => $data['classroom_id'],
            'title'        => $data['title'],
            'description'  => $data['description'] ?? null,
        ];

        // ✅ teacher_id إلا كان كاين
        if (Schema::hasColumn('courses', 'teacher_id')) {
            $payload['teacher_id'] = $teacherId;
        }

        // ✅ file إلا كان كاين (باش ما يطيحش)
        if (Schema::hasColumn('courses', 'file')) {
            $payload['file'] = null;
        }

        $course = Course::create($payload);

        // ✅ attachments: ما نضيفوش school_id إلا كان كاين ف table ديال attachments
        if ($request->hasFile('files')) {
            foreach ($request->file('files') as $file) {
                if (!$file) continue;

                $path = $file->store("schools/{$schoolId}/courses/{$course->id}", 'public');

                $attachPayload = [
                    'original_name' => $file->getClientOriginalName(),
                    'path'          => $path,
                    'mime'          => $file->getClientMimeType(),
                    'size'          => $file->getSize(),
                ];

                // ⚠️ هاد التابل هو غالبا: course_attachments
                // كنشيكيو واش فيه school_id باش ما يطيحش
                if (Schema::hasColumn('course_attachments', 'school_id')) {
                    $attachPayload['school_id'] = $schoolId;
                }

                $course->attachments()->create($attachPayload);
            }
        }

        return redirect()->route('teacher.courses.index')->with('success', 'Cours ajouté ✅');
    }
}