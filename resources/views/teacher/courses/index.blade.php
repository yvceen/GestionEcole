<x-app-layout>
    <div class="max-w-6xl mx-auto p-6">
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-2xl font-semibold">Mes cours</h1>
                <p class="text-sm text-slate-500 mt-1">Publiez des supports (PDF, images, docs…).</p>
            </div>
            <a href="{{ route('teacher.courses.create') }}"
               class="rounded-2xl bg-slate-900 px-4 py-2 text-sm font-semibold text-white hover:bg-black">
                + Ajouter un cours
            </a>
        </div>

        @if(session('success'))
            <div class="mt-4 rounded-2xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-emerald-800">
                {{ session('success') }}
            </div>
        @endif

        <div class="mt-6 grid grid-cols-1 md:grid-cols-2 gap-4">
            @forelse($courses as $c)
                <div class="rounded-3xl border border-black/5 bg-white p-5 shadow-sm">
                    <div class="flex items-start justify-between">
                        <div>
                            <div class="font-semibold text-slate-900">{{ $c->title }}</div>
                            <div class="mt-1 text-xs text-slate-500">
                                {{ $c->classroom?->name ?? '—' }} • {{ $c->classroom?->level?->name ?? '—' }}
                            </div>
                        </div>
                        <div class="text-xs text-slate-500">{{ $c->created_at?->format('Y-m-d') }}</div>
                    </div>

                    @if($c->description)
                        <p class="mt-3 text-sm text-slate-700 line-clamp-3">{{ $c->description }}</p>
                    @endif

                    <div class="mt-4 text-xs text-slate-500">
                        Fichiers: <span class="font-semibold text-slate-800">{{ $c->attachments->count() }}</span>
                    </div>
                </div>
            @empty
                <div class="rounded-3xl border border-black/5 bg-white p-6 text-slate-600">
                    Aucun cours pour le moment.
                </div>
            @endforelse
        </div>

        <div class="mt-6">{{ $courses->links() }}</div>
    </div>
</x-app-layout>
