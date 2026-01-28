<?php

namespace App\Http\Controllers\Parent;

use App\Http\Controllers\Controller;
use App\Models\Homework;
use App\Models\HomeworkAttachment;
use App\Models\Student;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class HomeworkController extends Controller
{
    public function index(Request $request)
    {
        $user     = auth()->user();
        $schoolId = app()->bound('current_school_id') ? app('current_school_id') : null;
        if (!$schoolId) abort(403, 'School context missing.');

        $children = Student::query()
            ->where('school_id', $schoolId)
            ->where('parent_user_id', $user->id)
            ->with(['classroom.level'])
            ->orderBy('full_name')
            ->get();

        $childId = $request->get('child_id');
        $q       = trim((string) $request->get('q', ''));

        $classroomIds = $children->pluck('classroom_id')->filter()->unique()->values();
        if ($childId) {
            $selectedChild = $children->firstWhere('id', (int)$childId);
            $classroomIds = $selectedChild && $selectedChild->classroom_id
                ? collect([$selectedChild->classroom_id])
                : collect([]);
        }

        $homeworks = $classroomIds->isEmpty()
            ? collect([])
            : Homework::query()
                ->where('school_id', $schoolId)
                ->whereIn('classroom_id', $classroomIds)
                ->when($q !== '', function ($query) use ($q) {
                    $query->where(function ($qq) use ($q) {
                        $qq->where('title', 'like', "%{$q}%")
                           ->orWhere('description', 'like', "%{$q}%");
                    });
                })
                ->with(['classroom.level','attachments','teacher:id,name'])
                ->latest()
                ->paginate(12)
                ->withQueryString();

        return view('parent.homeworks', [
            'children'  => $children,
            'homeworks' => $homeworks,
            'childId'   => $childId,
            'q'         => $q,
        ]);
    }

    public function download(HomeworkAttachment $attachment)
    {
        $user     = auth()->user();
        $schoolId = app()->bound('current_school_id') ? app('current_school_id') : null;
        if (!$schoolId) abort(403, 'School context missing.');

        $attachment->load('homework');

        if (!$attachment->homework || (int)$attachment->homework->school_id !== (int)$schoolId) {
            abort(404);
        }

        $hasChild = Student::query()
            ->where('school_id', $schoolId)
            ->where('parent_user_id', $user->id)
            ->where('classroom_id', $attachment->homework->classroom_id)
            ->exists();

        if (!$hasChild) abort(403);

        $fullPath = Storage::disk('public')->path($attachment->path);
        if (!file_exists($fullPath)) abort(404);

        return response()->download($fullPath, $attachment->original_name);
    }
}
