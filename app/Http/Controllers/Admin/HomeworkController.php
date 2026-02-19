<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Classroom;
use App\Models\Homework;
use App\Services\NotificationService;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Schema;

class HomeworkController extends Controller
{
    public function index(Request $request)
    {
        $schoolId = app()->bound('current_school_id') ? (int) app('current_school_id') : 0;
        if (!$schoolId) {
            abort(403, 'School context missing.');
        }

        $q = trim((string) $request->get('q', ''));
        $statusFilter = self::normalizeStatus((string) $request->get('status', 'all'));
        $classroomId = (int) $request->get('classroom_id', 0);
        $dateFilter = trim((string) $request->get('date', ''));
        if ($dateFilter !== '' && !preg_match('/^\d{4}-\d{2}-\d{2}$/', $dateFilter)) {
            $dateFilter = '';
        }
        $hasStatusColumn = $this->hasStatusColumn();

        $homeworks = Homework::query()
            ->where('school_id', $schoolId)
            ->when($q !== '', function ($query) use ($q) {
                $query->where(function ($w) use ($q) {
                    $w->where('title', 'like', "%{$q}%")
                        ->orWhereHas('classroom', fn ($c) => $c->where('name', 'like', "%{$q}%"))
                        ->orWhereHas('teacher', fn ($t) => $t->where('name', 'like', "%{$q}%"));
                });
            })
            ->when($classroomId > 0, fn ($query) => $query->where('classroom_id', $classroomId))
            ->when($dateFilter !== '', function ($query) use ($dateFilter) {
                $query->whereDate('created_at', $dateFilter);
            })
            ->when($statusFilter !== 'all' && $hasStatusColumn, function ($query) use ($statusFilter) {
                $this->applyNormalizedStatusFilter($query, $statusFilter);
            })
            ->with(['classroom.level', 'teacher', 'attachments'])
            ->withCount('attachments')
            ->when($hasStatusColumn, function ($query) {
                $query->orderByRaw("CASE
                    WHEN LOWER(COALESCE(status, '')) IN ('pending','draft','') THEN 0
                    WHEN LOWER(COALESCE(status, '')) IN ('approved','confirmed') THEN 1
                    ELSE 2
                END");
            })
            ->latest()
            ->paginate(15)
            ->withQueryString();

        $statsBase = Homework::query()->where('school_id', $schoolId);
        $stats = [
            'pending' => $hasStatusColumn ? (clone $statsBase)->pending()->count() : 0,
            'approved' => $hasStatusColumn ? (clone $statsBase)->approved()->count() : 0,
            'rejected' => $hasStatusColumn
                ? (clone $statsBase)->whereIn('status', ['rejected', 'cancelled', 'archived'])->count()
                : 0,
            'this_week' => (clone $statsBase)->where('created_at', '>=', Carbon::now()->subDays(7))->count(),
        ];

        $classrooms = Classroom::query()
            ->where('school_id', $schoolId)
            ->orderBy('name')
            ->get(['id', 'name']);

        return view('admin.homeworks.index', compact('homeworks', 'q', 'statusFilter', 'stats', 'classroomId', 'dateFilter', 'classrooms'));
    }

    public function create()
    {
        $schoolId = app()->bound('current_school_id') ? (int) app('current_school_id') : 0;
        if (!$schoolId) {
            abort(403, 'School context missing.');
        }

        $classrooms = Classroom::query()
            ->where('school_id', $schoolId)
            ->with('level:id,name,school_id')
            ->orderBy('name')
            ->get();

        return view('admin.homeworks.create', compact('classrooms'));
    }

    public function store(Request $request)
    {
        $schoolId = app()->bound('current_school_id') ? (int) app('current_school_id') : 0;
        if (!$schoolId) {
            abort(403, 'School context missing.');
        }

        $data = $request->validate([
            'classroom_id' => ['required', 'integer', 'exists:classrooms,id'],
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'due_at' => ['nullable', 'date'],
        ]);

        $payload = [
            'school_id' => $schoolId,
            'classroom_id' => (int) $data['classroom_id'],
            'teacher_id' => auth()->id(),
            'title' => $data['title'],
            'description' => $data['description'] ?? null,
            'due_at' => $data['due_at'] ?? null,
        ];
        if ($this->hasColumn('status')) {
            $payload['status'] = 'pending';
        }

        Homework::create($payload);

        return redirect()->route('admin.homeworks.index')->with('success', 'Devoir ajoute.');
    }

    public function approve(Homework $homework)
    {
        $schoolId = app()->bound('current_school_id') ? (int) app('current_school_id') : 0;
        if (!$schoolId) {
            abort(403, 'School context missing.');
        }

        abort_unless((int) ($homework->school_id ?? 0) === $schoolId, 404);

        $payload = [];
        if ($this->hasColumn('status')) {
            $payload['status'] = 'approved';
        }
        if ($this->hasColumn('approved_at')) {
            $payload['approved_at'] = now();
        }
        if ($this->hasColumn('approved_by')) {
            $payload['approved_by'] = auth()->id();
        }
        if ($this->hasColumn('rejected_at')) {
            $payload['rejected_at'] = null;
        }
        if ($this->hasColumn('rejected_by')) {
            $payload['rejected_by'] = null;
        }
        if ($payload !== []) {
            $homework->update($payload);
        }

        try {
            $service = app(NotificationService::class);
            $parentIds = $service->parentIdsByClassroom((int) $homework->classroom_id, $schoolId);
            $studentIds = $service->studentUserIdsByClassroom((int) $homework->classroom_id, $schoolId);
            $teacherIds = array_filter([(int) ($homework->teacher_id ?? 0)]);

            $service->notifyUsers(
                array_values(array_unique(array_merge($parentIds, $studentIds, $teacherIds))),
                'homework',
                'Devoir approuve',
                (string) ($homework->title ?: 'Un devoir a ete valide pour votre classe.'),
                [
                    'homework_id' => (int) $homework->id,
                    'classroom_id' => (int) $homework->classroom_id,
                ]
            );
        } catch (\Throwable $e) {
            Log::warning('Homework approval notification failed', [
                'homework_id' => $homework->id,
                'error' => $e->getMessage(),
            ]);
        }

        return back()->with('success', 'Devoir approuve.');
    }

    public function reject(Homework $homework)
    {
        $schoolId = app()->bound('current_school_id') ? (int) app('current_school_id') : 0;
        if (!$schoolId) {
            abort(403, 'School context missing.');
        }

        abort_unless((int) ($homework->school_id ?? 0) === $schoolId, 404);

        $payload = [];
        if ($this->hasColumn('status')) {
            $payload['status'] = 'rejected';
        }
        if ($this->hasColumn('rejected_at')) {
            $payload['rejected_at'] = now();
        }
        if ($this->hasColumn('rejected_by')) {
            $payload['rejected_by'] = auth()->id();
        }
        if ($this->hasColumn('approved_at')) {
            $payload['approved_at'] = null;
        }
        if ($this->hasColumn('approved_by')) {
            $payload['approved_by'] = null;
        }
        if ($payload !== []) {
            $homework->update($payload);
        }

        $teacherId = (int) ($homework->teacher_id ?? 0);
        if ($teacherId > 0) {
            try {
                app(NotificationService::class)->notifyUsers(
                    [$teacherId],
                    'homework',
                    'Devoir refuse',
                    (string) ($homework->title ?: 'Votre devoir a ete refuse.'),
                    ['homework_id' => (int) $homework->id, 'url' => route('teacher.homeworks.index')]
                );
            } catch (\Throwable $e) {
                Log::warning('Homework rejection notification failed', [
                    'homework_id' => $homework->id,
                    'error' => $e->getMessage(),
                ]);
            }
        }

        return back()->with('success', 'Devoir rejete.');
    }

    public function show(Homework $homework)
    {
        $schoolId = app()->bound('current_school_id') ? (int) app('current_school_id') : 0;
        if (!$schoolId) {
            abort(403, 'School context missing.');
        }

        abort_unless((int) ($homework->school_id ?? 0) === $schoolId, 404);
        $homework->load(['classroom.level', 'teacher:id,name,email', 'attachments']);

        return view('admin.homeworks.show', compact('homework'));
    }

    private function hasColumn(string $column): bool
    {
        return Schema::hasTable('homeworks') && Schema::hasColumn('homeworks', $column);
    }

    private function hasStatusColumn(): bool
    {
        return $this->hasColumn('status');
    }

    private static function normalizeStatus(?string $status): string
    {
        $value = strtolower(trim((string) $status));

        return match ($value) {
            '', 'draft', 'pending' => 'pending',
            'confirmed', 'approved' => 'approved',
            'archived', 'cancelled', 'rejected' => 'rejected',
            'all' => 'all',
            default => 'pending',
        };
    }

    private function applyNormalizedStatusFilter($query, string $status): void
    {
        if ($status === 'pending') {
            $query->pending();
            return;
        }

        if ($status === 'approved') {
            $query->approved();
            return;
        }

        if ($status === 'rejected') {
            $query->whereIn('status', ['rejected', 'cancelled', 'archived']);
        }
    }
}
