<?php

namespace App\Http\Controllers\Parent;

use App\Http\Controllers\Controller;
use App\Models\Student;

class ChildrenController extends Controller
{
    public function index()
    {
        $schoolId = app()->bound('current_school_id') ? (int) app('current_school_id') : 0;
        if (!$schoolId) {
            abort(403, 'School context missing.');
        }

        $children = Student::query()
            ->where('school_id', $schoolId)
            ->where('parent_user_id', auth()->id())
            ->with(['classroom.level'])
            ->orderBy('full_name')
            ->get();

        return view('parent.children', compact('children'));
    }
}
