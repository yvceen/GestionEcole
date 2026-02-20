<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\ApproveMessageRequest;
use App\Http\Requests\StoreMessageRequest;
use App\Models\Message;
use App\Services\NotificationService;
use Illuminate\Http\Request;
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

    public function index(Request $request)
    {
        $schoolId = $this->schoolId();
        $adminId = auth()->guard('web')->user()->id ?? 0;

        $folder = $request->get('folder', 'inbox'); // inbox | sent
        $qText = trim((string) $request->get('q', ''));

        $counts = [
            'inbox' => Message::query()->forSchool($schoolId)->approved()->addressedToUser($adminId)->count(),
            'pending' => Message::query()->forSchool($schoolId)->pending()->count(),
            'sent' => Message::query()->forSchool($schoolId)->where('sender_id', $adminId)->count(),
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

        $classrooms = collect();
        if (Schema::hasTable('classrooms')) {
            $classrooms = DB::table('classrooms')
                ->when(Schema::hasColumn('classrooms', 'school_id'), fn($q) => $q->where('school_id', $schoolId))
                ->select('id', 'name')
                ->orderBy('name')
                ->get();
        }

        $parents = collect();
        $teachers = collect();

        if (Schema::hasTable('users') && Schema::hasColumn('users', 'role')) {
            $base = DB::table('users')
                ->when(Schema::hasColumn('users', 'school_id'), fn($q) => $q->where('school_id', $schoolId))
                ->select('id', 'name', 'role')
                ->orderBy('name');

            $parents = (clone $base)->where('role', 'parent')->get();
            $teachers = (clone $base)->where('role', 'teacher')->get();
        }

        return view('admin.messages.create', compact('classrooms', 'parents', 'teachers'));
    }

    public function store(StoreMessageRequest $request)
    {
        $schoolId = $this->schoolId();
        $admin = auth()->guard('web')->user();
        $data = $request->validated();

        $classroomId = (int) ($data['classroom_id'] ?? 0);
        $parentIds = array_values(array_unique(array_map('intval', $data['parent_ids'] ?? [])));
        $teacherIds = array_values(array_unique(array_map('intval', $data['teacher_ids'] ?? [])));
        $userIds = array_values(array_unique(array_merge($parentIds, $teacherIds)));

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

        try {
            $columns = collect(Schema::getColumnListing('messages'))->flip()->all();
            $now = now();

            $base = [];
            if (isset($columns['school_id'])) {
                $base['school_id'] = $schoolId;
            }
            if (isset($columns['sender_id'])) {
                $base['sender_id'] = (int) $admin->id;
            } elseif (isset($columns['sender_user_id'])) {
                $base['sender_user_id'] = (int) $admin->id;
            }
            if (isset($columns['sender_role'])) {
                $base['sender_role'] = $admin->role ?? 'admin';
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
                $base['approval_required'] = false;
            }
            if (isset($columns['status'])) {
                $base['status'] = 'approved';
            }
            if (isset($columns['approved_by'])) {
                $base['approved_by'] = (int) $admin->id;
            }
            if (isset($columns['approved_at'])) {
                $base['approved_at'] = $now;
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
                        $row['target_user_ids'] = json_encode($userIds);
                        $records[] = $row;
                    } else {
                        foreach ($userIds as $uid) {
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
                    foreach ($userIds as $uid) {
                        $row = $base;
                        $row['recipient_type'] = 'user';
                        $row['recipient_id'] = (int) $uid;
                        $records[] = $row;
                    }
                }
            } else {
                throw new \RuntimeException('Messages schema is missing recipient/target columns.');
            }

            $firstId = null;
            foreach ($records as $record) {
                $insertedId = DB::table('messages')->insertGetId($record);
                if ($firstId === null) {
                    $firstId = (int) $insertedId;
                }
            }

            if (!$firstId) {
                throw new \RuntimeException('Message insertion returned no id.');
            }

            try {
                $notificationUserIds = [];
                if ($classroomId > 0) {
                    $notificationUserIds = app(NotificationService::class)
                        ->parentIdsByClassroom($classroomId, $schoolId);
                } else {
                    $notificationUserIds = $userIds;
                }

                if (count($notificationUserIds) > 0) {
                    app(NotificationService::class)->notifyUsers(
                        $notificationUserIds,
                        'message',
                        $data['subject'] ?: 'Nouveau message',
                        substr((string) $data['body'], 0, 180),
                        ['message_id' => (int) $firstId]
                    );
                }
            } catch (\Throwable $e) {
                Log::warning('Admin message notifications failed', [
                    'school_id' => $schoolId,
                    'message_id' => $firstId,
                    'error' => $e->getMessage(),
                ]);
            }

            return redirect()
                ->route('admin.messages.show', $firstId)
                ->with('success', 'Message envoye avec succes.');
        } catch (\Throwable $e) {
            Log::error('Admin message send failed', [
                'school_id' => $schoolId,
                'admin_id' => $admin->id ?? null,
                'error' => $e->getMessage(),
            ]);

            return back()
                ->withInput()
                ->withErrors(['body' => "Echec de l'envoi du message."]);
        }
    }

    public function show(Message $message)
    {
        $schoolId = $this->schoolId();
        if (Schema::hasColumn('messages', 'school_id')) {
            abort_unless((int) $message->school_id === $schoolId, 404);
        }

        $message->load(['sender', 'approver', 'rejecter']);

        return view('admin.messages.show', compact('message'));
    }

    public function approve(Message $message)
    {
        $schoolId = $this->schoolId();
        if (Schema::hasColumn('messages', 'school_id')) {
            abort_unless((int) $message->school_id === $schoolId, 404);
        }

        if (($message->status ?? null) !== 'pending') {
            return back()->with('success', 'Ce message est deja traite.');
        }

        $admin = auth()->guard('web')->user();
        $columns = collect(Schema::getColumnListing('messages'))->flip()->all();
        $payload = [];

        if (isset($columns['status'])) {
            $payload['status'] = 'approved';
        }
        if (isset($columns['approved_by'])) {
            $payload['approved_by'] = $admin->id;
        }
        if (isset($columns['approved_at'])) {
            $payload['approved_at'] = now();
        }
        if (isset($columns['rejected_by'])) {
            $payload['rejected_by'] = null;
        }
        if (isset($columns['rejected_at'])) {
            $payload['rejected_at'] = null;
        }
        if (isset($columns['rejection_reason'])) {
            $payload['rejection_reason'] = null;
        }

        if (!empty($payload)) {
            DB::table('messages')->where('id', $message->id)->update($payload);
        }

        try {
            $recipientIds = $this->resolveRecipientUserIdsFromMessage($message, $schoolId);
            if (!empty($recipientIds)) {
                app(NotificationService::class)->notifyUsers(
                    $recipientIds,
                    'message',
                    (string) ($message->subject ?? $message->title ?? 'Message approuve'),
                    substr((string) ($message->body ?? $message->message ?? $message->content ?? ''), 0, 180),
                    ['message_id' => (int) $message->id]
                );
            }
        } catch (\Throwable $e) {
            Log::warning('Admin message approve notifications failed', [
                'message_id' => $message->id,
                'error' => $e->getMessage(),
            ]);
        }

        return redirect()->route('admin.messages.pending')->with('success', 'Message approuve.');
    }

    public function reject(ApproveMessageRequest $request, Message $message)
    {
        $schoolId = $this->schoolId();
        if (Schema::hasColumn('messages', 'school_id')) {
            abort_unless((int) $message->school_id === $schoolId, 404);
        }

        if (($message->status ?? null) !== 'pending') {
            return back()->with('success', 'Ce message est deja traite.');
        }

        $data = $request->validated();
        $admin = auth()->guard('web')->user();
        $columns = collect(Schema::getColumnListing('messages'))->flip()->all();
        $payload = [];

        if (isset($columns['status'])) {
            $payload['status'] = 'rejected';
        }
        if (isset($columns['rejected_by'])) {
            $payload['rejected_by'] = $admin->id;
        }
        if (isset($columns['rejected_at'])) {
            $payload['rejected_at'] = now();
        }
        if (isset($columns['approved_by'])) {
            $payload['approved_by'] = null;
        }
        if (isset($columns['approved_at'])) {
            $payload['approved_at'] = null;
        }
        if (isset($columns['rejection_reason'])) {
            $payload['rejection_reason'] = $data['reason'] ?? 'Refuse';
        }

        if (!empty($payload)) {
            DB::table('messages')->where('id', $message->id)->update($payload);
        }

        return redirect()->route('admin.messages.pending')->with('success', 'Message refuse.');
    }

    private function resolveRecipientUserIdsFromMessage(Message $message, int $schoolId): array
    {
        $columns = Schema::hasTable('messages') ? Schema::getColumnListing('messages') : [];
        $recipients = [];

        $targetTypeColumn = in_array('target_type', $columns, true) ? 'target_type'
            : (in_array('recipient_type', $columns, true) ? 'recipient_type' : null);
        $targetIdColumn = in_array('target_id', $columns, true) ? 'target_id'
            : (in_array('recipient_id', $columns, true) ? 'recipient_id' : null);

        if (!$targetTypeColumn || !$targetIdColumn) {
            return [];
        }

        $targetType = (string) ($message->{$targetTypeColumn} ?? '');
        $targetId = (int) ($message->{$targetIdColumn} ?? 0);

        if ($targetType === 'classroom' && $targetId > 0) {
            $recipients = app(NotificationService::class)->parentIdsByClassroom($targetId, $schoolId);
        }

        if ($targetType === 'user') {
            if ($targetId > 0) {
                $recipients[] = $targetId;
            }

            if (
                in_array('target_user_ids', $columns, true)
                && !empty($message->target_user_ids)
                && is_array($message->target_user_ids)
            ) {
                $recipients = array_merge($recipients, array_map('intval', $message->target_user_ids));
            }
        }

        return array_values(array_unique(array_filter(array_map('intval', $recipients))));
    }
}
