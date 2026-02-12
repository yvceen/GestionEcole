<x-admin-layout title="Éditer Affectation">
    <div class="max-w-2xl mx-auto">
        <div class="flex items-center justify-between mb-6">
            <div>
                <h1 class="text-3xl font-semibold text-slate-900">Éditer Affectation</h1>
                <p class="mt-1 text-sm text-slate-600">{{ $transportAssignment->student?->full_name }}</p>
            </div>
            <a href="{{ route('admin.transport.assignments.index') }}"
               class="rounded-lg border border-slate-200 bg-white px-4 py-2 text-sm font-semibold text-slate-700 hover:bg-slate-50">
                ← Retour
            </a>
        </div>

        <form method="POST" action="{{ route('admin.transport.assignments.update', $transportAssignment) }}" class="rounded-2xl border border-slate-200 bg-white p-8">
            @csrf
            @method('PUT')

            <div class="space-y-6">
                <div>
                    <label class="block text-sm font-semibold text-slate-900 mb-2">Étudiant</label>
                    <div class="px-4 py-2 rounded-lg bg-slate-50 border border-slate-200">
                        <p class="font-semibold text-slate-900">{{ $transportAssignment->student?->full_name }}</p>
                        <p class="text-xs text-slate-600">{{ $transportAssignment->student?->classroom?->name }}</p>
                    </div>
                    <input type="hidden" name="student_id" value="{{ $transportAssignment->student_id }}">
                </div>

                <div>
                    <label class="block text-sm font-semibold text-slate-900 mb-2">Route *</label>
                    <select name="route_id"
                            class="w-full rounded-lg border border-slate-200 px-4 py-2 text-sm focus:ring-2 focus:ring-slate-900/10 outline-none @error('route_id') border-rose-500 @enderror"
                            required>
                        <option value="">-- Sélectionner une route --</option>
                        @foreach(($routes ?? collect()) as $route)
                            <option value="{{ $route->id }}" {{ old('route_id', $transportAssignment->route_id) == $route->id ? 'selected' : '' }}>
                                {{ $route->route_name }} ({{ $route->start_point }} → {{ $route->end_point }})
                            </option>
                        @endforeach
                    </select>
                    @error('route_id')
                        <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="block text-sm font-semibold text-slate-900 mb-2">Point de Ramassage</label>
                    <input type="text" name="pickup_point" value="{{ old('pickup_point', $transportAssignment->pickup_point) }}"
                           class="w-full rounded-lg border border-slate-200 px-4 py-2 text-sm focus:ring-2 focus:ring-slate-900/10 outline-none @error('pickup_point') border-rose-500 @enderror">
                    @error('pickup_point')
                        <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
                    @enderror
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-semibold text-slate-900 mb-2">Date de Début *</label>
                        <input type="date" name="assigned_date" value="{{ old('assigned_date', optional($transportAssignment->assigned_date)->format('Y-m-d')) }}"
                               class="w-full rounded-lg border border-slate-200 px-4 py-2 text-sm focus:ring-2 focus:ring-slate-900/10 outline-none @error('assigned_date') border-rose-500 @enderror" required>
                        @error('assigned_date')
                            <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-semibold text-slate-900 mb-2">Date de Fin (optionnel)</label>
                        <input type="date" name="ended_date" value="{{ old('ended_date', optional($transportAssignment->ended_date)->format('Y-m-d')) }}"
                               class="w-full rounded-lg border border-slate-200 px-4 py-2 text-sm focus:ring-2 focus:ring-slate-900/10 outline-none @error('ended_date') border-rose-500 @enderror">
                        @error('ended_date')
                            <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div class="flex items-center gap-2 bg-slate-50 px-4 py-3 rounded-lg">
                    <input type="hidden" name="is_active" value="0">
                    <input type="checkbox" name="is_active" value="1" {{ old('is_active', $transportAssignment->is_active && !$transportAssignment->ended_date) ? 'checked' : '' }}
                           class="w-4 h-4 rounded border-slate-300 text-slate-900 focus:ring-2 focus:ring-slate-900/10">
                    <label class="text-sm font-medium text-slate-900">Affectation active</label>
                </div>

                <div class="rounded-lg bg-blue-50 border border-blue-200 p-4">
                    <p class="text-sm text-blue-800">
                        <strong>Note:</strong> Vous pouvez définir une date de fin pour terminer cette affectation.
                    </p>
                </div>
            </div>

            <div class="mt-8 flex items-center gap-4">
                <button type="submit" class="rounded-lg bg-slate-900 px-6 py-2.5 text-sm font-semibold text-white hover:bg-black">
                    Mettre à jour
                </button>
                <a href="{{ route('admin.transport.assignments.index') }}"
                   class="rounded-lg border border-slate-200 bg-white px-6 py-2.5 text-sm font-semibold text-slate-700 hover:bg-slate-50">
                    Annuler
                </a>
            </div>
        </form>
    </div>
</x-admin-layout>
