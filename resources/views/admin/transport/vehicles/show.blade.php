<x-admin-layout title="Détails du Véhicule">
    <div class="max-w-4xl mx-auto">
        <div class="flex items-center justify-between mb-6">
            <div>
                <h1 class="text-3xl font-semibold text-slate-900">{{ $vehicle->vehicle_type }}</h1>
                <p class="mt-1 text-sm text-slate-600">{{ $vehicle->registration_number }}</p>
            </div>
            <div class="flex items-center gap-2">
                <a href="{{ route('admin.transport.vehicles.edit', $vehicle) }}"
                   class="rounded-lg border border-slate-200 bg-white px-4 py-2 text-sm font-semibold text-slate-700 hover:bg-slate-50">
                    ✏️ Éditer
                </a>
                <a href="{{ route('admin.transport.vehicles.index') }}"
                   class="rounded-lg border border-slate-200 bg-white px-4 py-2 text-sm font-semibold text-slate-700 hover:bg-slate-50">
                    ← Retour
                </a>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <div class="lg:col-span-2 space-y-6">
                <div class="rounded-2xl border border-slate-200 bg-white p-6">
                    <h2 class="text-lg font-semibold text-slate-900 mb-4">Informations Générales</h2>
                    <div class="space-y-3">
                        <div class="flex justify-between items-start">
                            <span class="text-slate-600">Type:</span>
                            <span class="font-semibold text-slate-900">{{ ucfirst($vehicle->vehicle_type) }}</span>
                        </div>
                        <div class="flex justify-between items-start">
                            <span class="text-slate-600">Immatriculation:</span>
                            <span class="font-mono font-semibold text-slate-900">{{ $vehicle->registration_number }}</span>
                        </div>
                        <div class="flex justify-between items-start">
                            <span class="text-slate-600">Plaque minéralogique:</span>
                            <span class="font-mono text-slate-900">{{ $vehicle->plate_number ?? '—' }}</span>
                        </div>
                        <div class="flex justify-between items-start">
                            <span class="text-slate-600">Capacité:</span>
                            <span class="font-semibold text-slate-900">{{ $vehicle->capacity }} places</span>
                        </div>
                        <div class="flex justify-between items-start">
                            <span class="text-slate-600">Couleur:</span>
                            <span class="text-slate-900">{{ $vehicle->color ?? '—' }}</span>
                        </div>
                        <div class="flex justify-between items-start">
                            <span class="text-slate-600">Année:</span>
                            <span class="text-slate-900">{{ $vehicle->model_year ?? '—' }}</span>
                        </div>
                    </div>
                </div>

                <div class="rounded-2xl border border-slate-200 bg-white p-6">
                    <h2 class="text-lg font-semibold text-slate-900 mb-4">Conducteur</h2>
                    @if($vehicle->driver)
                        <div class="flex items-center justify-between">
                            <div>
                                <div class="font-semibold text-slate-900">{{ $vehicle->driver->name }}</div>
                                <div class="text-sm text-slate-600">{{ $vehicle->driver->email }}</div>
                            </div>
                            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold bg-emerald-100 text-emerald-700">
                                ✓ Assigné
                            </span>
                        </div>
                    @else
                        <div class="text-slate-600">Aucun conducteur assigné</div>
                    @endif
                </div>

                @if($vehicle->notes)
                    <div class="rounded-2xl border border-slate-200 bg-white p-6">
                        <h2 class="text-lg font-semibold text-slate-900 mb-4">Notes</h2>
                        <p class="text-slate-700 whitespace-pre-wrap">{{ $vehicle->notes }}</p>
                    </div>
                @endif
            </div>

            <div class="space-y-6">
                <div class="rounded-2xl border border-slate-200 bg-white p-6">
                    <h2 class="text-lg font-semibold text-slate-900 mb-4">Statut</h2>
                    @if($vehicle->is_active)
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
                    <h2 class="text-lg font-semibold text-slate-900 mb-4">Routes Assignées</h2>
                    @if($vehicle->routes->count() > 0)
                        <div class="space-y-2">
                            @foreach($vehicle->routes as $route)
                                <a href="{{ route('admin.transport.routes.show', $route) }}"
                                   class="block p-3 rounded-lg border border-slate-200 hover:bg-slate-50 transition">
                                    <div class="font-semibold text-slate-900">{{ $route->route_name }}</div>
                                    <div class="text-xs text-slate-500">
                                        {{ $route->start_point }} → {{ $route->end_point }}
                                    </div>
                                </a>
                            @endforeach
                        </div>
                    @else
                        <p class="text-slate-600">Aucune route assignée</p>
                    @endif
                </div>

                <div class="rounded-2xl border border-slate-200 bg-white p-6">
                    <h2 class="text-lg font-semibold text-slate-900 mb-4">Dates</h2>
                    <div class="space-y-3 text-sm">
                        <div>
                            <span class="text-slate-600">Créé:</span>
                            <div class="text-slate-900">{{ optional($vehicle->created_at)->format('d/m/Y H:i') }}</div>
                        </div>
                        <div>
                            <span class="text-slate-600">Modifié:</span>
                            <div class="text-slate-900">{{ optional($vehicle->updated_at)->format('d/m/Y H:i') }}</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-admin-layout>
