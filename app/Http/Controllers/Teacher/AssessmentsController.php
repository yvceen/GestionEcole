<?php

namespace App\Http\Controllers\Teacher;

use App\Http\Controllers\Controller;
use App\Models\Assessment;
use Illuminate\Http\Request;

class AssessmentsController extends Controller
{
    public function index()
    {
        $teacher = auth()->user();

        $assessments = Assessment::where('teacher_id', $teacher->id)
            ->where('school_id', $teacher->school_id)
            ->orderByDesc('date')
            ->paginate(20);

        return view('teacher.assessments.index', compact('assessments'));
    }

    public function create()
    {
        $teacher = auth()->user();

        $classrooms = $teacher->teacherClassrooms()
            ->where('classrooms.school_id', $teacher->school_id)
            ->orderBy('name')
            ->get();

        $subjects = $teacher->subjects()
            ->where('subjects.school_id', $teacher->school_id)
            ->orderBy('name')
            ->get();

        return view('teacher.assessments.create', compact('classrooms','subjects'));
    }

    public function store(Request $request)
    {
        $teacher = auth()->user();

        $data = $request->validate([
            'classroom_id' => ['required','exists:classrooms,id'],
            'subject_id'   => ['required','exists:subjects,id'],
            'title'        => ['required','string','max:255'],
            'date'         => ['required','date'],
            'max_score'    => ['required','integer','min:1','max:100'],
            'description'  => ['nullable','string'],
        ]);

        // ✅ extra security: ensure selected classroom & subject belong to this school
        abort_unless(
            \App\Models\Classroom::where('id',$data['classroom_id'])->where('school_id',$teacher->school_id)->exists(),
            403
        );
        abort_unless(
            \App\Models\Subject::where('id',$data['subject_id'])->where('school_id',$teacher->school_id)->exists(),
            403
        );

        Assessment::create([
            'school_id'    => $teacher->school_id,
            'classroom_id' => $data['classroom_id'],
            'teacher_id'   => $teacher->id,
            'subject_id'   => $data['subject_id'],
            'title'        => $data['title'],
            'date'         => $data['date'],
            'max_score'    => $data['max_score'],
            'description'  => $data['description'] ?? null,
        ]);

        return redirect()->route('teacher.assessments.index')
            ->with('success', 'Évaluation créée.');
    }
}
