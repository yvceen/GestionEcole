<?php

namespace App\Http\Controllers\Parent;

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

    public function index()
    {
        $schoolId = $this->schoolId();
        $parentId = auth()->id();

        $q = Message::query()
            ->where('school_id', $schoolId)
            ->where('status', 'approved')
            ->where(function ($qq) use ($parentId) {
                $qq->where(function ($x) use ($parentId) {
                    $x->where('target_type', 'user')->where('target_id', $parentId);
                })->orWhere(function ($x) use ($parentId) {
                    $x->where('target_type', 'user')
                      ->whereNotNull('target_user_ids')
                      ->whereJsonContains('target_user_ids', $parentId);
                });
            });

        // ✅ classroom messages for parent via students table
        if (Schema::hasTable('students')
            && Schema::hasColumn('students', 'parent_id')
            && Schema::hasColumn('students', 'classroom_id')
        ) {
            $classroomIds = DB::table('students')
                ->where('parent_id', $parentId)
                ->whereNotNull('classroom_id')
                ->pluck('classroom_id')
                ->unique()
                ->values()
                ->all();

            if (!empty($classroomIds)) {
                $q->orWhere(function ($x) use ($classroomIds) {
                    $x->where('school_id', $this->schoolId())
                      ->where('status', 'approved')
                      ->where('target_type', 'classroom')
                      ->whereIn('target_id', $classroomIds);
                });
            }
        }

        $messages = $q->latest('created_at')->paginate(15);

        return view('parent.messages.index', compact('messages'));
    }

    public function create()
    {
        $schoolId = $this->schoolId();

        // recipients: admins + teachers (+ director optional) in same school
        $recipients = collect();
        if (Schema::hasTable('users') && Schema::hasColumn('users', 'role') && Schema::hasColumn('users', 'school_id')) {
            $recipients = DB::table('users')
                ->where('school_id', $schoolId)
                ->whereIn('role', ['admin', 'teacher', 'director'])
                ->select('id', 'name', 'role')
                ->orderBy('role')
                ->orderBy('name')
                ->get();
        }

        return view('parent.messages.create', compact('recipients'));
    }

    public function store(Request $request)
    {
        $schoolId = $this->schoolId();
        $parent   = auth()->user();

        $data = $request->validate([
            'recipient_id' => ['required', 'integer', 'min:1'],
            'subject'      => ['nullable', 'string', 'max:255'],
            'body'         => ['required', 'string', 'min:2'],
        ]);

        $payload = [
            'school_id'         => $schoolId,
            'sender_id'         => $parent->id,
            'sender_role'       => $parent->role ?? 'parent',
            'target_type'       => 'user',
            'target_id'         => (int)$data['recipient_id'],
            'target_user_ids'   => null,
            'subject'           => $data['subject'] ?? null,
            'body'              => $data['body'],
            'approval_required' => 0,
            'status'            => 'approved',
            'approved_by'       => $parent->id,
            'approved_at'       => now(),
            'rejected_by'       => null,
            'rejected_at'       => null,
            'rejection_reason'  => null,
        ];

        $msg = Message::create($payload);

        return redirect()->route('parent.messages.show', $msg)->with('success', 'Message envoyé ✅');
    }

    public function show(Message $message)
    {
        $schoolId = $this->schoolId();
        $parentId = auth()->id();

        abort_unless((int)$message->school_id === $schoolId, 404);
        abort_unless($message->status === 'approved', 403);

        // direct to parent (single or json)
        $direct =
            ($message->target_type === 'user' && (int)$message->target_id === (int)$parentId)
            || ($message->target_type === 'user' && is_array($message->target_user_ids) && in_array((int)$parentId, array_map('intval', $message->target_user_ids), true));

        if ($direct) {
            return view('parent.messages.show', compact('message'));
        }

        // classroom message for parent's children
        if ($message->target_type === 'classroom'
            && Schema::hasTable('students')
            && Schema::hasColumn('students', 'parent_id')
            && Schema::hasColumn('students', 'classroom_id')
        ) {
            $ok = DB::table('students')
                ->where('parent_id', $parentId)
                ->where('classroom_id', (int)$message->target_id)
                ->exists();

            abort_unless($ok, 403);

            return view('parent.messages.show', compact('message'));
        }

        abort(403);
    }
}