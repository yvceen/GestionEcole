<x-student-layout title="Mes cours">
    <section class="app-card p-4 sm:p-5">
        <form method="GET" class="flex flex-col gap-3 sm:flex-row">
            <input
                name="q"
                value="{{ $q }}"
                class="w-full rounded-xl border-slate-300 bg-white px-4 py-2.5 text-sm text-slate-900 focus:border-slate-500 focus:ring-slate-500"
                placeholder="Rechercher un cours..." />
            <button class="app-button-soft rounded-xl bg-slate-900 px-4 py-2.5 text-sm font-semibold text-white hover:bg-black">
                Rechercher
            </button>
        </form>
    </section>

    <section class="mt-6 space-y-4">
        @forelse($courses as $course)
            <article class="app-card p-5 sm:p-6">
                <div class="flex flex-col gap-3 sm:flex-row sm:items-start sm:justify-between">
                    <div>
                        <h2 class="text-lg font-semibold text-slate-900">{{ $course->title }}</h2>
                        <p class="mt-1 text-xs text-slate-500">
                            {{ $course->classroom?->name ?? '-' }}
                            @if($course->teacher)
                                | {{ $course->teacher->name }}
                            @endif
                        </p>
                    </div>
                    @if($course->created_at)
                        <span class="rounded-full bg-slate-100 px-3 py-1 text-xs font-semibold text-slate-700">
                            {{ $course->created_at->format('Y-m-d') }}
                        </span>
                    @endif
                </div>

                @if($course->description)
                    <p class="mt-4 text-sm leading-6 text-slate-700">{{ $course->description }}</p>
                @endif

                @if($course->attachments && $course->attachments->count())
                    <div class="mt-4 rounded-xl border border-slate-200 bg-slate-50 p-3 text-xs text-slate-600">
                        Fichiers joints: {{ $course->attachments->count() }}
                    </div>
                @endif
            </article>
        @empty
            <div class="app-card p-6 text-sm text-slate-600">
                Aucun cours disponible pour votre classe.
            </div>
        @endforelse
    </section>

    <div class="mt-5">
        {{ $courses->links() }}
    </div>
</x-student-layout>
