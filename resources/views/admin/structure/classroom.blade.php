<x-admin-layout title="Classe">
    <div class="flex flex-col gap-4 sm:flex-row sm:items-start sm:justify-between">
        <div>
            <h1 class="text-2xl font-semibold tracking-tight text-slate-900">
                {{ $classroom->name }}
                @if($classroom->section)
                    <span class="text-slate-400">•</span>
                    <span class="text-slate-600 text-lg font-semibold">{{ $classroom->section }}</span>
                @endif
            </h1>

            <div class="mt-2 flex flex-wrap items-center gap-2">
                <span class="rounded-full border border-black/10 bg-white px-3 py-1 text-xs font-semibold text-slate-700">
                    Niveau: {{ $classroom->level?->name ?? '-' }}
                </span>
                <span class="rounded-full border border-black/10 bg-white px-3 py-1 text-xs font-semibold text-slate-700">
                    👥 {{ $students->count() }} élève(s)
                </span>
                <span class="rounded-full border border-black/10 bg-slate-50 px-3 py-1 text-xs font-semibold text-slate-700">
                    Ordre: Nom (A → Z)
                </span>
            </div>
        </div>

        <div class="flex items-center gap-2">
            <a href="{{ route('admin.students.create', ['classroom_id' => $classroom->id]) }}"
               class="rounded-2xl bg-black px-5 py-2.5 text-sm font-semibold text-white hover:bg-slate-900">
                + Ajouter élève
            </a>

            <a href="{{ route('admin.structure.index') }}"
               class="rounded-2xl border border-black/10 bg-white px-5 py-2.5 text-sm font-semibold hover:bg-slate-50">
                ← Retour
            </a>
        </div>
    </div>

    @if(session('success'))
        <div class="mt-6 rounded-3xl border border-emerald-200 bg-emerald-50 p-4 text-emerald-900">
            {{ session('success') }}
        </div>
    @endif

    <div class="mt-6 overflow-hidden rounded-[28px] border border-black/10 bg-white/80 shadow-sm">
        <div class="border-b border-black/10 bg-white/60 px-5 py-4 flex items-center justify-between">
            <div class="text-sm font-semibold text-slate-900">Liste des élèves</div>
            <div class="text-xs text-slate-500">Total: <span class="font-semibold text-slate-900">{{ $students->count() }}</span></div>
        </div>

        <div class="overflow-x-auto">
            <table class="min-w-full text-sm">
                <thead class="bg-slate-50/80">
                <tr class="text-left border-b border-black/5">
                    <th class="p-4 text-xs font-semibold text-slate-500">#</th>
                    <th class="p-4 text-xs font-semibold text-slate-500">Nom complet</th>
                    <th class="p-4 text-xs font-semibold text-slate-500">Parent</th>
                    <th class="p-4 text-xs font-semibold text-slate-500 text-right">Actions</th>
                </tr>
                </thead>

                <tbody class="divide-y divide-black/5">
                @forelse($students as $s)
                    <tr class="hover:bg-slate-50/70 transition">
                        <td class="p-4">{{ $s->id }}</td>

                        <td class="p-4">
                            <div class="font-semibold text-slate-900">{{ $s->full_name }}</div>
                            @if($s->birth_date)
                                <div class="text-xs text-slate-500">
                                    {{ \Carbon\Carbon::parse($s->birth_date)->format('d/m/Y') }}
                                </div>
                            @endif
                        </td>

                        <td class="p-4 text-slate-700">
                            <div class="font-medium">{{ $s->parentUser?->name ?? '-' }}</div>
                            <div class="text-xs text-slate-500">{{ $s->parentUser?->phone ?? '—' }}</div>
                        </td>

                        <td class="p-4">
                            <div class="flex justify-end gap-2">
                                <a href="{{ route('admin.students.edit', $s) }}"
                                   class="rounded-xl border border-black/10 bg-white px-3 py-1.5 text-xs font-semibold hover:bg-slate-50">
                                    Modifier
                                </a>

                                <form method="POST" action="{{ route('admin.students.destroy', $s) }}"
                                      onsubmit="return confirm('Supprimer cet élève ?')">
                                    @csrf
                                    @method('DELETE')
                                    <button class="rounded-xl border border-red-200 bg-red-50 px-3 py-1.5 text-xs font-semibold text-red-700 hover:bg-red-100">
                                        Supprimer
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="4" class="p-10 text-center text-slate-500">Aucun élève dans cette classe.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>
</x-admin-layout>
