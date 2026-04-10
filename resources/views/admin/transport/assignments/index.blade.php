<x-admin-layout title="Affectations de Transport">
    <div class="max-w-7xl mx-auto">
        @if(session('success'))
            <div class="mb-5 rounded-2xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-900">
                {{ session('success') }}
            </div>
        @endif

        <div class="flex items-center justify-between mb-6">
            <div>
                <h1 class="text-3xl font-semibold text-slate-900">🚍 Affectations de Transport</h1>
                <p class="mt-1 text-sm text-slate-600">Gérez les affectations des étudiants aux routes.</p>
            </div>
            <a href="{{ route('admin.transport.assignments.create') }}"
               class="rounded-2xl bg-slate-900 px-6 py-3 text-sm font-semibold text-white hover:bg-black transition">
                + Ajouter Affectation
            </a>
        </div>

        <div class="rounded-2xl border border-slate-200 bg-white overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead class="bg-slate-50 border-b border-slate-200">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-slate-600 uppercase tracking-wider">Étudiant</th>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-slate-600 uppercase tracking-wider">Route</th>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-slate-600 uppercase tracking-wider">Point de Ramassage</th>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-slate-600 uppercase tracking-wider">Date Début</th>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-slate-600 uppercase tracking-wider">Status</th>
                            <th class="px-6 py-3 text-right text-xs font-semibold text-slate-600 uppercase tracking-wider">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse(($assignments ?? collect()) as $assignment)
                            <tr class="border-b border-slate-200 hover:bg-slate-50 transition">
                                <td class="px-6 py-4">
                                    <div class="font-semibold text-slate-900">{{ $assignment->student?->full_name ?? '—' }}</div>
                                    <div class="text-xs text-slate-500">{{ $assignment->student?->classroom?->name ?? '—' }}</div>
                                </td>
                                <td class="px-6 py-4">
                                    <div class="font-semibold text-slate-900">{{ $assignment->route?->route_name ?? '—' }}</div>
                                </td>
                                <td class="px-6 py-4">
                                    {{ $assignment->pickup_point ?? '—' }}
                                </td>
                                <td class="px-6 py-4">
                                    {{ optional($assignment->assigned_date)->format('d/m/Y') }}
                                </td>
                                <td class="px-6 py-4">
                                    @if($assignment->is_active && !$assignment->ended_date)
                                        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold bg-emerald-100 text-emerald-700">
                                            ✓ Actif
                                        </span>
                                    @else
                                        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold bg-slate-100 text-slate-700">
                                            Terminé
                                        </span>
                                    @endif
                                </td>
                                <td class="px-6 py-4">
                                    <div class="flex items-center justify-end gap-2">
                                        <a href="{{ route('admin.transport.assignments.show', $assignment) }}"
                                           class="rounded-lg border border-slate-200 bg-white px-3 py-2 text-xs font-semibold text-slate-700 hover:bg-slate-50">
                                            Voir
                                        </a>
                                        <a href="{{ route('admin.transport.assignments.edit', $assignment) }}"
                                           class="rounded-lg border border-slate-200 bg-white px-3 py-2 text-xs font-semibold text-slate-700 hover:bg-slate-50">
                                            Éditer
                                        </a>
                                        <form method="POST" action="{{ route('admin.transport.assignments.destroy', $assignment) }}"
                                              onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer cette affectation ?');"
                                              class="inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                    class="rounded-lg border border-rose-200 bg-rose-50 px-3 py-2 text-xs font-semibold text-rose-700 hover:bg-rose-100">
                                                Supprimer
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="py-12 px-6 text-center text-slate-600">
                                    Aucune affectation enregistrée.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if($assignments->hasPages())
                <div class="p-4 border-t border-slate-200">
                    {{ $assignments->links() }}
                </div>
            @endif
        </div>
    </div>
</x-admin-layout>
