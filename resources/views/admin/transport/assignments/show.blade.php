<x-admin-layout title="Détails Affectation">
    <div class="max-w-4xl mx-auto">
        <div class="flex items-center justify-between mb-6">
            <div>
                <h1 class="text-3xl font-semibold text-slate-900">{{ $transportAssignment->student?->full_name }}</h1>
                <p class="mt-1 text-sm text-slate-600">Route: {{ $transportAssignment->route?->route_name }}</p>
            </div>
            <div class="flex items-center gap-2">
                <a href="{{ route('admin.transport.assignments.edit', $transportAssignment) }}"
                   class="rounded-lg border border-slate-200 bg-white px-4 py-2 text-sm font-semibold text-slate-700 hover:bg-slate-50">
                    ✏️ Éditer
                </a>
                <a href="{{ route('admin.transport.assignments.index') }}"
                   class="rounded-lg border border-slate-200 bg-white px-4 py-2 text-sm font-semibold text-slate-700 hover:bg-slate-50">
                    ← Retour
                </a>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <div class="lg:col-span-2 space-y-6">
                <div class="rounded-2xl border border-slate-200 bg-white p-6">
                    <h2 class="text-lg font-semibold text-slate-900 mb-4">Informations de l'Étudiant</h2>
                    @if($transportAssignment->student)
                        <div class="space-y-3">
                            <div class="flex justify-between items-start">
                                <span class="text-slate-600">Nom:</span>
                                <span class="font-semibold text-slate-900">{{ $transportAssignment->student->full_name }}</span>
                            </div>
                            <div class="flex justify-between items-start">
                                <span class="text-slate-600">Classe:</span>
                                <span class="text-slate-900">{{ $transportAssignment->student->classroom?->name ?? '—' }}</span>
                            </div>
                            <div class="flex justify-between items-start">
                                <span class="text-slate-600">Parent:</span>
                                <span class="text-slate-900">{{ $transportAssignment->student->parentUser?->name ?? '—' }}</span>
                            </div>
                            <div class="flex justify-between items-start">
                                <span class="text-slate-600">Téléphone:</span>
                                <span class="text-slate-900">{{ $transportAssignment->student->parentUser?->phone ?? '—' }}</span>
                            </div>
                        </div>
                    @else
                        <p class="text-slate-600">Informations non disponibles</p>
                    @endif
                </div>

                <div class="rounded-2xl border border-slate-200 bg-white p-6">
                    <h2 class="text-lg font-semibold text-slate-900 mb-4">Détails du Transport</h2>
                    <div class="space-y-3">
                        <div class="flex justify-between items-start">
                            <span class="text-slate-600">Route:</span>
                            <span class="text-slate-900">
                                @if($transportAssignment->route)
                                    <a href="{{ route('admin.transport.routes.show', $transportAssignment->route) }}" class="font-semibold text-slate-900 hover:text-black">
                                        {{ $transportAssignment->route->route_name }}
                                    </a>
                                @else
                                    —
                                @endif
                            </span>
                        </div>
                        <div class="flex justify-between items-start">
                            <span class="text-slate-600">Point de Ramassage:</span>
                            <span class="font-semibold text-slate-900">{{ $transportAssignment->pickup_point ?? '—' }}</span>
                        </div>
                        <div class="flex justify-between items-start">
                            <span class="text-slate-600">Tarif Mensuel:</span>
                            <span class="font-bold text-lg text-slate-900">{{ number_format($transportAssignment->route?->monthly_fee ?? 0, 2, ',', ' ') }} DH</span>
                        </div>
                    </div>
                </div>

                <div class="rounded-2xl border border-slate-200 bg-white p-6">
                    <h2 class="text-lg font-semibold text-slate-900 mb-4">Dates d'Affectation</h2>
                    <div class="space-y-3">
                        <div class="flex justify-between items-start">
                            <span class="text-slate-600">Date de Début:</span>
                            <span class="font-semibold text-slate-900">{{ optional($transportAssignment->assigned_date)->format('d/m/Y') }}</span>
                        </div>
                        <div class="flex justify-between items-start">
                            <span class="text-slate-600">Date de Fin:</span>
                            @if($transportAssignment->ended_date)
                                <span class="font-semibold text-slate-900">{{ $transportAssignment->ended_date->format('d/m/Y') }}</span>
                            @else
                                <span class="text-slate-600">En cours</span>
                            @endif
                        </div>
                        <div class="flex justify-between items-start border-t border-slate-200 pt-3 mt-3">
                            <span class="text-slate-600">Durée:</span>
                            @php
                                $startDate = $transportAssignment->assigned_date;
                                $endDate = $transportAssignment->ended_date ?? now();
                                $days = $endDate->diffInDays($startDate);
                                $months = $endDate->diffInMonths($startDate);
                            @endphp
                            <span class="font-semibold text-slate-900">{{ $months > 0 ? "$months mois" : "$days jours" }}</span>
                        </div>
                    </div>
                </div>
            </div>

            <div class="space-y-6">
                <div class="rounded-2xl border border-slate-200 bg-white p-6">
                    <h2 class="text-lg font-semibold text-slate-900 mb-4">Statut</h2>
                    @if($transportAssignment->is_active && !$transportAssignment->ended_date)
                        <div class="inline-flex items-center gap-2 px-3 py-1.5 rounded-full text-sm font-semibold bg-emerald-100 text-emerald-700">
                            <span class="w-2 h-2 bg-emerald-600 rounded-full"></span>
                            Actif
                        </div>
                    @else
                        <div class="inline-flex items-center gap-2 px-3 py-1.5 rounded-full text-sm font-semibold bg-slate-100 text-slate-700">
                            <span class="w-2 h-2 bg-slate-400 rounded-full"></span>
                            Terminé
                        </div>
                    @endif
                </div>

                <div class="rounded-2xl border border-slate-200 bg-white p-6">
                    <h2 class="text-lg font-semibold text-slate-900 mb-4">Véhicule</h2>
                    @if($transportAssignment->route?->vehicle)
                        <div class="flex items-center justify-between">
                            <div>
                                <div class="font-semibold text-slate-900">{{ $transportAssignment->route->vehicle->registration_number }}</div>
                                <div class="text-sm text-slate-600">{{ $transportAssignment->route->vehicle->vehicle_type }}</div>
                            </div>
                            <a href="{{ route('admin.transport.vehicles.show', $transportAssignment->route->vehicle) }}"
                               class="rounded-lg border border-slate-200 bg-white px-3 py-2 text-xs font-semibold text-slate-700 hover:bg-slate-50">
                                Voir
                            </a>
                        </div>
                    @else
                        <p class="text-slate-600">Véhicule non disponible</p>
                    @endif
                </div>

                <div class="rounded-2xl border border-slate-200 bg-white p-6">
                    <h2 class="text-lg font-semibold text-slate-900 mb-4">Dates</h2>
                    <div class="space-y-3 text-sm">
                        <div>
                            <span class="text-slate-600">Créé:</span>
                            <div class="text-slate-900">{{ optional($transportAssignment->created_at)->format('d/m/Y H:i') }}</div>
                        </div>
                        <div>
                            <span class="text-slate-600">Modifié:</span>
                            <div class="text-slate-900">{{ optional($transportAssignment->updated_at)->format('d/m/Y H:i') }}</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-admin-layout>
