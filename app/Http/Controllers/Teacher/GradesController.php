<?php

namespace App\Http\Controllers\Teacher;

use App\Http\Controllers\Controller;
use App\Models\Assessment;
use App\Models\Grade;
use App\Models\Student;
use Illuminate\Http\Request;

class GradesController extends Controller
{
    public function index(Request $request)
    {
        $teacher = auth()->user();

        // Filters
        $classroomId  = $request->get('classroom_id');
        $subjectId    = $request->get('subject_id');
        $assessmentId = $request->get('assessment_id');

        // ✅ dropdowns ديال الأستاذ (ماشي من assessments)
        $classrooms = $teacher->teacherClassrooms()
            ->orderBy('name')
            ->get(['classrooms.id', 'classrooms.name']);

        $subjects = $teacher->subjects()
            ->orderBy('name')
            ->get(['subjects.id', 'subjects.name']);

        // ✅ assessments ديال الأستاذ + filters
        $assessmentsQuery = Assessment::where('teacher_id', $teacher->id)
            ->orderByDesc('date');

        if ($classroomId) {
            $assessmentsQuery->where('classroom_id', $classroomId);
        }
        if ($subjectId) {
            $assessmentsQuery->where('subject_id', $subjectId);
        }

        $assessments = $assessmentsQuery->get();

        $selectedAssessment = null;
        $students = collect();

        if ($assessmentId) {
            $selectedAssessment = Assessment::where('teacher_id', $teacher->id)
                ->when($classroomId, fn($q) => $q->where('classroom_id', $classroomId))
                ->when($subjectId, fn($q) => $q->where('subject_id', $subjectId))
                ->where('id', $assessmentId)
                ->first();

            if ($selectedAssessment && $selectedAssessment->classroom_id) {
                $students = Student::where('classroom_id', $selectedAssessment->classroom_id)
                    ->orderBy('full_name')
                    ->get();
            }
        }

        return view('teacher.grades.index', compact(
            'classrooms',
            'subjects',
            'assessments',
            'selectedAssessment',
            'students',
            'classroomId',
            'subjectId',
            'assessmentId'
        ));
    }

    public function store(Request $request)
    {
        $teacher = auth()->user();

        $data = $request->validate([
            'assessment_id' => ['required', 'exists:assessments,id'],
            'scores'        => ['required', 'array'],
        ]);

        $assessment = Assessment::where('teacher_id', $teacher->id)
            ->where('id', $data['assessment_id'])
            ->firstOrFail();

        foreach ($data['scores'] as $studentId => $score) {
            if ($score === null || $score === '') continue;

            Grade::updateOrCreate(
                [
                    // ✅ FIX مهم: حيث BelongsToSchool كيزيد school_id فـ query
                    'school_id'     => $teacher->school_id,
                    'student_id'    => (int) $studentId,
                    'assessment_id' => (int) $assessment->id,
                ],
                [
                    'classroom_id' => (int) $assessment->classroom_id,
                    'teacher_id'   => (int) $teacher->id,
                    'subject_id'   => (int) $assessment->subject_id,
                    'score'        => (float) $score,
                    'max_score'    => (int) ($assessment->max_score ?? 20),
                ]
            );
        }

        return back()->with('success', 'Notes enregistrées.');
    }
}