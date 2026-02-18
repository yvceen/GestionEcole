<?php

namespace App\Http\Controllers\Parent;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreMessageRequest;
use App\Models\Message;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class MessageController extends Controller
{
    private function schoolId(): int
    {
        $schoolId = app()->bound('current_school_id') ? (int) app('current_school_id') : 0;
        if (!$schoolId) {
            abort(403, 'School context missing.');
        }

        return $schoolId;
    }

    public function index()
    {
        $schoolId = $this->schoolId();
        $parentId = Auth::id();

        abort_unless($parentId, 401, 'User not authenticated.');

        $query = Message::query()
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

        // Classroom messages for parent via students.parent_user_id
        if (
            Schema::hasTable('students')
            && Schema::hasColumn('students', 'parent_user_id')
            && Schema::hasColumn('students', 'classroom_id')
        ) {
            $classroomIds = DB::table('students')
                ->where('parent_user_id', $parentId)
                ->whereNotNull('classroom_id')
                ->pluck('classroom_id')
                ->unique()
                ->values()
                ->all();

            if (!empty($classroomIds)) {
                $query->orWhere(function ($x) use ($classroomIds, $schoolId) {
                    $x->where('school_id', $schoolId)
                        ->where('status', 'approved')
                        ->where('target_type', 'classroom')
                        ->whereIn('target_id', $classroomIds);
                });
            }
        }

        $messages = $query->latest('created_at')->paginate(15);

        return view('parent.messages.index', compact('messages'));
    }

    public function create()
    {
        $schoolId = $this->schoolId();

        // Recipients: admins + teachers + director in same school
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

    public function store(StoreMessageRequest $request)
    {
        $schoolId = $this->schoolId();
        $parent = Auth::user();

        $data = $request->validated();

        $message = Message::create([
            'school_id' => $schoolId,
            'sender_id' => $parent->id,
            'sender_role' => $parent->role ?? 'parent',
            'target_type' => 'user',
            'target_id' => (int) $data['recipient_id'],
            'target_user_ids' => null,
            'subject' => $data['subject'] ?? null,
            'body' => $data['body'],
            'approval_required' => 0,
            'status' => 'approved',
            'approved_by' => $parent->id,
            'approved_at' => now(),
            'rejected_by' => null,
            'rejected_at' => null,
            'rejection_reason' => null,
        ]);

        return redirect()->route('parent.messages.show', $message)->with('success', 'Message envoye.');
    }

    public function show(Message $message)
    {
        $schoolId = $this->schoolId();
        $parentId = Auth::id();

        abort_unless((int) $message->school_id === $schoolId, 404);
        abort_unless($message->status === 'approved', 403);

        $isDirect =
            ($message->target_type === 'user' && (int) $message->target_id === (int) $parentId)
            || (
                $message->target_type === 'user'
                && is_array($message->target_user_ids)
                && in_array((int) $parentId, array_map('intval', $message->target_user_ids), true)
            );

        if ($isDirect) {
            return view('parent.messages.show', compact('message'));
        }

        // Classroom message for parent's children via students.parent_user_id
        if (
            $message->target_type === 'classroom'
            && Schema::hasTable('students')
            && Schema::hasColumn('students', 'parent_user_id')
            && Schema::hasColumn('students', 'classroom_id')
        ) {
            $hasChildInClassroom = DB::table('students')
                ->where('parent_user_id', $parentId)
                ->where('classroom_id', (int) $message->target_id)
                ->exists();

            abort_unless($hasChildInClassroom, 403);

            return view('parent.messages.show', compact('message'));
        }

        abort(403);
    }
}
