<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Subject;
use Illuminate\Http\Request;

class SubjectController extends Controller
{
    public function index(Request $request)
    {
        $q = trim((string)$request->get('q'));

        $subjects = Subject::query()
            ->when($q !== '', function ($qq) use ($q) {
                $qq->where(function ($w) use ($q) {
                    $w->where('name', 'like', "%{$q}%")
                      ->orWhere('code', 'like', "%{$q}%");
                });
            })
            ->orderBy('name')
            ->paginate(20)
            ->withQueryString();

        return view('admin.subjects.index', compact('subjects','q'));
    }

    public function create()
    {
        return view('admin.subjects.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => ['required','string','max:255'],
            'is_active' => ['nullable','boolean'],
        ]);

        Subject::create([
            'name' => $data['name'],
            'is_active' => (bool)($data['is_active'] ?? true),
            // school_id كيديرها BelongsToSchool scope إذا عندك trait (ولا ديرها مباشرة)
            'school_id' => app()->bound('current_school_id') ? app('current_school_id') : auth()->user()->school_id,
        ]);

        return redirect()->route('admin.subjects.index')->with('success', 'Matière créée avec succès.');
    }

    public function edit(Subject $subject)
    {
        return view('admin.subjects.edit', compact('subject'));
    }

    public function update(Request $request, Subject $subject)
    {
        $data = $request->validate([
            'name' => ['required','string','max:255'],
            'is_active' => ['nullable','boolean'],
        ]);

        $subject->update([
            'name' => $data['name'],
            'is_active' => (bool)($data['is_active'] ?? false),
        ]);

        return redirect()->route('admin.subjects.index')->with('success', 'Matière modifiée.');
    }

    public function destroy(Subject $subject)
    {
        $subject->delete();
        return redirect()->route('admin.subjects.index')->with('success', 'Matière supprimée.');
    }
}
