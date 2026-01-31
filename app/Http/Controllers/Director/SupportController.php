<?php

namespace App\Http\Controllers\Director;

use App\Http\Controllers\Controller;
use App\Models\Grade;
use App\Models\Student;
use Illuminate\Support\Facades\DB;

class SupportController extends Controller
{
    public function index()
    {
        $schoolId = auth()->user()->school_id;

        // average score per student
        $students = Student::where('students.school_id', $schoolId)
            ->select('students.*')
            ->leftJoin('grades', 'grades.student_id', '=', 'students.id')
            ->groupBy('students.id')
            ->orderByRaw('AVG(grades.score) ASC')
            ->limit(20)
            ->get();

        return view('director.support.index', compact('students'));
    }
}
