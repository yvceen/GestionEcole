<?php

namespace App\Http\Controllers\Teacher;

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
        $schoolId  = $this->schoolId();
        $teacherId = auth()->id();

        $messages = Message::query()
            ->where('school_id', $schoolId)
            ->where('status', 'approved')
            ->where(function ($q) use ($teacherId) {
                $q->where(function ($x) use ($teacherId) {
                    $x->where('target_type', 'user')
                      ->where('target_id', $teacherId);
                })->orWhere(function ($x) use ($teacherId) {
                    $x->where('target_type', 'user')
                      ->whereNotNull('target_user_ids')
                      ->whereJsonContains('target_user_ids', $teacherId);
                });
            })
            ->latest('created_at')
            ->paginate(15);

        return view('teacher.messages.index', compact('messages'));
    }

    public function create()
    {
        $schoolId  = $this->schoolId();
        $teacherId = auth()->id();

        // ✅ Classrooms assigned to teacher (try common pivot names)
        $classrooms = collect();

        if (Schema::hasTable('classroom_teacher')) {
            $classrooms = DB::table('classrooms')
                ->join('classroom_teacher', 'classrooms.id', '=', 'classroom_teacher.classroom_id')
                ->where('classroom_teacher.teacher_id', $teacherId)
                ->select('classrooms.*')
                ->orderBy('classrooms.id', 'desc')
                ->get();
        } elseif (Schema::hasTable('classroom_user')) {
            $classrooms = DB::table('classrooms')
                ->join('classroom_user', 'classrooms.id', '=', 'classroom_user.classroom_id')
                ->where('classroom_user.user_id', $teacherId)
                ->select('classrooms.*')
                ->orderBy('classrooms.id', 'desc')
                ->get();
        }

        // ✅ Parents list (optional): from users table if exists
        $parents = collect();
        if (Schema::hasTable('users') && Schema::hasColumn('users', 'role') && Schema::hasColumn('users', 'school_id')) {
            $parents = DB::table('users')
                ->where('school_id', $schoolId)
                ->where('role', 'parent')
                ->select('id', 'name', 'role')
                ->orderBy('name')
                ->get();
        }

        return view('teacher.messages.create', compact('classrooms', 'parents'));
    }

    public function store(Request $request)
    {
        $schoolId  = $this->schoolId();
        $teacher   = auth()->user();

        $data = $request->validate([
            'subject'      => ['nullable', 'string', 'max:255'],
            'body'         => ['required', 'string', 'min:2'],
            'classroom_id' => ['nullable', 'integer', 'min:1'],
            'parent_ids'   => ['nullable', 'array'],
            'parent_ids.*' => ['integer', 'min:1'],
        ]);

        $classroomId = (int)($data['classroom_id'] ?? 0);
        $parentIds   = collect($data['parent_ids'] ?? [])->filter()->map(fn($v)=>(int)$v)->unique()->values()->all();

        if (!$classroomId && empty($parentIds)) {
            return back()->withErrors([
                'classroom_id' => 'Choisis une classe ou des parents.',
            ])->withInput();
        }

        // Teacher -> parents requires approval
        $payload = [
            'school_id'          => $schoolId,
            'sender_id'          => $teacher->id,
            'sender_role'        => $teacher->role ?? 'teacher',
            'subject'            => $data['subject'] ?? null,
            'body'               => $data['body'],
            'approval_required'  => 1,
            'status'             => 'pending',
            'approved_by'        => null,
            'approved_at'        => null,
            'rejected_by'        => null,
            'rejected_at'        => null,
            'rejection_reason'   => null,
        ];

        if ($classroomId) {
            $payload['target_type'] = 'classroom';
            $payload['target_id']   = $classroomId;
            $payload['target_user_ids'] = null;
        } else {
            $payload['target_type'] = 'user';
            $payload['target_id']   = null;              // multiple recipients
            $payload['target_user_ids'] = $parentIds;    // JSON
        }

        Message::create($payload);

        return redirect()->route('teacher.messages.index')->with('success', 'Message envoyé (Pending) ✅');
    }

    public function show(Message $message)
    {
        $schoolId  = $this->schoolId();
        $teacherId = auth()->id();

        abort_unless((int)$message->school_id === $schoolId, 404);

        // allow: sender OR direct recipient
        $isMine = ((int)$message->sender_id === (int)$teacherId);

        $isRecipient =
            ($message->target_type === 'user' && (int)$message->target_id === (int)$teacherId)
            || ($message->target_type === 'user' && is_array($message->target_user_ids) && in_array((int)$teacherId, array_map('intval', $message->target_user_ids), true));

        abort_unless($isMine || $isRecipient, 403);

        // if not sender, require approved
        if (!$isMine) {
            abort_unless($message->status === 'approved', 403);
        }

        return view('teacher.messages.show', compact('message'));
    }
}