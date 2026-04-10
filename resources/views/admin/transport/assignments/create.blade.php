<x-admin-layout title="Ajouter Affectation">
    <div class="max-w-2xl mx-auto">
        <div class="flex items-center justify-between mb-6">
            <div>
                <h1 class="text-3xl font-semibold text-slate-900">Ajouter Affectation</h1>
                <p class="mt-1 text-sm text-slate-600">Assignez un étudiant à une route et un véhicule de transport.</p>
            </div>
            <a href="{{ route('admin.transport.assignments.index') }}"
               class="rounded-lg border border-slate-200 bg-white px-4 py-2 text-sm font-semibold text-slate-700 hover:bg-slate-50">
                ← Retour
            </a>
        </div>

        <form method="POST" action="{{ route('admin.transport.assignments.store') }}" class="rounded-2xl border border-slate-200 bg-white p-8">
            @csrf

            <div class="space-y-6">
                <div>
                    <label class="block text-sm font-semibold text-slate-900 mb-2">Étudiant *</label>
                    <select name="student_id"
                            class="w-full rounded-lg border border-slate-200 px-4 py-2 text-sm focus:ring-2 focus:ring-slate-900/10 outline-none @error('student_id') border-rose-500 @enderror"
                            required data-control="search">
                        <option value="">-- Sélectionner un étudiant --</option>
                        @foreach(($students ?? collect()) as $student)
                            <option value="{{ $student->id }}" {{ old('student_id') == $student->id ? 'selected' : '' }}>
                                {{ $student->full_name }} ({{ $student->classroom?->name ?? '—' }})
                            </option>
                        @endforeach
                    </select>
                    @error('student_id')
                        <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="block text-sm font-semibold text-slate-900 mb-2">Véhicule *</label>
                    <select id="vehicle_id" name="vehicle_id"
                            class="w-full rounded-lg border border-slate-200 px-4 py-2 text-sm focus:ring-2 focus:ring-slate-900/10 outline-none @error('vehicle_id') border-rose-500 @enderror"
                            required>
                        <option value="">-- Sélectionner un véhicule --</option>
                        @foreach(($vehicles ?? collect()) as $v)
                            <option value="{{ $v->id }}" {{ old('vehicle_id') == $v->id ? 'selected' : '' }}>
                                {{ $v->registration_number }} | {{ $v->plate_number ?? '—' }} | Chauffeur: {{ $v->driver?->name ?? '—' }}
                            </option>
                        @endforeach
                    </select>
                    @error('vehicle_id')
                        <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="block text-sm font-semibold text-slate-900 mb-2">Route *</label>
                    <select id="route_id" name="route_id"
                            class="w-full rounded-lg border border-slate-200 px-4 py-2 text-sm focus:ring-2 focus:ring-slate-900/10 outline-none @error('route_id') border-rose-500 @enderror"
                            required>
                        <option value="">-- Sélectionner une route --</option>
                        @foreach(($routes ?? collect()) as $route)
                            <option value="{{ $route->id }}"
                                    data-vehicle="{{ $route->vehicle_id }}"
                                    {{ old('route_id') == $route->id ? 'selected' : '' }}>
                                {{ $route->route_name }} ({{ $route->start_point }} → {{ $route->end_point }}) - {{ number_format($route->monthly_fee, 2, ',', ' ') }} DH
                            </option>
                        @endforeach
                    </select>
                    @error('route_id')
                        <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="block text-sm font-semibold text-slate-900 mb-2">Période *</label>
                    <select name="period"
                            class="w-full rounded-lg border border-slate-200 px-4 py-2 text-sm focus:ring-2 focus:ring-slate-900/10 outline-none @error('period') border-rose-500 @enderror"
                            required>
                        <option value="both" {{ old('period', 'both') == 'both' ? 'selected' : '' }}>Matin & Soir</option>
                        <option value="morning" {{ old('period') == 'morning' ? 'selected' : '' }}>Matin</option>
                        <option value="evening" {{ old('period') == 'evening' ? 'selected' : '' }}>Soir</option>
                    </select>
                    @error('period')
                        <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="block text-sm font-semibold text-slate-900 mb-2">Point de Ramassage</label>
                    <input type="text" name="pickup_point" value="{{ old('pickup_point') }}"
                           class="w-full rounded-lg border border-slate-200 px-4 py-2 text-sm focus:ring-2 focus:ring-slate-900/10 outline-none @error('pickup_point') border-rose-500 @enderror"
                           placeholder="ex: Près du stade municipal">
                    @error('pickup_point')
                        <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="block text-sm font-semibold text-slate-900 mb-2">Date de Début *</label>
                    <input type="date" name="assigned_date" value="{{ old('assigned_date', date('Y-m-d')) }}"
                           class="w-full rounded-lg border border-slate-200 px-4 py-2 text-sm focus:ring-2 focus:ring-slate-900/10 outline-none @error('assigned_date') border-rose-500 @enderror" required>
                    @error('assigned_date')
                        <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
                    @enderror
                </div>

                <div class="rounded-lg bg-blue-50 border border-blue-200 p-4">
                    <p class="text-sm text-blue-800">
                        <strong>Note:</strong> L'affectation sera active à partir de la date de début. Vous pourrez la terminer ultérieurement.
                    </p>
                </div>
            </div>

            <div class="mt-8 flex items-center gap-4">
                <button type="submit" class="rounded-lg bg-slate-900 px-6 py-2.5 text-sm font-semibold text-white hover:bg-black">
                    Créer l'Affectation
                </button>
                <a href="{{ route('admin.transport.assignments.index') }}"
                   class="rounded-lg border border-slate-200 bg-white px-6 py-2.5 text-sm font-semibold text-slate-700 hover:bg-slate-50">
                    Annuler
                </a>
            </div>
        </form>
    </div>

    <script>
        const vehicleSelect = document.getElementById('vehicle_id');
        const routeSelect   = document.getElementById('route_id');

        function filterRoutes() {
            const vid = vehicleSelect.value;

            [...routeSelect.options].forEach(opt => {
                if (!opt.value) return;
                const rvid = opt.getAttribute('data-vehicle');
                opt.hidden = (vid && rvid && rvid !== vid);
            });

            if (routeSelect.selectedOptions.length && routeSelect.selectedOptions[0].hidden) {
                routeSelect.value = '';
            }
        }

        vehicleSelect?.addEventListener('change', filterRoutes);
        filterRoutes();
    </script>
</x-admin-layout>
