<x-teacher-layout title="Registre d’appel">
    <div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
        <div>
            <h1 class="text-2xl font-semibold tracking-tight text-slate-900">Registre d’appel</h1>
            <p class="mt-1 text-sm text-slate-500">Marquez les présences/absences par classe et par date.</p>
        </div>
    </div>

    <form method="GET" class="mt-6 rounded-[28px] border border-black/10 bg-white/80 p-5 shadow-sm">
        <div class="grid grid-cols-1 gap-3 md:grid-cols-4">
            <div>
                <label class="block text-xs font-semibold text-slate-600 mb-1">Date</label>
                <input type="date" name="date" value="{{ request('date', now()->toDateString()) }}"
                       class="w-full rounded-2xl border border-black/10 bg-white px-4 py-2.5 text-sm" />
            </div>

            <div>
                <label class="block text-xs font-semibold text-slate-600 mb-1">Classe</label>
                <select name="classroom_id" class="w-full rounded-2xl border border-black/10 bg-white px-4 py-2.5 text-sm">
                    <option value="">Choisir…</option>
                    @foreach(($classrooms ?? []) as $c)
                        <option value="{{ $c->id }}" @selected((string)request('classroom_id') === (string)$c->id)>
                            {{ $c->name ?? ('Classe #' . $c->id) }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="md:col-span-2 flex items-end gap-2">
                <button class="w-full rounded-2xl bg-black px-5 py-2.5 text-sm font-semibold text-white hover:bg-slate-900">
                    Afficher
                </button>
                <a href="{{ url()->current() }}" class="rounded-2xl border border-black/10 bg-white px-5 py-2.5 text-sm font-semibold hover:bg-slate-50">
                    Réinitialiser
                </a>
            </div>
        </div>

        <div class="mt-4 text-xs text-slate-500">
            Astuce : après affichage, vous pouvez enregistrer en une seule fois.
        </div>
    </form>

    <div class="mt-6 overflow-hidden rounded-[28px] border border-black/10 bg-white/80 shadow-sm">
        <div class="flex items-center justify-between border-b border-black/10 bg-white/60 px-5 py-4">
            <div class="text-sm font-semibold text-slate-900">Élèves</div>
            <div class="text-xs text-slate-500">
                Total : <span class="font-semibold text-slate-900">{{ count($students ?? []) }}</span>
            </div>
        </div>

        @if(empty(request('classroom_id')))
            <div class="p-6">
                <div class="rounded-3xl border border-amber-200 bg-amber-50 p-4 text-amber-900">
                    Veuillez choisir une <strong>classe</strong> pour gérer le registre d’appel.
                </div>
            </div>
        @else
            <form method="POST" action="{{ route('teacher.attendance.store') }}">
                @csrf
                <input type="hidden" name="date" value="{{ request('date', now()->toDateString()) }}">
                <input type="hidden" name="classroom_id" value="{{ request('classroom_id') }}">

                <div class="overflow-x-auto">
                    <table class="min-w-full text-sm">
                        <thead class="bg-slate-50/80">
                            <tr class="text-left border-b border-black/5">
                                <th class="p-4 text-xs font-semibold text-slate-500">Élève</th>
                                <th class="p-4 text-xs font-semibold text-slate-500">Statut</th>
                                <th class="p-4 text-xs font-semibold text-slate-500">Justification</th>
                            </tr>
                        </thead>

                        <tbody class="divide-y divide-black/5">
                            @forelse(($students ?? []) as $st)
                                @php
                                    $row = $attendanceByStudentId[$st->id] ?? null;
                                    $status = old("attendance.$st->id.status", $row->status ?? 'present');
                                    $note = old("attendance.$st->id.note", $row->note ?? '');
                                @endphp
                                <tr class="hover:bg-slate-50/70 transition">
                                    <td class="p-4">
                                        <div class="font-semibold text-slate-900">{{ $st->full_name ?? ('Élève #' . $st->id) }}</div>
                                        <div class="text-xs text-slate-500">ID: {{ $st->id }}</div>
                                    </td>

                                    <td class="p-4">
                                        <select name="attendance[{{ $st->id }}][status]"
                                                class="rounded-2xl border border-black/10 bg-white px-4 py-2 text-sm">
                                            <option value="present" @selected($status==='present')>Présent</option>
                                            <option value="absent" @selected($status==='absent')>Absent</option>
                                            <option value="late" @selected($status==='late')>En retard</option>
                                        </select>
                                    </td>

                                    <td class="p-4">
                                        <input name="attendance[{{ $st->id }}][note]"
                                               value="{{ $note }}"
                                               class="w-full rounded-2xl border border-black/10 bg-white px-3 py-2 text-sm"
                                               placeholder="Ex: Certificat médical, transport, …" />
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="3" class="p-10 text-center text-slate-500">Aucun élève.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="flex items-center justify-end gap-3 p-5 border-t border-black/10">
                    <button class="rounded-2xl bg-black px-6 py-2.5 text-sm font-semibold text-white hover:bg-slate-900">
                        Enregistrer le registre
                    </button>
                </div>
            </form>
        @endif
    </div>
</x-teacher-layout>
