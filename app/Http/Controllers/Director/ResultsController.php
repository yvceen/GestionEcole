<?php

namespace App\Http\Controllers\Director;

use App\Http\Controllers\Controller;
use App\Models\Grade;
use App\Models\Classroom;
use App\Models\Subject;
use App\Models\User;
use Illuminate\Http\Request;

class ResultsController extends Controller
{
    public function index(Request $request)
    {
        $schoolId = auth()->user()->school_id;

        $classroomId = $request->get('classroom_id');
        $subjectId = $request->get('subject_id');
        $teacherId = $request->get('teacher_id');

        $classrooms = Classroom::where('school_id', $schoolId)->orderBy('name')->get();
        $subjects = Subject::where('school_id', $schoolId)->orderBy('name')->get();
        $teachers = User::where('school_id', $schoolId)->where('role','teacher')->orderBy('name')->get();

        $grades = Grade::where('school_id', $schoolId)
            ->when($classroomId, fn($q)=>$q->where('classroom_id',$classroomId))
            ->when($subjectId, fn($q)=>$q->where('subject_id',$subjectId))
            ->when($teacherId, fn($q)=>$q->where('teacher_id',$teacherId))
            ->with(['student','subject','teacher'])
            ->latest()
            ->paginate(30);

        return view('director.results.index', compact('grades','classrooms','subjects','teachers','classroomId','subjectId','teacherId'));
    }
}
