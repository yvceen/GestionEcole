<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Message;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class MessageController extends Controller
{
    private function schoolId(): int
    {
        $schoolId = app()->bound('current_school_id') ? (int) app('current_school_id') : 0;
        if (!$schoolId) abort(403, 'School context missing.');
        return $schoolId;
    }

    public function index(Request $request)
    {
        $schoolId = $this->schoolId();
        $adminId  = auth()->id();

        $folder = $request->get('folder', 'inbox'); // inbox | sent
        $qText  = trim((string) $request->get('q', ''));

        $counts = [
            'inbox'   => Message::query()->forSchool($schoolId)->approved()->addressedToUser($adminId)->count(),
            'pending' => Message::query()->forSchool($schoolId)->pending()->count(),
            'sent'    => Message::query()->forSchool($schoolId)->where('sender_id', $adminId)->count(),
        ];

        $query = Message::query()
            ->forSchool($schoolId)
            ->with(['sender']);

        if ($folder === 'sent') {
            $query->where('sender_id', $adminId);
        } else {
            $query->approved()->addressedToUser($adminId);
        }

        if ($qText !== '') {
            $query->where(function ($x) use ($qText) {
                $x->where('subject', 'like', "%{$qText}%")
                  ->orWhere('body', 'like', "%{$qText}%");
            });
        }

        $messages = $query->latest('created_at')->paginate(15)->withQueryString();

        return view('admin.messages.index', compact('messages', 'counts', 'folder'));
    }

    public function pending()
    {
        $schoolId = $this->schoolId();

        $pending = Message::query()
            ->forSchool($schoolId)
            ->pending()
            ->with(['sender'])
            ->latest('created_at')
            ->paginate(15);

        return view('admin.messages.pending', compact('pending'));
    }

    public function create()
    {
        $schoolId = $this->schoolId();

        // Classrooms
        $classrooms = collect();
        if (Schema::hasTable('classrooms')) {
            $classrooms = DB::table('classrooms')
                ->when(Schema::hasColumn('classrooms', 'school_id'), fn($q) => $q->where('school_id', $schoolId))
                ->select('id', 'name')
                ->orderBy('name')
                ->get();
        }

        // Users lists (parents/teachers)
        $parents  = collect();
        $teachers = collect();

        if (Schema::hasTable('users') && Schema::hasColumn('users', 'role')) {
            $base = DB::table('users')
                ->when(Schema::hasColumn('users', 'school_id'), fn($q) => $q->where('school_id', $schoolId))
                ->select('id', 'name', 'role')
                ->orderBy('name');

            $parents  = (clone $base)->where('role', 'parent')->get();
            $teachers = (clone $base)->where('role', 'teacher')->get();
        }

        return view('admin.messages.create', compact('classrooms', 'parents', 'teachers'));
    }

    public function store(Request $request)
    {
        $schoolId = $this->schoolId();
        $admin    = auth()->user();

        $data = $request->validate([
            'subject'       => ['nullable', 'string', 'max:255'],
            'body'          => ['required', 'string', 'min:2'],

            'classroom_id'  => ['nullable', 'integer', 'min:1'],

            // multi recipients
            'parent_ids'    => ['nullable', 'array'],
            'parent_ids.*'  => ['integer', 'min:1'],

            'teacher_ids'   => ['nullable', 'array'],
            'teacher_ids.*' => ['integer', 'min:1'],
        ]);

        $classroomId = (int)($data['classroom_id'] ?? 0);

        $parentIds  = array_values(array_unique(array_map('intval', $data['parent_ids'] ?? [])));
        $teacherIds = array_values(array_unique(array_map('intval', $data['teacher_ids'] ?? [])));
        $userIds    = array_values(array_unique(array_merge($parentIds, $teacherIds)));

        // Rule: either classroom OR at least one user
        if ($classroomId && count($userIds) > 0) {
            return back()->withErrors([
                'classroom_id' => 'Veuillez choisir soit une classe, soit des utilisateurs (pas les deux).',
            ])->withInput();
        }

        if (!$classroomId && count($userIds) === 0) {
            return back()->withErrors([
                'classroom_id' => 'Veuillez choisir au moins une classe ou un utilisateur.',
            ])->withInput();
        }

        $payload = [
            'school_id'         => $schoolId,
            'sender_id'         => $admin->id,
            'sender_role'       => $admin->role ?? 'admin',
            'subject'           => $data['subject'] ?? null,
            'body'              => $data['body'],
            'approval_required' => false,
            'status'            => 'approved',
            'approved_by'       => $admin->id,
            'approved_at'       => now(),
            'rejected_by'       => null,
            'rejected_at'       => null,
            'rejection_reason'  => null,
        ];

        if ($classroomId) {
            $payload['target_type']     = 'classroom';
            $payload['target_id']       = $classroomId;
            $payload['target_user_ids'] = null;
        } else {
            $payload['target_type']     = 'user';
            $payload['target_id']       = null;        // ✅ since we use JSON list
            $payload['target_user_ids'] = $userIds;     // ✅ multi recipients
        }

        $msg = Message::create($payload);

        return redirect()->route('admin.messages.show', $msg)->with('success', 'Message envoyé ✅');
    }

    public function show(Message $message)
    {
        $schoolId = $this->schoolId();
        abort_unless((int)$message->school_id === $schoolId, 404);

        $message->load(['sender', 'approver', 'rejecter']);

        return view('admin.messages.show', compact('message'));
    }

    public function approve(Message $message)
    {
        $schoolId = $this->schoolId();
        abort_unless((int)$message->school_id === $schoolId, 404);

        if ($message->status !== 'pending') {
            return back()->with('success', 'Ce message est déjà traité.');
        }

        $admin = auth()->user();

        $message->update([
            'status'           => 'approved',
            'approved_by'      => $admin->id,
            'approved_at'      => now(),
            'rejected_by'      => null,
            'rejected_at'      => null,
            'rejection_reason' => null,
        ]);

        return redirect()->route('admin.messages.pending')->with('success', 'Message approuvé ✅');
    }

    public function reject(Request $request, Message $message)
    {
        $schoolId = $this->schoolId();
        abort_unless((int)$message->school_id === $schoolId, 404);

        if ($message->status !== 'pending') {
            return back()->with('success', 'Ce message est déjà traité.');
        }

        $data = $request->validate([
            'reason' => ['nullable', 'string', 'max:255'],
        ]);

        $admin = auth()->user();

        $message->update([
            'status'           => 'rejected',
            'rejected_by'      => $admin->id,
            'rejected_at'      => now(),
            'approved_by'      => null,
            'approved_at'      => null,
            'rejection_reason' => $data['reason'] ?? 'Refusé',
        ]);

        return redirect()->route('admin.messages.pending')->with('success', 'Message refusé ✅');
    }
}