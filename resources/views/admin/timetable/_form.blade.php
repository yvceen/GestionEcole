@php
    $timetable = $timetable ?? null;
@endphp

<div class="grid gap-4 md:grid-cols-2">
    <div>
        <label class="mb-1 block text-sm font-semibold text-slate-700" for="classroom_id">Classe</label>
        <select id="classroom_id" name="classroom_id" class="app-input" required>
            <option value="">Selectionner une classe</option>
            @foreach($classrooms as $classroom)
                <option
                    value="{{ $classroom->id }}"
                    @selected((int) old('classroom_id', $timetable->classroom_id ?? $selectedClassroomId ?? 0) === (int) $classroom->id)
                >
                    {{ $classroom->name }} @if($classroom->level) ({{ $classroom->level->name }}) @endif
                </option>
            @endforeach
        </select>
    </div>

    <div>
        <label class="mb-1 block text-sm font-semibold text-slate-700" for="day">Jour</label>
        <select id="day" name="day" class="app-input" required>
            <option value="">Selectionner un jour</option>
            @foreach($days as $dayNumber => $dayLabel)
                <option value="{{ $dayNumber }}" @selected((int) old('day', $timetable->day ?? 0) === (int) $dayNumber)>
                    {{ $dayLabel }}
                </option>
            @endforeach
        </select>
    </div>

    <div>
        <label class="mb-1 block text-sm font-semibold text-slate-700" for="start_time">Heure de debut</label>
        <input id="start_time" type="time" name="start_time" class="app-input" min="{{ substr((string) $settings->day_start_time, 0, 5) }}" max="{{ substr((string) $settings->day_end_time, 0, 5) }}" step="60" value="{{ old('start_time', isset($timetable->start_time) ? substr((string) $timetable->start_time, 0, 5) : '') }}" required>
    </div>

    <div>
        <label class="mb-1 block text-sm font-semibold text-slate-700" for="end_time">Heure de fin</label>
        <input id="end_time" type="time" name="end_time" class="app-input" min="{{ substr((string) $settings->day_start_time, 0, 5) }}" max="{{ substr((string) $settings->day_end_time, 0, 5) }}" step="60" value="{{ old('end_time', isset($timetable->end_time) ? substr((string) $timetable->end_time, 0, 5) : '') }}" required>
    </div>

    <div>
        <label class="mb-1 block text-sm font-semibold text-slate-700" for="subject">Matiere</label>
        <input id="subject" type="text" name="subject" class="app-input" value="{{ old('subject', $timetable->subject ?? '') }}" placeholder="Ex: Mathematiques" required>
    </div>

    <div>
        <label class="mb-1 block text-sm font-semibold text-slate-700" for="teacher_id">Enseignant (optionnel)</label>
        <select id="teacher_id" name="teacher_id" class="app-input">
            <option value="">Aucun</option>
            @foreach($teachers as $teacher)
                <option value="{{ $teacher->id }}" @selected((int) old('teacher_id', $timetable->teacher_id ?? 0) === (int) $teacher->id)>
                    {{ $teacher->name }}
                </option>
            @endforeach
        </select>
    </div>

    <div class="md:col-span-2">
        <label class="mb-1 block text-sm font-semibold text-slate-700" for="room">Salle (optionnel)</label>
        <input id="room" type="text" name="room" class="app-input" value="{{ old('room', $timetable->room ?? '') }}" placeholder="Ex: Salle B12">
    </div>
</div>
