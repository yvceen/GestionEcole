<?php

namespace App\Http\Controllers\Teacher;

use App\Http\Controllers\Controller;
use App\Models\Classroom;
use App\Models\Homework;
use App\Models\HomeworkAttachment;
use App\Models\User;
use App\Services\NotificationService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Schema;

class HomeworkController extends Controller
{
    public function index(Request $request)
    {
        $schoolId  = app()->bound('current_school_id') ? app('current_school_id') : null;
        if (!$schoolId) abort(403, 'School context missing.');

        $teacherId = auth()->id();

        $homeworks = Homework::query()
            ->where('school_id', $schoolId)
            ->where('teacher_id', $teacherId)
            ->with(['classroom.level','attachments'])
            ->latest()
            ->paginate(12);

        return view('teacher.homeworks.index', compact('homeworks'));
    }

    public function create(Request $request)
    {
        $schoolId  = app()->bound('current_school_id') ? app('current_school_id') : null;
        if (!$schoolId) abort(403, 'School context missing.');

        $classrooms = Classroom::query()
            ->where('school_id', $schoolId)
            ->with('level:id,name,school_id')
            ->orderBy('name')
            ->get();

        return view('teacher.homeworks.create', compact('classrooms'));
    }

    public function store(Request $request)
    {
        $schoolId  = app()->bound('current_school_id') ? app('current_school_id') : null;
        if (!$schoolId) abort(403, 'School context missing.');

        $teacherId = auth()->id();

        $data = $request->validate([
            'classroom_id' => ['required','integer'],
            'title'        => ['required','string','max:180'],
            'description'  => ['nullable','string','max:6000'],
            'due_at'       => ['nullable','date'],
            'files.*'      => ['nullable','file','max:10240'],
        ]);

        $classroomExists = Classroom::query()
            ->where('id', (int) $data['classroom_id'])
            ->where('school_id', $schoolId)
            ->exists();

        if (!$classroomExists) {
            return back()->withInput()->withErrors([
                'classroom_id' => 'Classe invalide pour cette ecole.',
            ]);
        }

        $payload = [
            'school_id'    => $schoolId,
            'classroom_id' => $data['classroom_id'],
            'teacher_id'   => $teacherId,
            'title'        => $data['title'],
            'description'  => $data['description'] ?? null,
            'due_at'       => $data['due_at'] ?? null,
        ];

        if (Schema::hasTable('homeworks') && Schema::hasColumn('homeworks', 'status')) {
            $payload['status'] = 'pending';
        }

        $hw = Homework::create($payload);

        if ($request->hasFile('files')) {
            foreach ($request->file('files') as $file) {
                $path = $file->store("schools/{$schoolId}/homeworks/{$hw->id}", 'public');

                $attachmentPayload = [
                    'homework_id'   => $hw->id,
                    'original_name' => $file->getClientOriginalName(),
                    'path'          => $path,
                    'mime'          => $file->getClientMimeType(),
                    'size'          => $file->getSize(),
                ];

                if (Schema::hasTable('homework_attachments') && Schema::hasColumn('homework_attachments', 'school_id')) {
                    $attachmentPayload['school_id'] = $schoolId;
                }

                HomeworkAttachment::create($attachmentPayload);
            }
        }

        try {
            $adminIds = User::query()
                ->where('school_id', $schoolId)
                ->where('role', User::ROLE_ADMIN)
                ->pluck('id')
                ->map(fn ($id) => (int) $id)
                ->filter()
                ->unique()
                ->values()
                ->all();

            app(NotificationService::class)->notifyUsers(
                $adminIds,
                'homework',
                'Nouveau devoir en attente',
                (string) ($hw->title ?: 'Un devoir enseignant est en attente de validation.'),
                ['homework_id' => (int) $hw->id]
            );
        } catch (\Throwable $e) {
            Log::warning('Teacher homework pending notification failed', [
                'homework_id' => $hw->id ?? null,
                'error' => $e->getMessage(),
            ]);
        }

        return redirect()->route('teacher.homeworks.index')->with('success', 'Devoir ajouté ✅');
    }
}
