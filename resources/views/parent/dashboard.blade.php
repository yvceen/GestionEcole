<x-parent-layout title="Espace Parent">
    {{-- PAGE WRAPPER --}}
    <div class="space-y-8">

        {{-- HERO / HEADER --}}
        <section class="relative overflow-hidden rounded-[36px] border border-black/5 bg-white/60 backdrop-blur-2xl shadow-[0_30px_80px_-55px_rgba(0,0,0,.65)]">
            {{-- Decorative gradients --}}
            <div class="pointer-events-none absolute inset-0">
                <div class="absolute -top-40 -right-40 h-[32rem] w-[32rem] rounded-full bg-gradient-to-br from-indigo-200/60 via-fuchsia-200/35 to-white/10 blur-3xl"></div>
                <div class="absolute -bottom-40 -left-40 h-[32rem] w-[32rem] rounded-full bg-gradient-to-tr from-emerald-200/55 via-cyan-200/25 to-white/10 blur-3xl"></div>
                <div class="absolute inset-x-0 top-0 h-24 bg-gradient-to-b from-black/5 to-transparent"></div>
            </div>

            <div class="relative p-6 sm:p-10">
                <div class="flex flex-col gap-8 lg:flex-row lg:items-center lg:justify-between">

                    <div class="max-w-2xl">
                        <div class="inline-flex items-center gap-2 rounded-full border border-black/5 bg-white/70 px-3 py-1.5 text-xs font-semibold text-slate-700 shadow-sm">
                            <span class="h-2 w-2 rounded-full bg-emerald-500"></span>
                            Espace Parent
                        </div>

                        <h1 class="mt-4 text-3xl sm:text-4xl font-semibold tracking-tight text-slate-900">
                            Tableau de bord
                        </h1>

                        <p class="mt-2 text-sm sm:text-base text-slate-600">
                            Retrouvez les informations de vos enfants : classe, niveau, et bientôt les cours et les devoirs.
                        </p>

                        {{-- Quick actions (placeholders) --}}
                        <div class="mt-6 flex flex-wrap gap-2">
                            <button type="button"
                                    class="rounded-2xl bg-slate-900 px-4 py-2 text-sm font-semibold text-white shadow-sm hover:bg-black transition">
                                Voir mes enfants
                            </button>
                            <button type="button"
                                    class="rounded-2xl border border-slate-200 bg-white/70 px-4 py-2 text-sm font-semibold text-slate-800 hover:bg-white transition">
                                Cours (bientôt)
                            </button>
                            <button type="button"
                                    class="rounded-2xl border border-slate-200 bg-white/70 px-4 py-2 text-sm font-semibold text-slate-800 hover:bg-white transition">
                                Devoirs (bientôt)
                            </button>
                        </div>
                    </div>

                    {{-- Stats --}}
                    <div class="grid w-full grid-cols-3 gap-3 lg:w-[420px]">
                        <div class="rounded-3xl border border-black/5 bg-white/70 p-4 shadow-[0_18px_45px_-35px_rgba(0,0,0,.45)]">
                            <div class="text-[11px] uppercase tracking-wider text-slate-500">Enfants</div>
                            <div class="mt-1 text-2xl font-semibold text-slate-900">{{ $children->count() }}</div>
                            <div class="mt-1 text-xs text-slate-500">Inscrits</div>
                        </div>

                        <div class="rounded-3xl border border-black/5 bg-white/70 p-4 shadow-[0_18px_45px_-35px_rgba(0,0,0,.45)]">
                            <div class="text-[11px] uppercase tracking-wider text-slate-500">Cours</div>
                            <div class="mt-1 text-2xl font-semibold text-slate-900">—</div>
                            <div class="mt-1 text-xs text-slate-500">À venir</div>
                        </div>

                        <div class="rounded-3xl border border-black/5 bg-white/70 p-4 shadow-[0_18px_45px_-35px_rgba(0,0,0,.45)]">
                            <div class="text-[11px] uppercase tracking-wider text-slate-500">Devoirs</div>
                            <div class="mt-1 text-2xl font-semibold text-slate-900">—</div>
                            <div class="mt-1 text-xs text-slate-500">À venir</div>
                        </div>
                    </div>

                </div>
            </div>
        </section>

        {{-- CHILDREN LIST HEADER --}}
        <div class="flex items-center justify-between">
            <div>
                <h2 class="text-lg font-semibold text-slate-900">Mes enfants</h2>
                <p class="mt-1 text-sm text-slate-500">Informations principales (classe & niveau).</p>
            </div>

            <div class="hidden sm:flex items-center gap-2 rounded-2xl border border-black/5 bg-white/70 px-3 py-2 text-xs font-semibold text-slate-700 shadow-sm">
                <svg class="h-4 w-4 text-slate-500" viewBox="0 0 24 24" fill="none">
                    <path d="M12 17v-6M12 7h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
                </svg>
                Les cours/devoirs seront visibles une fois ajoutés par l’école.
            </div>
        </div>

        {{-- CHILDREN GRID --}}
        @if($children->isEmpty())
            <div class="rounded-[30px] border border-slate-200/70 bg-white/70 backdrop-blur-2xl p-6 shadow-[0_22px_60px_-40px_rgba(0,0,0,.50)]">
                <div class="flex items-start gap-4">
                    <div class="h-12 w-12 rounded-2xl bg-slate-900 text-white grid place-items-center shadow-sm shadow-black/10">
                        <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none">
                            <path d="M12 12a4 4 0 100-8 4 4 0 000 8zm8 8a8 8 0 10-16 0" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
                        </svg>
                    </div>
                    <div>
                        <div class="text-base font-semibold text-slate-900">Aucun élève associé</div>
                        <p class="mt-1 text-sm text-slate-600">
                            Demandez à l’administration d’associer vos enfants à votre compte.
                        </p>
                    </div>
                </div>
            </div>
        @else
            <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-4">
                @foreach($children as $c)
                    @php
                        $className = $c->classroom?->name ?? '—';
                        $levelName = $c->classroom?->level?->name ?? '—';
                        $initial = strtoupper(substr($c->full_name ?? 'E', 0, 1));
                    @endphp

                    <article class="group relative overflow-hidden rounded-[30px] border border-black/5 bg-white/70 backdrop-blur-2xl shadow-[0_22px_60px_-40px_rgba(0,0,0,.50)] transition hover:-translate-y-0.5 hover:shadow-[0_34px_90px_-60px_rgba(0,0,0,.70)]">
                        {{-- Glow --}}
                        <div class="pointer-events-none absolute inset-0 opacity-0 group-hover:opacity-100 transition">
                            <div class="absolute -top-24 -right-24 h-64 w-64 rounded-full bg-gradient-to-br from-indigo-200/40 to-fuchsia-200/25 blur-3xl"></div>
                            <div class="absolute -bottom-24 -left-24 h-64 w-64 rounded-full bg-gradient-to-tr from-emerald-200/35 to-cyan-200/25 blur-3xl"></div>
                        </div>

                        <div class="relative p-6">
                            {{-- Top row --}}
                            <div class="flex items-start justify-between gap-3">
                                <div class="flex items-center gap-3 min-w-0">
                                    <div class="h-12 w-12 rounded-2xl bg-gradient-to-br from-slate-900 to-slate-700 text-white grid place-items-center shadow-sm shadow-black/10">
                                        <span class="text-sm font-semibold">{{ $initial }}</span>
                                    </div>

                                    <div class="min-w-0">
                                        <div class="truncate text-base font-semibold text-slate-900">
                                            {{ $c->full_name }}
                                        </div>
                                        <div class="mt-1 flex flex-wrap gap-2">
                                            <span class="inline-flex items-center rounded-full border border-slate-200 bg-white/70 px-2.5 py-1 text-xs font-semibold text-slate-800">
                                                Classe: {{ $className }}
                                            </span>
                                            <span class="inline-flex items-center rounded-full border border-slate-200 bg-white/70 px-2.5 py-1 text-xs font-semibold text-slate-800">
                                                Niveau: {{ $levelName }}
                                            </span>
                                        </div>
                                    </div>
                                </div>

                                <div class="text-right">
                                    <div class="text-[11px] text-slate-500">ID</div>
                                    <div class="text-sm font-semibold text-slate-900">#{{ $c->id }}</div>
                                </div>
                            </div>

                            {{-- Divider --}}
                            <div class="my-5 h-px bg-black/5"></div>

                            {{-- Mini timeline placeholder --}}
                            <div class="rounded-2xl border border-slate-200/70 bg-white/60 p-4">
                                <div class="flex items-center justify-between">
                                    <div class="text-sm font-semibold text-slate-900">Résumé</div>
                                    <div class="text-xs font-semibold text-slate-500">Bientôt</div>
                                </div>
                                <p class="mt-2 text-xs text-slate-600 leading-relaxed">
                                    Cette zone affichera un aperçu : cours récents, devoirs à venir, et remarques.
                                </p>
                            </div>

                            {{-- Actions --}}
                            <div class="mt-4 grid grid-cols-3 gap-2">
                                <button type="button"
                                        class="rounded-2xl bg-slate-900 px-3 py-2 text-xs font-semibold text-white hover:bg-black transition shadow-sm">
                                    Suivi
                                </button>
                                <button type="button"
                                        class="rounded-2xl border border-slate-200 bg-white/70 px-3 py-2 text-xs font-semibold text-slate-800 hover:bg-white transition">
                                    Cours
                                </button>
                                <button type="button"
                                        class="rounded-2xl border border-slate-200 bg-white/70 px-3 py-2 text-xs font-semibold text-slate-800 hover:bg-white transition">
                                    Devoirs
                                </button>
                            </div>
                        </div>
                    </article>
                @endforeach
            </div>
        @endif

        {{-- MODULES (Cours / Devoirs) --}}
        <section class="grid grid-cols-1 lg:grid-cols-2 gap-4">
            {{-- Cours --}}
            <div class="relative overflow-hidden rounded-[30px] border border-black/5 bg-white/70 backdrop-blur-2xl p-6 shadow-[0_22px_60px_-40px_rgba(0,0,0,.50)]">
                <div class="pointer-events-none absolute -top-24 -right-24 h-56 w-56 rounded-full bg-gradient-to-br from-indigo-200/35 to-white/10 blur-3xl"></div>

                <div class="relative flex items-start justify-between gap-3">
                    <div class="flex items-center gap-3">
                        <div class="h-11 w-11 rounded-2xl bg-slate-900/5 grid place-items-center">
                            <svg class="h-5 w-5 text-slate-700" viewBox="0 0 24 24" fill="none">
                                <path d="M4 19V6a2 2 0 012-2h12a2 2 0 012 2v13" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
                                <path d="M7 8h10M7 12h10M7 16h6" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
                            </svg>
                        </div>
                        <div>
                            <div class="text-lg font-semibold text-slate-900">Cours</div>
                            <div class="text-xs text-slate-500">Bientôt</div>
                        </div>
                    </div>
                    <span class="text-xs font-semibold text-slate-500">À venir</span>
                </div>

                <div class="relative mt-4 rounded-2xl border border-slate-200/70 bg-white/60 p-4">
                    <p class="text-sm text-slate-600">
                        Ici vous verrez les cours publiés (titre, fichier, date, classe) selon les classes de vos enfants.
                    </p>
                </div>
            </div>

            {{-- Devoirs --}}
            <div class="relative overflow-hidden rounded-[30px] border border-black/5 bg-white/70 backdrop-blur-2xl p-6 shadow-[0_22px_60px_-40px_rgba(0,0,0,.50)]">
                <div class="pointer-events-none absolute -top-24 -right-24 h-56 w-56 rounded-full bg-gradient-to-br from-emerald-200/35 to-white/10 blur-3xl"></div>

                <div class="relative flex items-start justify-between gap-3">
                    <div class="flex items-center gap-3">
                        <div class="h-11 w-11 rounded-2xl bg-slate-900/5 grid place-items-center">
                            <svg class="h-5 w-5 text-slate-700" viewBox="0 0 24 24" fill="none">
                                <path d="M8 7V5a2 2 0 012-2h4a2 2 0 012 2v2" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
                                <path d="M6 7h12v14H6V7z" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
                                <path d="M9 11h6M9 15h6" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
                            </svg>
                        </div>
                        <div>
                            <div class="text-lg font-semibold text-slate-900">Devoirs</div>
                            <div class="text-xs text-slate-500">Bientôt</div>
                        </div>
                    </div>
                    <span class="text-xs font-semibold text-slate-500">À venir</span>
                </div>

                <div class="relative mt-4 rounded-2xl border border-slate-200/70 bg-white/60 p-4">
                    <p class="text-sm text-slate-600">
                        Ici vous verrez les devoirs (deadline, description, fichiers) publiés pour les classes de vos enfants.
                    </p>
                </div>
            </div>
        </section>

    </div>
</x-parent-layout>
