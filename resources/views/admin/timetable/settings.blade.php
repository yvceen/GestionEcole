<x-admin-layout title="Parametres emploi du temps">
    <section class="app-card mb-6 p-5">
        <h1 class="app-title">Parametres de l emploi du temps</h1>
        <p class="app-subtitle">Definissez l amplitude de la journee et la duree des seances.</p>
    </section>

    @if(session('success'))
        <section class="app-card mb-6 border-teal-200 bg-teal-50 p-4 text-sm text-teal-800">
            {{ session('success') }}
        </section>
    @endif

    @if($errors->any())
        <section class="app-card mb-6 border-red-200 bg-red-50 p-4 text-sm text-red-700">
            <ul class="space-y-1">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </section>
    @endif

    <section class="app-card p-5">
        <form method="POST" action="{{ route('admin.timetable.settings.update') }}" class="space-y-5">
            @csrf
            @method('PUT')

            <div class="grid gap-4 md:grid-cols-2">
                <div>
                    <label for="day_start_time" class="mb-1 block text-sm font-semibold text-slate-700">Heure de debut</label>
                    <input id="day_start_time" type="time" name="day_start_time" class="app-input" value="{{ old('day_start_time', substr((string) $settings->day_start_time, 0, 5)) }}" required>
                </div>

                <div>
                    <label for="day_end_time" class="mb-1 block text-sm font-semibold text-slate-700">Heure de fin</label>
                    <input id="day_end_time" type="time" name="day_end_time" class="app-input" value="{{ old('day_end_time', substr((string) $settings->day_end_time, 0, 5)) }}" required>
                </div>

                <div>
                    <label for="slot_minutes" class="mb-1 block text-sm font-semibold text-slate-700">Duree d une seance (minutes)</label>
                    <input id="slot_minutes" type="number" min="30" max="180" step="5" name="slot_minutes" class="app-input" value="{{ old('slot_minutes', (int) $settings->slot_minutes) }}" required>
                </div>

                <div class="flex items-end">
                    <p class="text-xs text-slate-500">Valeurs conseillees: 45, 50 ou 60 minutes.</p>
                </div>

                <div>
                    <label for="lunch_start" class="mb-1 block text-sm font-semibold text-slate-700">Pause dejeuner - debut (optionnel)</label>
                    <input id="lunch_start" type="time" name="lunch_start" class="app-input" value="{{ old('lunch_start', $settings->lunch_start ? substr((string) $settings->lunch_start, 0, 5) : '') }}">
                </div>

                <div>
                    <label for="lunch_end" class="mb-1 block text-sm font-semibold text-slate-700">Pause dejeuner - fin (optionnel)</label>
                    <input id="lunch_end" type="time" name="lunch_end" class="app-input" value="{{ old('lunch_end', $settings->lunch_end ? substr((string) $settings->lunch_end, 0, 5) : '') }}">
                </div>
            </div>

            <div class="flex items-center gap-2">
                <button type="submit" class="app-button-primary">Enregistrer</button>
                <a href="{{ route('admin.timetable.index') }}" class="app-button-secondary">Retour planning</a>
            </div>
        </form>
    </section>
</x-admin-layout>

