<x-parent-layout title="Espace Parent">
@php
    $courses   = $courses ?? collect();
    $homeworks = $homeworks ?? collect();

    $childrenCount = $children?->count() ?? 0;
    $username = auth()->user()?->name ?? 'Parent';

    // عرض آخر 6 cours فـ dashboard (إلا بغيتي)
    $latestCourses = $courses instanceof \Illuminate\Support\Collection ? $courses->take(6) : $courses;
@endphp

<div class="space-y-8">

    {{-- HERO --}}
    <section class="relative overflow-hidden rounded-[36px] border border-black/5 bg-white/60 backdrop-blur-2xl shadow-[0_30px_90px_-60px_rgba(0,0,0,.65)]">
        <div class="pointer-events-none absolute inset-0">
            <div class="absolute -top-40 -right-40 h-[34rem] w-[34rem] rounded-full bg-gradient-to-br from-indigo-200/55 via-fuchsia-200/25 to-white/10 blur-3xl"></div>
            <div class="absolute -bottom-40 -left-44 h-[34rem] w-[34rem] rounded-full bg-gradient-to-tr from-emerald-200/50 via-cyan-200/20 to-white/10 blur-3xl"></div>
            <div class="absolute inset-x-0 top-0 h-24 bg-gradient-to-b from-black/5 to-transparent"></div>
        </div>

        <div class="relative p-6 sm:p-10">
            <div class="flex flex-col gap-8 xl:flex-row xl:items-center xl:justify-between">

                <div class="max-w-2xl">
                    <div class="inline-flex items-center gap-2 rounded-full border border-black/5 bg-white/70 px-3 py-1.5 text-xs font-semibold text-slate-700 shadow-sm">
                        <span class="h-2 w-2 rounded-full bg-emerald-500"></span>
                        Connecté : {{ $username }}
                    </div>

                    <h1 class="mt-4 text-3xl sm:text-5xl font-semibold tracking-tight text-slate-900">
                        Tableau de bord Parent
                    </h1>

                    <p class="mt-2 text-sm sm:text-base text-slate-600 leading-relaxed">
                        Suivez la scolarité de vos enfants : classe, niveau, cours, devoirs et pièces jointes.
                    </p>

                    <div class="mt-6 flex flex-wrap gap-2">
                        <a href="#section-children"
                           class="group inline-flex items-center gap-2 rounded-2xl bg-slate-900 px-4 py-2 text-sm font-semibold text-white shadow-sm hover:bg-black transition">
                            Mes enfants <span class="transition group-hover:translate-x-0.5">→</span>
                        </a>

                        <a href="{{ route('parent.courses.index') }}"
                           class="inline-flex items-center gap-2 rounded-2xl border border-slate-200 bg-white/70 px-4 py-2 text-sm font-semibold text-slate-800 hover:bg-white transition">
                            Cours
                        </a>

                        <a href="{{ route('parent.homeworks.index') }}"
                           class="inline-flex items-center gap-2 rounded-2xl border border-slate-200 bg-white/70 px-4 py-2 text-sm font-semibold text-slate-800 hover:bg-white transition">
                            Devoirs
                        </a>
                    </div>
                </div>

                {{-- STATS --}}
                <div class="grid w-full grid-cols-3 gap-3 xl:w-[460px]">
                    <div class="rounded-3xl border border-black/5 bg-white/70 p-4 shadow-[0_18px_45px_-35px_rgba(0,0,0,.45)]">
                        <div class="text-[11px] uppercase tracking-wider text-slate-500">Enfants</div>
                        <div class="mt-1 text-3xl font-semibold text-slate-900">{{ $childrenCount }}</div>
                        <div class="mt-1 text-xs text-slate-500">Associés à votre compte</div>
                    </div>

                    <div class="rounded-3xl border border-black/5 bg-white/70 p-4 shadow-[0_18px_45px_-35px_rgba(0,0,0,.45)]">
                        <div class="text-[11px] uppercase tracking-wider text-slate-500">Cours</div>
                        <div class="mt-1 text-3xl font-semibold text-slate-900">{{ $courses->count() }}</div>
                        <div class="mt-1 text-xs text-slate-500">Disponibles</div>
                    </div>

                    <div class="rounded-3xl border border-black/5 bg-white/70 p-4 shadow-[0_18px_45px_-35px_rgba(0,0,0,.45)]">
                        <div class="text-[11px] uppercase tracking-wider text-slate-500">Devoirs</div>
                        <div class="mt-1 text-3xl font-semibold text-slate-900">{{ $homeworks->count() }}</div>
                        <div class="mt-1 text-xs text-slate-500">À suivre</div>
                    </div>
                </div>

            </div>
        </div>
    </section>

    {{-- SECTION: CHILDREN --}}
    <section id="section-children" class="space-y-4">
        <div class="flex flex-col sm:flex-row sm:items-end sm:justify-between gap-3">
            <div>
                <h2 class="text-xl font-semibold text-slate-900">Mes enfants</h2>
                <p class="mt-1 text-sm text-slate-500">Classe & niveau (cours/devoirs liés aux classes).</p>
            </div>

            <div class="inline-flex items-center gap-2 rounded-2xl border border-black/5 bg-white/70 px-3 py-2 text-xs font-semibold text-slate-700 shadow-sm">
                <span class="h-2 w-2 rounded-full bg-emerald-500"></span>
                Les cours et devoirs apparaissent une fois publiés.
            </div>
        </div>

        @if(($children?->isEmpty() ?? true))
            <div class="rounded-[28px] border border-slate-200/70 bg-white/70 backdrop-blur-2xl p-6 shadow-[0_22px_60px_-40px_rgba(0,0,0,.50)]">
                <div class="text-base font-semibold text-slate-900">Aucun élève associé</div>
                <p class="mt-1 text-sm text-slate-600">Contactez l’administration pour associer vos enfants.</p>
            </div>
        @else
            <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-4">
                @foreach($children as $c)
                    @php
                        $className = $c->classroom?->name ?? '—';
                        $levelName = $c->classroom?->level?->name ?? '—';
                        $initial = strtoupper(substr($c->full_name ?? 'E', 0, 1));
                    @endphp

                    <article class="group relative overflow-hidden rounded-[28px] border border-black/5 bg-white/70 backdrop-blur-2xl shadow-[0_22px_60px_-40px_rgba(0,0,0,.50)] transition hover:-translate-y-0.5 hover:shadow-[0_34px_100px_-70px_rgba(0,0,0,.75)]">
                        <div class="pointer-events-none absolute inset-0 opacity-0 group-hover:opacity-100 transition">
                            <div class="absolute -top-24 -right-24 h-64 w-64 rounded-full bg-gradient-to-br from-indigo-200/45 to-fuchsia-200/25 blur-3xl"></div>
                            <div class="absolute -bottom-28 -left-28 h-64 w-64 rounded-full bg-gradient-to-tr from-emerald-200/35 to-cyan-200/20 blur-3xl"></div>
                        </div>

                        <div class="relative p-6">
                            <div class="flex items-start justify-between gap-3">
                                <div class="flex items-center gap-3 min-w-0">
                                    <div class="h-12 w-12 rounded-2xl bg-gradient-to-br from-slate-900 to-slate-700 text-white grid place-items-center shadow-sm shadow-black/10">
                                        <span class="text-sm font-semibold">{{ $initial }}</span>
                                    </div>

                                    <div class="min-w-0">
                                        <div class="truncate text-base font-semibold text-slate-900">
                                            {{ $c->full_name }}
                                        </div>

                                        <div class="mt-2 flex flex-wrap gap-2">
                                            <span class="inline-flex items-center rounded-full border border-slate-200 bg-white/70 px-2.5 py-1 text-xs font-semibold text-slate-800">
                                                Classe : {{ $className }}
                                            </span>
                                            <span class="inline-flex items-center rounded-full border border-slate-200 bg-white/70 px-2.5 py-1 text-xs font-semibold text-slate-800">
                                                Niveau : {{ $levelName }}
                                            </span>
                                        </div>
                                    </div>
                                </div>

                                <div class="text-right">
                                    <div class="text-[11px] text-slate-500">ID</div>
                                    <div class="text-sm font-semibold text-slate-900">#{{ $c->id }}</div>
                                </div>
                            </div>

                            <div class="my-5 h-px bg-black/5"></div>

                            <div class="grid grid-cols-2 gap-3">
                                <div class="rounded-2xl border border-slate-200/70 bg-white/60 p-4">
                                    <div class="text-xs font-semibold text-slate-500">Cours</div>
                                    <div class="mt-1 text-sm font-semibold text-slate-900">Voir la liste</div>
                                    <p class="mt-1 text-xs text-slate-600">Téléchargements inclus</p>
                                </div>

                                <div class="rounded-2xl border border-slate-200/70 bg-white/60 p-4">
                                    <div class="text-xs font-semibold text-slate-500">Devoirs</div>
                                    <div class="mt-1 text-sm font-semibold text-slate-900">Deadlines</div>
                                    <p class="mt-1 text-xs text-slate-600">Pièces jointes</p>
                                </div>
                            </div>

                            <div class="mt-4 flex items-center justify-between">
                                <a href="{{ route('parent.courses.index', ['child_id' => $c->id]) }}"
                                   class="text-sm font-semibold text-slate-800 hover:underline">
                                    Voir Cours
                                </a>
                                <a href="{{ route('parent.homeworks.index') }}"
                                   class="text-sm font-semibold text-slate-800 hover:underline">
                                    Voir Devoirs
                                </a>
                            </div>
                        </div>
                    </article>
                @endforeach
            </div>
        @endif
    </section>

    {{-- SECTION: COURSES preview --}}
    <section class="space-y-4">
        <div class="flex items-end justify-between gap-3">
            <div>
                <h2 class="text-xl font-semibold text-slate-900">Cours</h2>
                <p class="mt-1 text-sm text-slate-500">Derniers cours publiés (avec fichiers).</p>
            </div>

            <a href="{{ route('parent.courses.index') }}"
               class="inline-flex items-center gap-2 rounded-2xl border border-black/10 bg-white/70 px-4 py-2 text-sm font-semibold text-slate-900 hover:bg-white transition shadow-sm">
                Voir tout →
            </a>
        </div>

        <div class="rounded-[28px] border border-black/5 bg-white/70 backdrop-blur-2xl p-6 shadow-[0_22px_60px_-40px_rgba(0,0,0,.50)]">
            @if($courses->isEmpty())
                <div class="text-base font-semibold text-slate-900">Aucun cours pour le moment</div>
                <p class="mt-1 text-sm text-slate-600">Quand les enseignants publieront, ils apparaîtront ici.</p>
            @else
                <div class="space-y-3">
                    @foreach($latestCourses as $course)
                        <div class="rounded-2xl border border-black/5 bg-white/60 p-4">
                            <div class="flex items-start justify-between gap-3">
                                <div>
                                    <div class="text-sm font-semibold text-slate-900">{{ $course->title }}</div>
                                    <div class="mt-1 text-xs text-slate-500">
                                        {{ optional($course->created_at)->format('Y-m-d H:i') }}
                                        @if($course->classroom) • {{ $course->classroom->name }} @endif
                                    </div>
                                    @if($course->description)
                                        <p class="mt-2 text-sm text-slate-700">{{ $course->description }}</p>
                                    @endif
                                </div>
                                <div class="shrink-0 rounded-2xl border border-black/5 bg-white px-4 py-3 text-xs">
                                    <div class="font-semibold text-slate-900">Fichiers</div>
                                    <div class="mt-1 text-slate-600">{{ $course->attachments?->count() ?? 0 }}</div>
                                </div>
                            </div>

                            @if(($course->attachments ?? collect())->isNotEmpty())
                                <div class="mt-4 flex flex-wrap gap-2">
                                    @foreach($course->attachments as $att)
                                        <a href="{{ route('parent.courses.attachments.download', $att) }}"
                                           class="inline-flex items-center gap-2 rounded-2xl bg-slate-900 px-3 py-2 text-xs font-semibold text-white hover:bg-black transition">
                                            Télécharger
                                            <span class="opacity-80">{{ $att->original_name }}</span>
                                        </a>
                                    @endforeach
                                </div>
                            @endif
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </section>

</div>
</x-parent-layout>
