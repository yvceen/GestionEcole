<x-admin-layout title="Affectation pédagogique">
    <div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
        <div>
            <h1 class="text-2xl font-semibold tracking-tight text-slate-900">Affectation pédagogique</h1>
            <p class="mt-1 text-sm text-slate-500">Affectez des classes et des matières à chaque enseignant.</p>
        </div>
    </div>

    @if(session('success'))
        <div class="mt-6 rounded-3xl border border-emerald-200 bg-emerald-50 p-4 text-emerald-900">
            {{ session('success') }}
        </div>
    @endif

    <div class="mt-6 grid grid-cols-1 gap-4 lg:grid-cols-2">
        {{-- LEFT: Teachers --}}
        <div class="rounded-[28px] border border-black/10 bg-white/80 shadow-sm overflow-hidden">
            <div class="border-b border-black/10 bg-white/60 px-5 py-4 flex items-center justify-between">
                <div>
                    <div class="text-sm font-semibold text-slate-900">Enseignants</div>
                    <div class="text-xs text-slate-500">Cliquez sur un enseignant pour gérer son affectation.</div>
                </div>
                <div class="text-xs text-slate-500">
                    Total : <span class="font-semibold text-slate-900">{{ count($teachers ?? []) }}</span>
                </div>
            </div>

            <div class="p-4 space-y-2">
                @forelse(($teachers ?? []) as $t)
                    <a href="{{ route('admin.teachers.pedagogy', ['teacher_id' => $t->id]) }}"
                       class="flex items-center justify-between rounded-2xl border border-black/10 bg-white px-4 py-3 hover:bg-slate-50 transition
                              {{ (string)request('teacher_id') === (string)$t->id ? 'ring-4 ring-black/10' : '' }}">
                        <div>
                            <div class="text-sm font-semibold text-slate-900">{{ $t->name }}</div>
                            <div class="text-xs text-slate-500">{{ $t->email ?? '—' }}</div>
                        </div>

                        <span class="inline-flex items-center rounded-full bg-slate-100 px-3 py-1 text-xs font-semibold text-slate-700">
                            ID: {{ $t->id }}
                        </span>
                    </a>
                @empty
                    <div class="p-8 text-center text-slate-500">Aucun enseignant trouvé.</div>
                @endforelse
            </div>
        </div>

        {{-- RIGHT: Assignments --}}
        <div class="rounded-[28px] border border-black/10 bg-white/80 shadow-sm overflow-hidden">
            <div class="border-b border-black/10 bg-white/60 px-5 py-4">
                <div class="text-sm font-semibold text-slate-900">Affectation</div>
                <div class="text-xs text-slate-500">Classes et matières enseignées.</div>
            </div>

            <div class="p-6">
                @if(empty($selectedTeacher))
                    <div class="rounded-3xl border border-amber-200 bg-amber-50 p-4 text-amber-900">
                        Choisissez un enseignant à gauche pour gérer son affectation.
                    </div>
                @else
                    <div class="mb-5 flex items-start justify-between gap-3">
                        <div>
                            <div class="text-sm font-semibold text-slate-900">{{ $selectedTeacher->name }}</div>
                            <div class="text-xs text-slate-500">{{ $selectedTeacher->email ?? '—' }}</div>
                        </div>

                        <div class="flex gap-2">
                            <span class="inline-flex items-center rounded-full bg-slate-100 px-3 py-1 text-xs font-semibold text-slate-700">
                                ID: {{ $selectedTeacher->id }}
                            </span>
                            <span class="inline-flex items-center rounded-full bg-black/5 px-3 py-1 text-xs font-semibold text-slate-700">
                                {{ count($assignedClassroomIds ?? []) }} classes
                            </span>
                            <span class="inline-flex items-center rounded-full bg-black/5 px-3 py-1 text-xs font-semibold text-slate-700">
                                {{ count($assignedSubjectIds ?? []) }} matières
                            </span>
                        </div>
                    </div>

                    <form method="POST" action="{{ route('admin.teachers.pedagogy.update', $selectedTeacher) }}" class="space-y-6">
                        @csrf
                        @method('PUT')

                        {{-- Classes --}}
                        <div>
                            <div class="flex items-center justify-between mb-2">
                                <label class="block text-sm font-semibold">Classes affectées</label>
                                <button type="button"
                                        onclick="document.querySelectorAll('input[name=&quot;classrooms[]&quot;]').forEach(i=>i.checked=true)"
                                        class="text-xs font-semibold text-slate-600 hover:underline">
                                    Tout cocher
                                </button>
                            </div>

                            <div class="grid grid-cols-1 gap-2 sm:grid-cols-2">
                                @forelse(($classrooms ?? []) as $c)
                                    @php
                                        $label = $c->name ?? $c->label ?? ('Classe #' . $c->id);
                                    @endphp
                                    <label class="flex items-center gap-2 rounded-2xl border border-black/10 bg-white px-4 py-2.5 text-sm hover:bg-slate-50">
                                        <input type="checkbox" name="classrooms[]"
                                               value="{{ $c->id }}"
                                               @checked(in_array($c->id, $assignedClassroomIds ?? [], true))
                                               class="rounded border-black/20">
                                        <span class="font-semibold text-slate-800">{{ $label }}</span>
                                    </label>
                                @empty
                                    <div class="text-sm text-slate-500">Aucune classe trouvée.</div>
                                @endforelse
                            </div>
                        </div>

                        {{-- Subjects --}}
                        <div>
                            <div class="flex items-center justify-between mb-2">
                                <label class="block text-sm font-semibold">Matières enseignées</label>
                                <button type="button"
                                        onclick="document.querySelectorAll('input[name=&quot;subjects[]&quot;]').forEach(i=>i.checked=true)"
                                        class="text-xs font-semibold text-slate-600 hover:underline">
                                    Tout cocher
                                </button>
                            </div>

                            <div class="grid grid-cols-1 gap-2 sm:grid-cols-2">
                                @forelse(($subjects ?? []) as $s)
                                    @php
                                        $label = $s->name ?? $s->title ?? $s->label ?? ('Matière #' . $s->id);
                                    @endphp
                                    <label class="flex items-center gap-2 rounded-2xl border border-black/10 bg-white px-4 py-2.5 text-sm hover:bg-slate-50">
                                        <input type="checkbox" name="subjects[]"
                                               value="{{ $s->id }}"
                                               @checked(in_array($s->id, $assignedSubjectIds ?? [], true))
                                               class="rounded border-black/20">
                                        <span class="font-semibold text-slate-800">{{ $label }}</span>
                                    </label>
                                @empty
                                    <div class="text-sm text-slate-500">Aucune matière trouvée.</div>
                                @endforelse
                            </div>
                        </div>

                        <div class="flex items-center justify-end gap-3 pt-2">
                            <button class="rounded-2xl bg-black px-6 py-2.5 text-sm font-semibold text-white hover:bg-slate-900">
                                Enregistrer
                            </button>
                        </div>

                        <div class="text-xs text-slate-500">
                            Remarque : cette affectation servira pour limiter la saisie des notes, évaluations et l’appel (selon vos règles).
                        </div>
                    </form>
                @endif
            </div>
        </div>
    </div>
</x-admin-layout>
