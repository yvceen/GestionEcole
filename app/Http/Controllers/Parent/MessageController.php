<?php

namespace App\Http\Controllers\Parent;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreMessageRequest;
use App\Models\Message;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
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

    private function messageColumns(): array
    {
        return Schema::hasTable('messages') ? Schema::getColumnListing('messages') : [];
    }

    private function targetColumns(array $columns): array
    {
        $hasTarget = in_array('target_type', $columns, true) && in_array('target_id', $columns, true);
        $hasRecipient = in_array('recipient_type', $columns, true) && in_array('recipient_id', $columns, true);

        if ($hasTarget) {
            return ['type' => 'target_type', 'id' => 'target_id'];
        }

        if ($hasRecipient) {
            return ['type' => 'recipient_type', 'id' => 'recipient_id'];
        }

        return [];
    }

    public function index()
    {
        try {
            $schoolId = $this->schoolId();
            $parentId = Auth::id();

            abort_unless($parentId, 401, 'User not authenticated.');

            $columns = $this->messageColumns();
            $target = $this->targetColumns($columns);

            $query = Message::query();

            if (in_array('school_id', $columns, true)) {
                $query->where('school_id', $schoolId);
            }

            if (in_array('status', $columns, true)) {
                $query->where('status', 'approved');
            }

            if (empty($target)) {
                $messages = collect();

                return view('parent.messages.index', compact('messages'));
            }

            $typeColumn = $target['type'];
            $idColumn = $target['id'];
            $hasTargetUserIds = $typeColumn === 'target_type' && in_array('target_user_ids', $columns, true);

            $query->where(function ($qq) use ($typeColumn, $idColumn, $parentId, $hasTargetUserIds) {
                $qq->where(function ($x) use ($typeColumn, $idColumn, $parentId) {
                    $x->where($typeColumn, 'user')->where($idColumn, $parentId);
                });

                if ($hasTargetUserIds) {
                    $qq->orWhere(function ($x) use ($parentId) {
                        $x->where('target_type', 'user')
                            ->whereNotNull('target_user_ids')
                            ->whereJsonContains('target_user_ids', $parentId);
                    });
                }
            });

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
                    $query->orWhere(function ($x) use ($classroomIds, $schoolId, $columns, $typeColumn, $idColumn) {
                        if (in_array('school_id', $columns, true)) {
                            $x->where('school_id', $schoolId);
                        }

                        if (in_array('status', $columns, true)) {
                            $x->where('status', 'approved');
                        }

                        $x->where($typeColumn, 'classroom')
                            ->whereIn($idColumn, $classroomIds);
                    });
                }
            }

            $messages = $query->latest('created_at')->paginate(15);

            return view('parent.messages.index', compact('messages'));
        } catch (\Throwable $e) {
            Log::error($e);

            return back()->withErrors('Unable to load messages.');
        }
    }

    public function create()
    {
        $schoolId = $this->schoolId();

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
        $columns = $this->messageColumns();
        $target = $this->targetColumns($columns);

        $payload = [
            'school_id' => $schoolId,
            'sender_id' => $parent->id,
            'sender_role' => $parent->role ?? 'parent',
            'subject' => $data['subject'] ?? null,
            'body' => $data['body'],
            'approval_required' => 0,
            'status' => 'approved',
            'approved_by' => $parent->id,
            'approved_at' => now(),
            'rejected_by' => null,
            'rejected_at' => null,
            'rejection_reason' => null,
        ];

        if (!empty($target)) {
            $payload[$target['type']] = 'user';
            $payload[$target['id']] = (int) $data['recipient_id'];
        }

        if (in_array('target_user_ids', $columns, true)) {
            $payload['target_user_ids'] = null;
        }

        $message = Message::create($payload);

        return redirect()->route('parent.messages.show', $message)->with('success', 'Message envoye.');
    }

    public function show(Message $message)
    {
        $schoolId = $this->schoolId();
        $parentId = Auth::id();
        $columns = $this->messageColumns();
        $target = $this->targetColumns($columns);

        if (in_array('school_id', $columns, true)) {
            abort_unless((int) $message->school_id === $schoolId, 404);
        }

        if (in_array('status', $columns, true)) {
            abort_unless($message->status === 'approved', 403);
        }

        $isDirect = false;
        if (!empty($target)) {
            $typeColumn = $target['type'];
            $idColumn = $target['id'];
            $typeValue = $message->{$typeColumn} ?? null;
            $idValue = (int) ($message->{$idColumn} ?? 0);

            $isDirect = ($typeValue === 'user' && $idValue === (int) $parentId);

            if (
                !$isDirect
                && $typeColumn === 'target_type'
                && is_array($message->target_user_ids)
            ) {
                $isDirect = $typeValue === 'user'
                    && in_array((int) $parentId, array_map('intval', $message->target_user_ids), true);
            }
        }

        if ($isDirect) {
            return view('parent.messages.show', compact('message'));
        }

        if (
            !empty($target)
            && ($message->{$target['type']} ?? null) === 'classroom'
            && Schema::hasTable('students')
            && Schema::hasColumn('students', 'parent_user_id')
            && Schema::hasColumn('students', 'classroom_id')
        ) {
            $hasChildInClassroom = DB::table('students')
                ->where('parent_user_id', $parentId)
                ->where('classroom_id', (int) ($message->{$target['id']} ?? 0))
                ->exists();

            abort_unless($hasChildInClassroom, 403);

            return view('parent.messages.show', compact('message'));
        }

        abort(403);
    }
}
