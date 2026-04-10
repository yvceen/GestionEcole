<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\News;
use App\Services\NotificationService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

class NewsController extends Controller
{
    public function index()
    {
        $items = News::query()
            ->when($this->hasSchoolColumn(), fn ($query) => $query->where('school_id', $this->currentSchoolIdOrFail()))
            ->orderByDesc('date')
            ->paginate(10);
        return view('admin.news.index', compact('items'));
    }

    public function create()
    {
        $schoolId = $this->hasSchoolColumn() ? $this->currentSchoolIdOrFail() : 0;
        $classrooms = collect();

        if ($schoolId > 0 && Schema::hasTable('classrooms')) {
            $classrooms = DB::table('classrooms')
                ->when(Schema::hasColumn('classrooms', 'school_id'), fn ($q) => $q->where('school_id', $schoolId))
                ->select('id', 'name')
                ->orderBy('name')
                ->get();
        }

        return view('admin.news.create', compact('classrooms'));
    }

    public function store(Request $request)
    {
        $schoolId = $this->hasSchoolColumn() ? $this->currentSchoolIdOrFail() : 0;
        $data = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'status' => ['required', 'string', 'max:50'],
            'date' => ['required', 'date'],
            'scope' => ['nullable', 'in:classroom,school'],
            'classroom_id' => ['nullable', 'integer'],
        ]);

        $scope = $data['scope'] ?? 'classroom';
        $payload = [
            'title' => $data['title'],
            'status' => $data['status'],
            'date' => $data['date'],
        ];

        if (Schema::hasTable('news') && Schema::hasColumn('news', 'scope')) {
            $payload['scope'] = $scope;
        }
        if (Schema::hasTable('news') && Schema::hasColumn('news', 'school_id')) {
            $payload['school_id'] = $schoolId ?: null;
        }
        if (Schema::hasTable('news') && Schema::hasColumn('news', 'classroom_id')) {
            $payload['classroom_id'] = $scope === 'classroom' ? (int) ($data['classroom_id'] ?? 0) ?: null : null;
        }

        $news = News::create($payload);

        try {
            $service = app(NotificationService::class);
            $recipientIds = [];
            if ($scope === 'school' && $schoolId > 0) {
                $recipientIds = array_merge(
                    $service->parentIdsBySchool($schoolId),
                    $service->studentUserIdsBySchool($schoolId)
                );
            }
            if ($scope === 'classroom') {
                $classroomId = (int) ($data['classroom_id'] ?? 0);
                if ($classroomId > 0) {
                    $recipientIds = array_merge(
                        $service->parentIdsByClassroom($classroomId, $schoolId ?: null),
                        $service->studentUserIdsByClassroom($classroomId, $schoolId ?: null)
                    );
                }
            }

            if (count($recipientIds) > 0) {
                $service->notifyUsers(
                    array_values(array_unique(array_map('intval', $recipientIds))),
                    'news',
                    'Nouvelle actualite',
                    $data['title'],
                    ['news_id' => $news->id, 'scope' => $scope]
                );
            }
        } catch (\Throwable $e) {
            Log::warning('News notifications failed', [
                'news_id' => $news->id ?? null,
                'error' => $e->getMessage(),
            ]);
        }

        return redirect()->route('admin.news.index')->with('success', 'Actualite creee.');
    }

    public function edit(News $news)
    {
        $this->ensureTenantOwnership($news);
        return view('admin.news.edit', compact('news'));
    }

    public function update(Request $request, News $news)
    {
        $this->ensureTenantOwnership($news);
        $data = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'status' => ['required', 'string', 'max:50'],
            'date' => ['required', 'date'],
        ]);

        $news->update($data);

        return redirect()->route('admin.news.index')->with('success', 'Actualite mise a jour.');
    }

    public function destroy(News $news)
    {
        $this->ensureTenantOwnership($news);
        $news->delete();
        return redirect()->route('admin.news.index')->with('success', 'Actualite supprimee.');
    }

    private function hasSchoolColumn(): bool
    {
        return Schema::hasTable('news') && Schema::hasColumn('news', 'school_id');
    }

    private function currentSchoolIdOrFail(): int
    {
        $schoolId = app()->bound('current_school_id') ? (int) app('current_school_id') : 0;
        if ($schoolId <= 0) {
            abort(403, 'School context missing.');
        }

        return $schoolId;
    }

    private function ensureTenantOwnership(News $news): void
    {
        if (!$this->hasSchoolColumn()) {
            return;
        }

        abort_unless((int) ($news->school_id ?? 0) === $this->currentSchoolIdOrFail(), 404);
    }
}
