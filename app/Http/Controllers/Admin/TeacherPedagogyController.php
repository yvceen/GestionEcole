<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Classroom;
use App\Models\Subject;
use App\Models\User;
use Illuminate\Http\Request;

class TeacherPedagogyController extends Controller
{
    public function index(Request $request)
    {
        $schoolId = auth()->user()->school_id;

        $teachers = User::where('role', 'teacher')
            ->where('school_id', $schoolId)
            ->orderBy('name')
            ->get();

        // ملاحظة: Subject خاص يكون فيه school_id و name (غادي نعطيك migration لتصلحو)
        $subjects = Subject::where('school_id', $schoolId)->orderBy('name')->get();
        $classrooms = Classroom::where('school_id', $schoolId)->orderBy('name')->get();

        $selectedTeacher = null;
        $assignedSubjectIds = [];
        $assignedClassroomIds = [];

        $teacherId = $request->get('teacher_id');
        if ($teacherId) {
            $selectedTeacher = $teachers->firstWhere('id', (int)$teacherId);

            if ($selectedTeacher) {
                $assignedSubjectIds = $selectedTeacher->subjects()->pluck('subjects.id')->all();
                $assignedClassroomIds = $selectedTeacher->teacherClassrooms()->pluck('classrooms.id')->all();
            }
        }

        return view('admin.teachers.pedagogy', compact(
            'teachers', 'subjects', 'classrooms',
            'selectedTeacher', 'assignedSubjectIds', 'assignedClassroomIds'
        ));
    }

    public function update(Request $request, User $teacher)
    {
        abort_unless($teacher->role === 'teacher', 404);

        $schoolId = auth()->user()->school_id;

        // حماية: الأستاذ خاصو يكون من نفس المدرسة
        abort_unless((int)$teacher->school_id === (int)$schoolId, 403);

        $data = $request->validate([
            'subjects' => ['nullable', 'array'],
            'subjects.*' => ['integer', 'exists:subjects,id'],
            'classrooms' => ['nullable', 'array'],
            'classrooms.*' => ['integer', 'exists:classrooms,id'],
        ]);

        $assignedBy = auth()->id();

        // ✅ sync subjects مع pivot data
        $subjectSync = [];
        foreach (($data['subjects'] ?? []) as $sid) {
            $subjectSync[$sid] = [
                'school_id' => $schoolId,
                'assigned_by_user_id' => $assignedBy,
            ];
        }
        $teacher->subjects()->sync($subjectSync);

        // ✅ sync classrooms مع pivot data (school_id required)
        $classroomSync = [];
        foreach (($data['classrooms'] ?? []) as $cid) {
            $classroomSync[$cid] = [
                'school_id' => $schoolId,
                'assigned_by_user_id' => $assignedBy,
            ];
        }
        $teacher->teacherClassrooms()->sync($classroomSync);

        return back()->with('success', 'Affectations mises à jour.');
    }
}
