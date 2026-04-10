<x-student-layout title="Mes devoirs">
    <section class="app-card p-4 sm:p-5">
        <form method="GET" class="flex flex-col gap-3 sm:flex-row">
            <input
                name="q"
                value="{{ $q }}"
                class="w-full rounded-xl border-slate-300 bg-white px-4 py-2.5 text-sm text-slate-900 focus:border-slate-500 focus:ring-slate-500"
                placeholder="Rechercher un devoir..." />
            <button class="app-button-soft rounded-xl bg-slate-900 px-4 py-2.5 text-sm font-semibold text-white hover:bg-black">
                Rechercher
            </button>
        </form>
    </section>

    <section class="mt-6 space-y-4">
        @forelse($homeworks as $homework)
            <article class="app-card p-5 sm:p-6">
                <div class="flex flex-col gap-3 sm:flex-row sm:items-start sm:justify-between">
                    <div>
                        <h2 class="text-lg font-semibold text-slate-900">{{ $homework->title }}</h2>
                        <p class="mt-1 text-xs text-slate-500">{{ $homework->classroom?->name ?? '-' }}</p>
                    </div>

                    @if($homework->due_at)
                        <span class="rounded-full bg-amber-100 px-3 py-1 text-xs font-semibold text-amber-800">
                            Echeance: {{ $homework->due_at->format('Y-m-d H:i') }}
                        </span>
                    @endif
                </div>

                @if($homework->description)
                    <p class="mt-4 text-sm leading-6 text-slate-700">{{ $homework->description }}</p>
                @endif

                @if($homework->attachments && $homework->attachments->count())
                    <div class="mt-4 rounded-xl border border-slate-200 bg-slate-50 p-3 text-xs text-slate-600">
                        Fichiers joints: {{ $homework->attachments->count() }}
                    </div>
                @endif
            </article>
        @empty
            <div class="app-card p-6 text-sm text-slate-600">
                Aucun devoir disponible pour votre classe.
            </div>
        @endforelse
    </section>

    <div class="mt-5">
        {{ $homeworks->links() }}
    </div>
</x-student-layout>
