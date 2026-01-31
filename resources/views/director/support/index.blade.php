<x-director-layout title="Élèves en difficulté">
    <div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
        <div>
            <h1 class="text-2xl font-semibold tracking-tight text-slate-900">Top 20 – Élèves en difficulté</h1>
            <p class="mt-1 text-sm text-slate-500">Suivi des élèves avec moyennes faibles et propositions de soutien.</p>
        </div>
    </div>

    <form method="GET" class="mt-6 rounded-[28px] border border-black/10 bg-white/80 p-5 shadow-sm">
        <div class="grid grid-cols-1 gap-3 md:grid-cols-5">
            <div>
                <label class="block text-xs font-semibold text-slate-600 mb-1">Classe</label>
                <select name="classroom_id" class="w-full rounded-2xl border border-black/10 bg-white px-4 py-2.5 text-sm">
                    <option value="">Toutes</option>
                    @foreach(($classrooms ?? []) as $c)
                        <option value="{{ $c->id }}" @selected((string)request('classroom_id') === (string)$c->id)>
                            {{ $c->name ?? ('Classe #' . $c->id) }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="block text-xs font-semibold text-slate-600 mb-1">Période</label>
                <select name="period" class="w-full rounded-2xl border border-black/10 bg-white px-4 py-2.5 text-sm">
                    @php $p = request('period','month'); @endphp
                    <option value="month" @selected($p==='month')>Ce mois</option>
                    <option value="trimester" @selected($p==='trimester')>Trimestre</option>
                    <option value="year" @selected($p==='year')>Année</option>
                </select>
            </div>

            <div class="md:col-span-3 flex items-end gap-2">
                <button class="w-full rounded-2xl bg-black px-6 py-2.5 text-sm font-semibold text-white hover:bg-slate-900">
                    Afficher
                </button>
                <a href="{{ url()->current() }}" class="rounded-2xl border border-black/10 bg-white px-6 py-2.5 text-sm font-semibold hover:bg-slate-50">
                    Réinitialiser
                </a>
            </div>
        </div>
    </form>

    <div class="mt-6 overflow-hidden rounded-[28px] border border-black/10 bg-white/80 shadow-sm">
        <div class="flex items-center justify-between border-b border-black/10 bg-white/60 px-5 py-4">
            <div class="text-sm font-semibold text-slate-900">Liste</div>
            <div class="text-xs text-slate-500">Élèves : <span class="font-semibold text-slate-900">{{ count($items ?? []) }}</span></div>
        </div>

        <div class="overflow-x-auto">
            <table class="min-w-full text-sm">
                <thead class="bg-slate-50/80">
                    <tr class="text-left border-b border-black/5">
                        <th class="p-4 text-xs font-semibold text-slate-500">Élève</th>
                        <th class="p-4 text-xs font-semibold text-slate-500">Classe</th>
                        <th class="p-4 text-xs font-semibold text-slate-500">Moyenne</th>
                        <th class="p-4 text-xs font-semibold text-slate-500">Matières faibles</th>
                        <th class="p-4 text-xs font-semibold text-slate-500">Action proposée</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-black/5">
                    @forelse(($items ?? []) as $it)
                        <tr class="hover:bg-slate-50/70 transition">
                            <td class="p-4">
                                <div class="font-semibold text-slate-900">{{ $it['student_name'] ?? '—' }}</div>
                                <div class="text-xs text-slate-500">ID: {{ $it['student_id'] ?? '—' }}</div>
                            </td>
                            <td class="p-4 text-slate-700">{{ $it['classroom'] ?? '—' }}</td>
                            <td class="p-4">
                                <span class="inline-flex items-center rounded-full bg-red-50 px-3 py-1 text-xs font-semibold text-red-700 border border-red-200">
                                    {{ $it['avg'] ?? '—' }}
                                </span>
                            </td>
                            <td class="p-4 text-slate-700">
                                @if(!empty($it['weak_subjects']))
                                    <div class="flex flex-wrap gap-1">
                                        @foreach($it['weak_subjects'] as $ws)
                                            <span class="inline-flex items-center rounded-full bg-slate-100 px-2.5 py-1 text-xs font-semibold text-slate-700">
                                                {{ $ws }}
                                            </span>
                                        @endforeach
                                    </div>
                                @else
                                    —
                                @endif
                            </td>
                            <td class="p-4 text-slate-700">
                                <span class="inline-flex items-center rounded-2xl border border-black/10 bg-white px-3 py-2 text-xs font-semibold">
                                    {{ $it['action'] ?? 'Soutien ciblé + suivi hebdomadaire' }}
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="p-10 text-center text-slate-500">Aucune donnée.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</x-director-layout>
