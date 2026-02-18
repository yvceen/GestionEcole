<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Appointment;
use Illuminate\Http\Request;

class AppointmentController extends Controller
{
    public function index(Request $request)
    {
        $q = trim((string) $request->get('q', ''));

        $items = Appointment::query()
            ->when($q, function ($query) use ($q) {
                $query->where('parent_name', 'like', "%{$q}%")
                      ->orWhere('parent_phone', 'like', "%{$q}%")
                      ->orWhere('title', 'like', "%{$q}%");
            })
            ->orderByDesc('scheduled_at')
            ->paginate(10)
            ->withQueryString();

        return view('admin.appointments.index', compact('items', 'q'));
    }

    public function create()
    {
        return view('admin.appointments.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'title'        => ['required', 'string', 'max:255'],
            'message'      => ['nullable', 'string'],
            'date'         => ['required', 'date'],
            'status'       => ['nullable', 'in:draft,pending,confirmed,archived,cancelled'],
            'parent_name'  => ['nullable', 'string', 'max:255'],
            'parent_phone' => ['nullable', 'string', 'max:40'],
            'parent_email' => ['nullable', 'email', 'max:255'],
        ]);

        $user = auth()->user();
        $schoolId = app()->bound('current_school_id')
            ? (int) app('current_school_id')
            : (int) ($user->school_id ?? 0);

        $status = match ($data['status'] ?? 'pending') {
            'draft' => 'pending',
            'archived' => 'cancelled',
            default => $data['status'] ?? 'pending',
        };

        Appointment::create([
            'school_id'    => $schoolId ?: null,
            'parent_id'    => null,
            'parent_name'  => $data['parent_name'] ?? 'Administration',
            'parent_phone' => $data['parent_phone'] ?? null,
            'parent_email' => $data['parent_email'] ?? null,
            'title'        => $data['title'],
            'message'      => $data['message'] ?? null,
            'scheduled_at' => $data['date'],
            'status'       => $status,
            'admin_notes'  => null,
        ]);

        return redirect()
            ->route('admin.appointments.index')
            ->with('success', 'Rendez-vous cree avec succes.');
    }

    public function edit(Appointment $appointment)
    {
        return view('admin.appointments.edit', compact('appointment'));
    }

    public function update(Request $request, Appointment $appointment)
    {
        $data = $request->validate([
            'status' => ['required', 'in:pending,confirmed,cancelled'],
            'admin_notes' => ['nullable', 'string'],
        ]);

        $appointment->update($data);

        return redirect()->route('admin.appointments.index')->with('success', 'Rendez-vous mis a jour.');
    }

    public function destroy(Appointment $appointment)
    {
        $appointment->delete();
        return redirect()->route('admin.appointments.index')->with('success', 'Rendez-vous supprime.');
    }
}
