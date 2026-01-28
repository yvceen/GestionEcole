<?php

namespace App\Http\Controllers\Director;

use App\Http\Controllers\Controller;
use App\Models\Classroom;
use App\Models\Course;
use App\Models\Homework;
use App\Models\Student;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;


class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $schoolId = app()->bound('current_school_id') ? app('current_school_id') : null;
        if (!$schoolId) abort(403, 'School context missing.');

        $now = Carbon::now();
        $startOfWeek = $now->copy()->startOfWeek(Carbon::MONDAY);
        $endOfWeek   = $now->copy()->endOfWeek(Carbon::SUNDAY);

        $studentsCount  = Student::where('school_id', $schoolId)->count();
        $classroomsCount= Classroom::where('school_id', $schoolId)->count();
        $teachersCount  = User::where('school_id', $schoolId)->where('role','teacher')->count();
        $parentsCount   = User::where('school_id', $schoolId)->where('role','parent')->count();

        $coursesThisWeek = Course::where('school_id', $schoolId)
            ->whereBetween('created_at', [$startOfWeek, $endOfWeek])
            ->count();

        $homeworksThisWeek = Homework::where('school_id', $schoolId)
            ->whereBetween('created_at', [$startOfWeek, $endOfWeek])
            ->count();

        // Alerts: classrooms with 0 courses this week
        $classroomsNoCourses = Classroom::where('school_id', $schoolId)
            ->whereNotExists(function ($q) use ($schoolId, $startOfWeek, $endOfWeek) {
                $q->select(DB::raw(1))
                    ->from('courses')
                    ->whereColumn('courses.classroom_id', 'classrooms.id')
                    ->where('courses.school_id', $schoolId)
                    ->whereBetween('courses.created_at', [$startOfWeek, $endOfWeek]);
            })
            ->orderBy('name')
            ->limit(10)
            ->get(['id','name']);

        // Alerts: teachers with 0 homeworks this week
        $teachersNoHomeworks = User::where('school_id', $schoolId)
            ->where('role','teacher')
            ->whereNotExists(function ($q) use ($schoolId, $startOfWeek, $endOfWeek) {
                $q->select(DB::raw(1))
                    ->from('homeworks')
                    ->whereColumn('homeworks.teacher_id', 'users.id')
                    ->where('homeworks.school_id', $schoolId)
                    ->whereBetween('homeworks.created_at', [$startOfWeek, $endOfWeek]);
            })
            ->orderBy('name')
            ->limit(10)
            ->get(['id','name','is_active']);

        // Ranking (Top 20) classrooms by “no courses this week”
        $laggingClassrooms = Classroom::where('school_id', $schoolId)
            ->select(['id','name'])
            ->withCount([
                'teachers as teachers_count' => function ($q) use ($schoolId) {
                    $q->where('users.school_id', $schoolId);
                }
            ])
            ->get()
            ->map(function ($c) use ($schoolId, $startOfWeek, $endOfWeek) {
                $c->courses_week = Course::where('school_id',$schoolId)->where('classroom_id',$c->id)
                    ->whereBetween('created_at',[$startOfWeek,$endOfWeek])->count();
                $c->homeworks_week = Homework::where('school_id',$schoolId)->where('classroom_id',$c->id)
                    ->whereBetween('created_at',[$startOfWeek,$endOfWeek])->count();
                return $c;
            })
            ->sortBy(function($c){
                // more “late” = fewest items
                return ($c->courses_week + $c->homeworks_week);
            })
            ->take(20)
            ->values();

        return view('director.dashboard', compact(
            'studentsCount','classroomsCount','teachersCount','parentsCount',
            'coursesThisWeek','homeworksThisWeek',
            'classroomsNoCourses','teachersNoHomeworks',
            'laggingClassrooms','startOfWeek','endOfWeek'
        ));
    }
}
