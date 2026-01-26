<?php

namespace App\Http\Controllers\Parent;

use App\Http\Controllers\Controller;
use App\Models\Student;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $user = auth()->user();
        $schoolId = app()->bound('current_school_id') ? app('current_school_id') : null;

        // parent must have school context
        if (!$schoolId) {
            abort(403, 'School context missing.');
        }

        // ✅ children only (and scoped by school)
        $children = Student::query()
            ->where('school_id', $schoolId)
            ->where('parent_user_id', $user->id)
            ->with(['classroom.level'])
            ->orderBy('full_name')
            ->get();

        return view('parent.dashboard', compact('children'));
    }
}
