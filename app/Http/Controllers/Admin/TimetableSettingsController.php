<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\TimetableSetting;
use Illuminate\Http\Request;

class TimetableSettingsController extends Controller
{
    public function edit()
    {
        $schoolId = app()->bound('current_school_id') ? (int) app('current_school_id') : 0;
        if (!$schoolId) {
            abort(403, 'Contexte ecole manquant.');
        }

        $settings = TimetableSetting::forSchool($schoolId);

        return view('admin.timetable.settings', compact('settings'));
    }

    public function update(Request $request)
    {
        $schoolId = app()->bound('current_school_id') ? (int) app('current_school_id') : 0;
        if (!$schoolId) {
            abort(403, 'Contexte ecole manquant.');
        }

        $data = $request->validate([
            'day_start_time' => ['required', 'date_format:H:i'],
            'day_end_time' => ['required', 'date_format:H:i', 'after:day_start_time'],
            'slot_minutes' => ['required', 'integer', 'min:30', 'max:180'],
            'lunch_start' => ['nullable', 'date_format:H:i'],
            'lunch_end' => ['nullable', 'date_format:H:i'],
        ], [
            'day_start_time.required' => 'L heure de debut est obligatoire.',
            'day_end_time.required' => 'L heure de fin est obligatoire.',
            'day_end_time.after' => 'L heure de fin doit etre apres l heure de debut.',
            'slot_minutes.min' => 'La duree d une seance doit etre au minimum de 30 minutes.',
            'slot_minutes.max' => 'La duree d une seance doit etre au maximum de 180 minutes.',
            'lunch_start.date_format' => 'Le format de debut de pause est invalide.',
            'lunch_end.date_format' => 'Le format de fin de pause est invalide.',
        ]);

        $hasLunch = !empty($data['lunch_start']) || !empty($data['lunch_end']);
        if ($hasLunch && (empty($data['lunch_start']) || empty($data['lunch_end']))) {
            return back()->withErrors(['lunch_start' => 'Renseignez debut et fin de pause dejeuner.'])->withInput();
        }

        if ($hasLunch) {
            if ($data['lunch_start'] >= $data['lunch_end']) {
                return back()->withErrors(['lunch_start' => 'La pause dejeuner est invalide.'])->withInput();
            }
            if ($data['lunch_start'] <= $data['day_start_time'] || $data['lunch_end'] >= $data['day_end_time']) {
                return back()->withErrors(['lunch_start' => 'La pause dejeuner doit etre comprise dans la journee.'])->withInput();
            }
        }

        TimetableSetting::updateOrCreate(
            ['school_id' => $schoolId],
            [
                'day_start_time' => $data['day_start_time'],
                'day_end_time' => $data['day_end_time'],
                'slot_minutes' => (int) $data['slot_minutes'],
                'lunch_start' => $data['lunch_start'] ?: null,
                'lunch_end' => $data['lunch_end'] ?: null,
            ]
        );

        return redirect()->route('admin.timetable.settings.edit')->with('success', 'Parametres de l emploi du temps mis a jour.');
    }
}

