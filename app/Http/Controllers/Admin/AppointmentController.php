<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Appointment;
use App\Services\NotificationService;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Schema;

class AppointmentController extends Controller
{
    private array $columns = [];

    public function index(Request $request)
    {
        $schoolId = $this->currentSchoolIdOrFailIfScoped();
        $q = trim((string) $request->get('q', ''));
        $statusFilter = self::normalizeStatus((string) $request->get('status', 'all'));
        $hasStatusColumn = $this->hasColumn('status');
        $orderDateColumn = $this->hasColumn('scheduled_at')
            ? 'scheduled_at'
            : ($this->hasColumn('date') ? 'date' : 'created_at');

        $items = Appointment::query()
            ->with(['parentUser:id,name'])
            ->when($this->hasColumn('school_id'), fn ($query) => $query->where('school_id', $schoolId))
            ->when($q, function ($query) use ($q) {
                $query->where(function ($scope) use ($q) {
                    $scope->where('title', 'like', "%{$q}%")
                        ->orWhere(function ($inner) use ($q) {
                            if ($this->hasColumn('parent_phone')) {
                                $inner->orWhere('parent_phone', 'like', "%{$q}%");
                            }

                            if ($this->hasColumn('parent_name')) {
                                $inner->orWhere('parent_name', 'like', "%{$q}%");
                            }

                            $inner->orWhereHas('parentUser', function ($userQuery) use ($q) {
                                $userQuery->where('name', 'like', "%{$q}%");
                            });
                        });
                });
            })
            ->when($statusFilter !== 'all' && $hasStatusColumn, function ($query) use ($statusFilter) {
                $this->applyNormalizedStatusFilter($query, $statusFilter);
            })
            ->when($hasStatusColumn, function ($query) {
                $query->orderByRaw("CASE
                    WHEN LOWER(COALESCE(status, '')) IN ('pending','draft','') THEN 0
                    WHEN LOWER(COALESCE(status, '')) IN ('approved','confirmed') THEN 1
                    ELSE 2
                END");
            })
            ->orderByDesc($orderDateColumn)
            ->paginate(10)
            ->withQueryString();

        $statsBase = Appointment::query()
            ->when($this->hasColumn('school_id'), fn ($query) => $query->where('school_id', $schoolId));
        $stats = [
            'pending' => $hasStatusColumn
                ? (clone $statsBase)->where(function ($q) {
                    $q->whereNull('status')
                        ->orWhere('status', '')
                        ->orWhereIn('status', ['pending', 'draft']);
                })->count()
                : 0,
            'approved' => $hasStatusColumn
                ? (clone $statsBase)->whereIn('status', ['approved', 'confirmed'])->count()
                : 0,
            'rejected' => $hasStatusColumn
                ? (clone $statsBase)->whereIn('status', ['rejected', 'cancelled', 'archived'])->count()
                : 0,
            'this_week' => $this->hasColumn('created_at')
                ? (clone $statsBase)->where('created_at', '>=', Carbon::now()->subDays(7))->count()
                : 0,
        ];

        return view('admin.appointments.index', compact('items', 'q', 'statusFilter', 'stats'));
    }

    public function create()
    {
        return view('admin.appointments.create');
    }

    public function store(Request $request)
    {
        $schoolId = $this->currentSchoolIdOrFailIfScoped();
        $data = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'message' => ['nullable', 'string'],
            'date' => ['required', 'date'],
            'status' => ['nullable', 'in:draft,pending,confirmed,approved,archived,cancelled,rejected'],
            'parent_phone' => ['nullable', 'string', 'max:40'],
        ]);

        $payload = [
            'parent_user_id' => null,
            'parent_phone' => $data['parent_phone'] ?? null,
            'title' => $data['title'],
        ];

        if ($this->hasColumn('status')) {
            $payload['status'] = self::normalizeStatus($data['status'] ?? 'pending');
        }

        if ($this->hasColumn('message')) {
            $payload['message'] = $data['message'] ?? null;
        }
        if ($this->hasColumn('school_id')) {
            $payload['school_id'] = $schoolId;
        }

        if ($this->hasColumn('scheduled_at')) {
            $payload['scheduled_at'] = $data['date'];
        } elseif ($this->hasColumn('date')) {
            $payload['date'] = $data['date'];
        }

        Appointment::create($payload);

        return redirect()
            ->route('admin.appointments.index')
            ->with('success', 'Rendez-vous cree avec succes.');
    }

    public function edit(Appointment $appointment)
    {
        $this->ensureTenantOwnership($appointment);
        return view('admin.appointments.edit', compact('appointment'));
    }

    public function update(Request $request, Appointment $appointment)
    {
        $this->ensureTenantOwnership($appointment);
        $data = $request->validate([
            'status' => ['required', 'in:draft,pending,confirmed,approved,archived,cancelled,rejected'],
        ]);

        if ($this->hasColumn('status')) {
            $appointment->update(['status' => self::normalizeStatus($data['status'])]);
        }

        return redirect()->route('admin.appointments.index')->with('success', 'Rendez-vous mis a jour.');
    }

    public function show(Appointment $appointment)
    {
        $this->ensureTenantOwnership($appointment);
        $appointment->loadMissing('parentUser:id,name,email,phone');
        return view('admin.appointments.show', compact('appointment'));
    }

    public function approve(Appointment $appointment)
    {
        $this->ensureTenantOwnership($appointment);
        $recipientParentId = (int) ($appointment->parent_user_id ?? 0);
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

        if ($payload !== []) {
            $appointment->update($payload);
        }

        if ($recipientParentId > 0) {
            try {
                app(NotificationService::class)->notifyUsers(
                    [$recipientParentId],
                    'appointment',
                    'Rendez-vous approuve',
                    'Votre demande de rendez-vous a ete approuvee.',
                    ['url' => route('parent.appointments.create'), 'appointment_id' => $appointment->id]
                );
            } catch (\Throwable $e) {
                Log::warning('Appointment approve notification failed', [
                    'appointment_id' => $appointment->id,
                    'error' => $e->getMessage(),
                ]);
            }
        }

        return back()->with('success', 'Rendez-vous approuve.');
    }

    public function reject(Appointment $appointment)
    {
        $this->ensureTenantOwnership($appointment);
        $recipientParentId = (int) ($appointment->parent_user_id ?? 0);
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

        if ($payload !== []) {
            $appointment->update($payload);
        }

        if ($recipientParentId > 0) {
            try {
                app(NotificationService::class)->notifyUsers(
                    [$recipientParentId],
                    'appointment',
                    'Rendez-vous rejete',
                    'Votre demande de rendez-vous a ete rejetee.',
                    ['url' => route('parent.appointments.create'), 'appointment_id' => $appointment->id]
                );
            } catch (\Throwable $e) {
                Log::warning('Appointment reject notification failed', [
                    'appointment_id' => $appointment->id,
                    'error' => $e->getMessage(),
                ]);
            }
        }

        return back()->with('success', 'Rendez-vous rejete.');
    }

    public function destroy(Appointment $appointment)
    {
        $this->ensureTenantOwnership($appointment);
        $appointment->delete();
        return redirect()->route('admin.appointments.index')->with('success', 'Rendez-vous supprime.');
    }

    private function hasColumn(string $column): bool
    {
        if ($this->columns === []) {
            $this->columns = Schema::hasTable('appointments')
                ? Schema::getColumnListing('appointments')
                : [];
        }

        return in_array($column, $this->columns, true);
    }

    private function currentSchoolIdOrFailIfScoped(): int
    {
        if (!$this->hasColumn('school_id')) {
            return 0;
        }

        $schoolId = app()->bound('current_school_id') ? (int) app('current_school_id') : 0;
        if ($schoolId <= 0) {
            abort(403, 'School context missing.');
        }

        return $schoolId;
    }

    private function ensureTenantOwnership(Appointment $appointment): void
    {
        if (!$this->hasColumn('school_id')) {
            return;
        }

        $schoolId = $this->currentSchoolIdOrFailIfScoped();
        abort_unless((int) ($appointment->school_id ?? 0) === $schoolId, 404);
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
            $query->where(function ($q) {
                $q->whereNull('status')
                    ->orWhere('status', '')
                    ->orWhereIn('status', ['pending', 'draft']);
            });
            return;
        }

        if ($status === 'approved') {
            $query->whereIn('status', ['approved', 'confirmed']);
            return;
        }

        if ($status === 'rejected') {
            $query->whereIn('status', ['rejected', 'cancelled', 'archived']);
        }
    }
}
