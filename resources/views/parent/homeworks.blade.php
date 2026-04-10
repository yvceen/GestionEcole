<x-parent-layout title="Espace Parent">
    <div class="flex flex-col gap-4 md:flex-row md:items-end md:justify-between">
        <div>
            <h1 class="text-2xl font-semibold tracking-tight text-slate-900">Devoirs</h1>
            <p class="mt-1 text-sm text-slate-500">
                Devoirs avec deadline + description + pièces jointes.
            </p>
        </div>

        <form method="GET" class="flex flex-col gap-2 sm:flex-row sm:items-center">
            <input name="q" value="{{ $q }}"
                class="w-full sm:w-64 rounded-2xl border border-black/10 bg-white/70 px-4 py-2 text-sm shadow-sm focus:outline-none focus:ring-2 focus:ring-black/10"
                placeholder="Rechercher un devoir…" />

            <select name="child_id"
                class="w-full sm:w-56 rounded-2xl border border-black/10 bg-white/70 px-4 py-2 text-sm shadow-sm focus:outline-none focus:ring-2 focus:ring-black/10">
                <option value="">Tous mes enfants</option>
                @foreach($children as $c)
                    <option value="{{ $c->id }}" @selected((string)$childId === (string)$c->id)>
                        {{ $c->full_name }} — {{ $c->classroom?->name ?? '—' }}
                    </option>
                @endforeach
            </select>

            <button class="rounded-2xl bg-slate-900 px-4 py-2 text-sm font-semibold text-white shadow hover:bg-black">
                Filtrer
            </button>
        </form>
    </div>

    <div class="mt-6 space-y-4">
        @if($homeworks instanceof \Illuminate\Support\Collection)
            <div class="rounded-3xl border border-black/5 bg-white/70 p-6 text-slate-600">
                Aucun devoir (pas de classe associée).
            </div>
        @elseif($homeworks->isEmpty())
            <div class="rounded-3xl border border-black/5 bg-white/70 p-6">
                <div class="text-base font-semibold text-slate-900">Aucun devoir pour le moment</div>
                <div class="mt-1 text-sm text-slate-600">
                    Dès que les enseignants publieront des devoirs, vous les verrez ici.
                </div>
            </div>
        @else
            @foreach($homeworks as $hw)
                <div class="rounded-[32px] border border-black/5 bg-white/70 p-6 shadow-[0_18px_45px_-35px_rgba(0,0,0,.45)]">
                    <div class="flex flex-col gap-3 md:flex-row md:items-start md:justify-between">
                        <div>
                            <div class="flex flex-wrap items-center gap-2">
                                <h3 class="text-lg font-semibold text-slate-900">{{ $hw->title }}</h3>

                                <span class="rounded-full border border-black/10 bg-white px-3 py-1 text-xs font-semibold text-slate-700">
                                    {{ $hw->classroom?->name ?? 'Classe' }}
                                </span>

                                <span class="rounded-full border border-black/10 bg-white px-3 py-1 text-xs font-semibold text-slate-700">
                                    {{ $hw->classroom?->level?->name ?? 'Niveau' }}
                                </span>

                                @if($hw->due_at)
                                    <span class="rounded-full bg-rose-50 px-3 py-1 text-xs font-semibold text-rose-700 border border-rose-100">
                                        Deadline: {{ $hw->due_at->format('Y-m-d H:i') }}
                                    </span>
                                @endif
                            </div>

                            @if($hw->description)
                                <p class="mt-3 text-sm leading-relaxed text-slate-700">
                                    {{ $hw->description }}
                                </p>
                            @endif
                        </div>

                        <div class="shrink-0">
                            <div class="rounded-2xl bg-gradient-to-br from-slate-50 to-white px-4 py-3 text-xs text-slate-600 border border-black/5">
                                <div class="font-semibold text-slate-900">Pièces jointes</div>
                                <div class="mt-1">{{ $hw->attachments->count() }} fichier(s)</div>
                            </div>
                        </div>
                    </div>

                    @if($hw->attachments->isNotEmpty())
                        <div class="mt-5 grid grid-cols-1 gap-3 sm:grid-cols-2 lg:grid-cols-3">
                            @foreach($hw->attachments as $att)
                                <a href="{{ route('parent.homeworks.attachments.download', $att) }}"
                                   class="group flex items-center justify-between rounded-2xl border border-black/10 bg-white px-4 py-3 text-sm shadow-sm hover:shadow transition">
                                    <div class="min-w-0">
                                        <div class="truncate font-semibold text-slate-900">{{ $att->original_name }}</div>
                                        <div class="text-xs text-slate-500">
                                            {{ $att->mime ?? 'file' }}
                                            @if($att->size) • {{ number_format($att->size / 1024, 0) }} KB @endif
                                        </div>
                                    </div>
                                    <span class="ml-3 rounded-xl bg-slate-900 px-3 py-1.5 text-xs font-semibold text-white group-hover:bg-black">
                                        Télécharger
                                    </span>
                                </a>
                            @endforeach
                        </div>
                    @endif
                </div>
            @endforeach

            <div class="mt-6">
                {{ $homeworks->links() }}
            </div>
        @endif
    </div>
</x-parent-layout>
