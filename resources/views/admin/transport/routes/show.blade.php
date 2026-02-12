<x-admin-layout title="Détails de la Route">
    <div class="max-w-4xl mx-auto">
        <div class="flex items-center justify-between mb-6">
            <div>
                <h1 class="text-3xl font-semibold text-slate-900">{{ $route->route_name }}</h1>
                <p class="mt-1 text-sm text-slate-600">{{ $route->start_point }} → {{ $route->end_point }}</p>
            </div>
            <div class="flex items-center gap-2">
                <a href="{{ route('admin.transport.routes.edit', $route) }}"
                   class="rounded-lg border border-slate-200 bg-white px-4 py-2 text-sm font-semibold text-slate-700 hover:bg-slate-50">
                    ✏️ Éditer
                </a>
                <a href="{{ route('admin.transport.routes.index') }}"
                   class="rounded-lg border border-slate-200 bg-white px-4 py-2 text-sm font-semibold text-slate-700 hover:bg-slate-50">
                    ← Retour
                </a>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <div class="lg:col-span-2 space-y-6">
                <div class="rounded-2xl border border-slate-200 bg-white p-6">
                    <h2 class="text-lg font-semibold text-slate-900 mb-4">Informations de la Route</h2>
                    <div class="space-y-3">
                        <div class="flex justify-between items-start">
                            <span class="text-slate-600">Point de départ:</span>
                            <span class="font-semibold text-slate-900">{{ $route->start_point }}</span>
                        </div>
                        <div class="flex justify-between items-start">
                            <span class="text-slate-600">Point d'arrivée:</span>
                            <span class="font-semibold text-slate-900">{{ $route->end_point }}</span>
                        </div>
                        <div class="flex justify-between items-start">
                            <span class="text-slate-600">Distance:</span>
                            <span class="font-semibold text-slate-900">{{ $route->distance_km ?? '—' }} km</span>
                        </div>
                        <div class="flex justify-between items-start">
                            <span class="text-slate-600">Temps estimé:</span>
                            <span class="font-semibold text-slate-900">{{ $route->estimated_minutes ?? '—' }} min</span>
                        </div>
                        <div class="flex justify-between items-start border-t border-slate-200 pt-3 mt-3">
                            <span class="text-slate-600">Tarif mensuel:</span>
                            <span class="font-bold text-lg text-slate-900">{{ number_format($route->monthly_fee, 2, ',', ' ') }} DH</span>
                        </div>
                    </div>
                </div>

                <div class="rounded-2xl border border-slate-200 bg-white p-6">
                    <h2 class="text-lg font-semibold text-slate-900 mb-4">Véhicule Assigné</h2>
                    @if($route->vehicle)
                        <div class="flex items-center justify-between">
                            <div>
                                <div class="font-semibold text-slate-900">{{ $route->vehicle->registration_number }}</div>
                                <div class="text-sm text-slate-600">{{ ucfirst($route->vehicle->vehicle_type) }} • Capacité: {{ $route->vehicle->capacity }} places</div>
                            </div>
                            <a href="{{ route('admin.transport.vehicles.show', $route->vehicle) }}"
                               class="rounded-lg border border-slate-200 bg-white px-3 py-2 text-xs font-semibold text-slate-700 hover:bg-slate-50">
                                Voir Véhicule
                            </a>
                        </div>
                    @else
                        <div class="text-slate-600">Aucun véhicule assigné</div>
                    @endif
                </div>
            </div>

            <div class="space-y-6">
                <div class="rounded-2xl border border-slate-200 bg-white p-6">
                    <h2 class="text-lg font-semibold text-slate-900 mb-4">Statut</h2>
                    @if($route->is_active)
                        <div class="inline-flex items-center gap-2 px-3 py-1.5 rounded-full text-sm font-semibold bg-emerald-100 text-emerald-700">
                            <span class="w-2 h-2 bg-emerald-600 rounded-full"></span>
                            Actif
                        </div>
                    @else
                        <div class="inline-flex items-center gap-2 px-3 py-1.5 rounded-full text-sm font-semibold bg-slate-100 text-slate-700">
                            <span class="w-2 h-2 bg-slate-400 rounded-full"></span>
                            Inactif
                        </div>
                    @endif
                </div>

                <div class="rounded-2xl border border-slate-200 bg-white p-6">
                    <h2 class="text-lg font-semibold text-slate-900 mb-4">Étudiants Assignés</h2>
                    @php
                        $activeStudents = $route->activeStudents();
                    @endphp
                    @if($activeStudents->count() > 0)
                        <div class="space-y-2">
                            @foreach($activeStudents as $student)
                                <div class="p-3 rounded-lg border border-slate-200 hover:bg-slate-50 transition">
                                    <div class="font-semibold text-slate-900">{{ $student->full_name }}</div>
                                    <div class="text-xs text-slate-500">{{ $student->classroom?->name ?? '—' }}</div>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <p class="text-slate-600">Aucun étudiant assigné à cette route</p>
                    @endif
                    <div class="mt-4">
                        <a href="{{ route('admin.transport.assignments.create', ['route_id' => $route->id]) }}"
                           class="text-sm font-semibold text-slate-900 hover:text-black">
                            + Assigner un étudiant
                        </a>
                    </div>
                </div>

                <div class="rounded-2xl border border-slate-200 bg-white p-6">
                    <h2 class="text-lg font-semibold text-slate-900 mb-4">Dates</h2>
                    <div class="space-y-3 text-sm">
                        <div>
                            <span class="text-slate-600">Créé:</span>
                            <div class="text-slate-900">{{ optional($route->created_at)->format('d/m/Y H:i') }}</div>
                        </div>
                        <div>
                            <span class="text-slate-600">Modifié:</span>
                            <div class="text-slate-900">{{ optional($route->updated_at)->format('d/m/Y H:i') }}</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-admin-layout>
