<?php

namespace App\Http\Controllers\Director;

use App\Http\Controllers\Controller;
use App\Models\Student;

class StudentFicheController extends Controller
{
    public function show(Student $student)
    {
        $student->load([
            'classroom',
            'grades.subject',
            'attendances',
            'supportPlans',
        ]);

        return view('director.students.fiche', compact('student'));
    }
}
