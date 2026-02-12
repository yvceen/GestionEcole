<x-admin-layout title="Gestion des Routes">
    <div class="max-w-7xl mx-auto">
        @if(session('success'))
            <div class="mb-5 rounded-2xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-900">
                {{ session('success') }}
            </div>
        @endif

        <div class="flex items-center justify-between mb-6">
            <div>
                <h1 class="text-3xl font-semibold text-slate-900">🛣️ Routes de Transport</h1>
                <p class="mt-1 text-sm text-slate-600">Gérez les circuits de transport et les tarifs.</p>
            </div>
            <a href="{{ route('admin.transport.routes.create') }}"
               class="rounded-2xl bg-slate-900 px-6 py-3 text-sm font-semibold text-white hover:bg-black transition">
                + Ajouter Route
            </a>
        </div>

        <div class="rounded-2xl border border-slate-200 bg-white overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead class="bg-slate-50 border-b border-slate-200">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-slate-600 uppercase tracking-wider">Route</th>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-slate-600 uppercase tracking-wider">Véhicule</th>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-slate-600 uppercase tracking-wider">Distance</th>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-slate-600 uppercase tracking-wider">Tarif/Mois</th>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-slate-600 uppercase tracking-wider">Étudiants</th>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-slate-600 uppercase tracking-wider">Statut</th>
                            <th class="px-6 py-3 text-right text-xs font-semibold text-slate-600 uppercase tracking-wider">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse(($routes ?? collect()) as $route)
                            <tr class="border-b border-slate-200 hover:bg-slate-50 transition">
                                <td class="px-6 py-4">
                                    <div class="font-semibold text-slate-900">{{ $route->route_name }}</div>
                                    <div class="text-xs text-slate-500">{{ $route->start_point }} → {{ $route->end_point }}</div>
                                </td>
                                <td class="px-6 py-4">
                                    {{ $route->vehicle?->registration_number ?? '—' }}
                                </td>
                                <td class="px-6 py-4">
                                    {{ $route->distance_km ?? '—' }} km
                                </td>
                                <td class="px-6 py-4">
                                    <span class="font-semibold text-slate-900">{{ number_format($route->monthly_fee, 2, ',', ' ') }}</span> <span class="text-slate-600">DH</span>
                                </td>
                                <td class="px-6 py-4">
                                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold bg-blue-100 text-blue-700">
                                        {{ $route->activeStudents()->count() }}
                                    </span>
                                </td>
                                <td class="px-6 py-4">
                                    @if($route->is_active)
                                        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold bg-emerald-100 text-emerald-700">
                                            ✓ Actif
                                        </span>
                                    @else
                                        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold bg-slate-100 text-slate-700">
                                            Inactif
                                        </span>
                                    @endif
                                </td>
                                <td class="px-6 py-4">
                                    <div class="flex items-center justify-end gap-2">
                                        <a href="{{ route('admin.transport.routes.show', $route) }}"
                                           class="rounded-lg border border-slate-200 bg-white px-3 py-2 text-xs font-semibold text-slate-700 hover:bg-slate-50">
                                            Voir
                                        </a>
                                        <a href="{{ route('admin.transport.routes.edit', $route) }}"
                                           class="rounded-lg border border-slate-200 bg-white px-3 py-2 text-xs font-semibold text-slate-700 hover:bg-slate-50">
                                            Éditer
                                        </a>
                                        <form method="POST" action="{{ route('admin.transport.routes.destroy', $route) }}"
                                              onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer cette route ?');"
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
                                <td colspan="7" class="py-12 px-6 text-center text-slate-600">
                                    Aucune route enregistrée.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if($routes->hasPages())
                <div class="p-4 border-t border-slate-200">
                    {{ $routes->links() }}
                </div>
            @endif
        </div>
    </div>
</x-admin-layout>
