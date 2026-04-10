<?php

namespace App\Http\Controllers\Teacher;

use App\Http\Controllers\Controller;
use App\Models\Attendance;
use App\Models\Student;
use Illuminate\Http\Request;

class AttendanceController extends Controller
{
    public function index(Request $request)
    {
        $teacher = auth()->user();

        $classroomId = $request->get('classroom_id');
        $date = $request->get('date', now()->toDateString());

        $classrooms = $teacher->teacherClassrooms()->orderBy('name')->get();

        $students = collect();
        if ($classroomId) {
            $students = Student::where('classroom_id', $classroomId)
                ->orderBy('full_name')
                ->get();
        }

        return view('teacher.attendance.index', compact('classrooms','students','classroomId','date'));
    }

    public function store(Request $request)
    {
        $teacher = auth()->user();

        $data = $request->validate([
            'classroom_id' => ['required','exists:classrooms,id'],
            'date' => ['required','date'],
            'statuses' => ['required','array'],
        ]);

        foreach ($data['statuses'] as $studentId => $status) {
            Attendance::updateOrCreate(
                [
                    'student_id' => $studentId,
                    'date' => $data['date'],
                ],
                [
                    'school_id' => $teacher->school_id,
                    'classroom_id' => $data['classroom_id'],
                    'status' => $status,
                    'marked_by_user_id' => $teacher->id,
                ]
            );
        }

        return back()->with('success', 'Présences enregistrées.');
    }
}
