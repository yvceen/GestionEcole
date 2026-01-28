<?php

namespace App\Http\Controllers\Director;

use App\Http\Controllers\Controller;
use App\Models\Classroom;
use App\Models\Course;
use App\Models\Homework;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;

class TeachersController extends Controller
{
    public function index(Request $request)
    {
        $schoolId = app()->bound('current_school_id') ? app('current_school_id') : null;
        if (!$schoolId) abort(403, 'School context missing.');

        $q = trim((string)$request->get('q',''));

        $teachers = User::where('school_id',$schoolId)
            ->where('role','teacher')
            ->when($q !== '', fn($qq)=>$qq->where('name','like',"%$q%"))
            ->with(['teacherClassrooms.level'])
            ->orderBy('name')
            ->get();

        // per teacher stats
        $teachers = $teachers->map(function($t) use ($schoolId) {
            $t->courses_count = Course::where('school_id',$schoolId)->where('teacher_id',$t->id)->count();
            $t->homeworks_count = Homework::where('school_id',$schoolId)->where('teacher_id',$t->id)->count();

            $lastCourse = Course::where('school_id',$schoolId)->where('teacher_id',$t->id)->latest()->value('created_at');
            $lastHomework = Homework::where('school_id',$schoolId)->where('teacher_id',$t->id)->latest()->value('created_at');

            $t->last_activity = collect([$lastCourse,$lastHomework])->filter()->sortDesc()->first();

            return $t;
        });

        $classrooms = Classroom::where('school_id',$schoolId)->with('level')->orderBy('name')->get(['id','name','level_id']);

        return view('director.teachers.index', compact('teachers','classrooms','q'));
    }

    public function toggleActive(Request $request, User $teacher)
    {
        $schoolId = app()->bound('current_school_id') ? app('current_school_id') : null;
        if (!$schoolId) abort(403, 'School context missing.');

        abort_unless($teacher->school_id == $schoolId && $teacher->role === 'teacher', 404);

        $teacher->is_active = !((bool)$teacher->is_active);
        $teacher->save();

        return back()->with('success', 'Statut mis à jour ✅');
    }

    public function assignClassrooms(Request $request, User $teacher)
    {
        $schoolId = app()->bound('current_school_id') ? app('current_school_id') : null;
        if (!$schoolId) abort(403, 'School context missing.');

        abort_unless($teacher->school_id == $schoolId && $teacher->role === 'teacher', 404);

        $classroomIds = collect($request->input('classrooms', []))
            ->map(fn($v)=>(int)$v)
            ->filter()
            ->values()
            ->all();

        // verify classrooms belong to this school
        $validIds = Classroom::where('school_id',$schoolId)->whereIn('id',$classroomIds)->pluck('id')->all();

        // sync pivot with pivot data
        $syncData = [];
        foreach ($validIds as $cid) {
            $syncData[$cid] = [
                'school_id' => $schoolId,
                'assigned_by_user_id' => auth()->id(),
            ];
        }

        $teacher->teacherClassrooms()->sync($syncData);

        return back()->with('success', 'Affectations mises à jour ✅');
    }
}
