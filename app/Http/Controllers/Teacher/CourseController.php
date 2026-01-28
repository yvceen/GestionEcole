<?php

namespace App\Http\Controllers\Teacher;

use App\Http\Controllers\Controller;
use App\Models\Classroom;
use App\Models\Course;
use App\Models\CourseAttachment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class CourseController extends Controller
{
    public function index(Request $request)
    {
        $schoolId  = app()->bound('current_school_id') ? app('current_school_id') : null;
        if (!$schoolId) abort(403, 'School context missing.');

        $teacherId = auth()->id();

        $courses = Course::query()
            ->where('school_id', $schoolId)
            ->where('teacher_id', $teacherId)
            ->with(['classroom.level','attachments'])
            ->latest()
            ->paginate(12);

        return view('teacher.courses.index', compact('courses'));
    }

    public function create(Request $request)
    {
        $schoolId  = app()->bound('current_school_id') ? app('current_school_id') : null;
        if (!$schoolId) abort(403, 'School context missing.');

        $classrooms = Classroom::query()
            ->where('school_id', $schoolId)
            ->select('id','name','level_id')
            ->with('level:id,name,school_id')
            ->orderBy('name')
            ->get();

        return view('teacher.courses.create', compact('classrooms'));
    }

    public function store(Request $request)
    {
        $schoolId = app()->bound('current_school_id') ? app('current_school_id') : null;
        if (!$schoolId) abort(403, 'School context missing.');
    
        $teacherId = auth()->id();
    
        $data = $request->validate([
            'classroom_id' => ['required','integer'],
            'title'        => ['required','string','max:255'],
            'description'  => ['nullable','string'],
            'files.*'      => ['nullable','file','max:10240'], // 10MB لكل ملف (بدّلها كيف بغيتي)
        ]);
    
        // create course
        $course = \App\Models\Course::create([
            'school_id'    => $schoolId,
            'classroom_id' => $data['classroom_id'],
            'teacher_id'   => $teacherId,
            'title'        => $data['title'],
            'description'  => $data['description'] ?? null,
            'file'         => null,
        ]);
    
        // attachments
        if ($request->hasFile('files')) {
            foreach ($request->file('files') as $file) {
                if (!$file) continue;
    
                $path = $file->store("schools/{$schoolId}/courses/{$course->id}", 'public');
    
                $course->attachments()->create([
                    'school_id'     => $schoolId, // ✅ هذا هو اللي ناقص عندك
                    'original_name' => $file->getClientOriginalName(),
                    'path'          => $path,
                    'mime'          => $file->getClientMimeType(),
                    'size'          => $file->getSize(),
                ]);
            }
        }
    
        return redirect()->route('teacher.courses.index')->with('success', 'Cours ajouté ✅');
    }
    
}
