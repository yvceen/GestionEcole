<?php

namespace App\Http\Controllers\Parent;

use App\Http\Controllers\Controller;
use App\Models\Appointment;
use Illuminate\Http\Request;

class AppointmentController extends Controller
{
    public function create()
    {
        return view('parent.appointments.create');
    }

    public function store(Request $request)
    {
        $user = auth()->user();

        $data = $request->validate([
            'title' => ['required','string','max:255'],
            'message' => ['nullable','string'],
            'scheduled_at' => ['required','date'],
            'parent_phone' => ['nullable','string','max:40'],
        ]);

        Appointment::create([
            'parent_user_id' => $user->id,
            'school_id' => $user->school_id ?? null,
            'parent_id' => $user->id,
            'parent_name' => $user->name ?? 'Parent',
            'parent_email' => $user->email ?? null,
            'parent_phone' => $data['parent_phone'] ?? ($user->phone ?? null),
            'title' => $data['title'],
            'message' => $data['message'] ?? null,
            'scheduled_at' => $data['scheduled_at'],
            'status' => 'pending',
        ]);

        return redirect()->route('parent.dashboard')->with('success', 'Votre demande de rendez-vous a été envoyée.');
    }
}
