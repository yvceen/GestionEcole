<?php

namespace App\Http\Controllers\Teacher;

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
            $teacherId = Auth::id();
            $columns = $this->messageColumns();
            $target = $this->targetColumns($columns);

            $query = Message::query();

            if (in_array('school_id', $columns, true)) {
                $query->where('school_id', $schoolId);
            }

            if (in_array('status', $columns, true)) {
                $query->where('status', 'approved');
            }

            if (!empty($target)) {
                $typeColumn = $target['type'];
                $idColumn = $target['id'];
                $hasTargetUserIds = $typeColumn === 'target_type' && in_array('target_user_ids', $columns, true);

                $query->where(function ($q) use ($teacherId, $typeColumn, $idColumn, $hasTargetUserIds) {
                    $q->where(function ($x) use ($teacherId, $typeColumn, $idColumn) {
                        $x->where($typeColumn, 'user')
                            ->where($idColumn, $teacherId);
                    });

                    if ($hasTargetUserIds) {
                        $q->orWhere(function ($x) use ($teacherId) {
                            $x->where('target_type', 'user')
                                ->whereNotNull('target_user_ids')
                                ->whereJsonContains('target_user_ids', $teacherId);
                        });
                    }
                });
            } else {
                $query->whereRaw('1 = 0');
            }

            $messages = $query->latest('created_at')->paginate(15);

            return view('teacher.messages.index', compact('messages'));
        } catch (\Throwable $e) {
            Log::error($e);

            return back()->withErrors('Unable to load messages.');
        }
    }

    public function create()
    {
        $schoolId = $this->schoolId();
        $teacherId = Auth::id();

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

    public function store(StoreMessageRequest $request)
    {
        $schoolId = $this->schoolId();
        $teacher = Auth::user();
        $data = $request->validated();

        $classroomId = (int) ($data['classroom_id'] ?? 0);
        $parentIds = collect($data['parent_ids'] ?? [])
            ->filter()
            ->map(fn($v) => (int) $v)
            ->unique()
            ->values()
            ->all();

        if (!$classroomId && empty($parentIds)) {
            return back()->withErrors([
                'classroom_id' => 'Choisis une classe ou des parents.',
            ])->withInput();
        }

        try {
            $columns = collect($this->messageColumns())->flip()->all();
            $now = now();

            $base = [];
            if (isset($columns['school_id'])) {
                $base['school_id'] = $schoolId;
            }
            if (isset($columns['sender_id'])) {
                $base['sender_id'] = (int) $teacher->id;
            } elseif (isset($columns['sender_user_id'])) {
                $base['sender_user_id'] = (int) $teacher->id;
            }
            if (isset($columns['sender_role'])) {
                $base['sender_role'] = $teacher->role ?? 'teacher';
            }
            if (isset($columns['subject'])) {
                $base['subject'] = $data['subject'] ?? null;
            } elseif (isset($columns['title'])) {
                $base['title'] = $data['subject'] ?? null;
            }
            if (isset($columns['body'])) {
                $base['body'] = $data['body'];
            } elseif (isset($columns['message'])) {
                $base['message'] = $data['body'];
            } elseif (isset($columns['content'])) {
                $base['content'] = $data['body'];
            }
            if (isset($columns['approval_required'])) {
                $base['approval_required'] = true;
            }
            if (isset($columns['status'])) {
                $base['status'] = 'pending';
            }
            if (isset($columns['approved_by'])) {
                $base['approved_by'] = null;
            }
            if (isset($columns['approved_at'])) {
                $base['approved_at'] = null;
            }
            if (isset($columns['rejected_by'])) {
                $base['rejected_by'] = null;
            }
            if (isset($columns['rejected_at'])) {
                $base['rejected_at'] = null;
            }
            if (isset($columns['rejection_reason'])) {
                $base['rejection_reason'] = null;
            }
            if (isset($columns['created_at'])) {
                $base['created_at'] = $now;
            }
            if (isset($columns['updated_at'])) {
                $base['updated_at'] = $now;
            }

            $records = [];
            if (isset($columns['target_type']) && isset($columns['target_id'])) {
                if ($classroomId) {
                    $row = $base;
                    $row['target_type'] = 'classroom';
                    $row['target_id'] = $classroomId;
                    if (isset($columns['target_user_ids'])) {
                        $row['target_user_ids'] = null;
                    }
                    $records[] = $row;
                } else {
                    if (isset($columns['target_user_ids'])) {
                        $row = $base;
                        $row['target_type'] = 'user';
                        $row['target_id'] = null;
                        $row['target_user_ids'] = json_encode($parentIds);
                        $records[] = $row;
                    } else {
                        foreach ($parentIds as $uid) {
                            $row = $base;
                            $row['target_type'] = 'user';
                            $row['target_id'] = (int) $uid;
                            $records[] = $row;
                        }
                    }
                }
            } elseif (isset($columns['recipient_type']) && isset($columns['recipient_id'])) {
                if ($classroomId) {
                    $row = $base;
                    $row['recipient_type'] = 'classroom';
                    $row['recipient_id'] = $classroomId;
                    $records[] = $row;
                } else {
                    foreach ($parentIds as $uid) {
                        $row = $base;
                        $row['recipient_type'] = 'user';
                        $row['recipient_id'] = (int) $uid;
                        $records[] = $row;
                    }
                }
            } else {
                throw new \RuntimeException('Messages schema is missing recipient/target columns.');
            }

            foreach ($records as $record) {
                DB::table('messages')->insert($record);
            }

            return redirect()->route('teacher.messages.index')->with('success', 'Message envoye (en attente).');
        } catch (\Throwable $e) {
            Log::error('Teacher message send failed', [
                'school_id' => $schoolId,
                'teacher_id' => $teacher->id ?? null,
                'error' => $e->getMessage(),
            ]);

            return back()->withInput()->withErrors(['body' => "Echec de l'envoi du message."]);
        }
    }

    public function show(Message $message)
    {
        $schoolId = $this->schoolId();
        $teacherId = Auth::id();
        $columns = $this->messageColumns();
        $target = $this->targetColumns($columns);

        if (in_array('school_id', $columns, true)) {
            abort_unless((int) $message->school_id === $schoolId, 404);
        }

        $senderId = (int) ($message->sender_id ?? ($message->sender_user_id ?? 0));
        $isMine = $senderId === (int) $teacherId;

        $isRecipient = false;
        if (!empty($target)) {
            $typeColumn = $target['type'];
            $idColumn = $target['id'];
            $typeValue = $message->{$typeColumn} ?? null;
            $idValue = (int) ($message->{$idColumn} ?? 0);

            $isRecipient = ($typeValue === 'user' && $idValue === (int) $teacherId);

            if (
                !$isRecipient
                && $typeColumn === 'target_type'
                && is_array($message->target_user_ids)
            ) {
                $isRecipient = $typeValue === 'user'
                    && in_array((int) $teacherId, array_map('intval', $message->target_user_ids), true);
            }
        }

        abort_unless($isMine || $isRecipient, 403);

        if (!$isMine && in_array('status', $columns, true)) {
            abort_unless($message->status === 'approved', 403);
        }

        return view('teacher.messages.show', compact('message'));
    }
}
