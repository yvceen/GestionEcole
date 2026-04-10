<x-admin-layout title="Messages en attente">
    <div class="max-w-6xl mx-auto">
        @if(session('success'))
            <div class="mb-5 rounded-2xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-900">
                {{ session('success') }}
            </div>
        @endif

        <div class="flex items-center justify-between mb-6">
            <div>
                <h1 class="text-2xl font-semibold text-slate-900">Validation des messages</h1>
                <p class="mt-1 text-sm text-slate-600">Examinez et approuvez les messages des enseignants.</p>
            </div>
            <a href="{{ route('admin.messages.index') }}"
               class="rounded-2xl border border-slate-200 bg-white px-4 py-2.5 text-sm font-semibold text-slate-700 hover:bg-slate-50 transition">
                ← Retour
            </a>
        </div>

        <div class="grid grid-cols-1 gap-4">
            @forelse(($pending ?? collect()) as $m)
                <div class="rounded-2xl border border-slate-200 bg-white p-5">
                    <div class="flex items-start justify-between gap-4">
                        <div class="min-w-0">
                            <div class="text-sm text-slate-500">Expéditeur</div>
                            <div class="text-lg font-semibold text-slate-900">
                                {{ $m->sender?->name ?? ('Utilisateur #'.$m->sender_id) }}
                            </div>
                            <div class="mt-1 text-sm text-slate-700">
                                {{ $m->subject ?: '(Sans sujet)' }}
                            </div>
                            <div class="mt-2 text-xs text-slate-500">
                                {{ \Illuminate\Support\Str::limit(strip_tags($m->body ?? ''), 140) }}
                            </div>
                        </div>
                        <div class="text-xs text-slate-500 whitespace-nowrap">
                            {{ optional($m->created_at)->format('d/m/Y H:i') }}
                        </div>
                    </div>

                    <div class="mt-4 flex items-center justify-end gap-2">
                        <a href="{{ route('admin.messages.show', $m) }}"
                           class="rounded-xl border border-slate-200 bg-white px-3 py-2 text-xs font-semibold text-slate-700 hover:bg-slate-50">
                            Voir
                        </a>

                        <form method="POST" action="{{ route('admin.messages.approve', $m) }}"
                              onsubmit="return confirm('✅ Êtes-vous sûr d\\'approuver ce message ?');">
                            @csrf
                            <button type="submit"
                                    class="rounded-xl bg-emerald-600 px-3 py-2 text-xs font-semibold text-white hover:bg-emerald-700">
                                Approuver
                            </button>
                        </form>

                        <form method="POST" action="{{ route('admin.messages.reject', $m) }}"
                              onsubmit="return confirm('❌ Êtes-vous sûr de refuser ce message ?');">
                            @csrf
                            <input type="hidden" name="reason" value="Refusé par l’administration">
                            <button type="submit"
                                    class="rounded-xl bg-rose-600 px-3 py-2 text-xs font-semibold text-white hover:bg-rose-700">
                                Refuser
                            </button>
                        </form>
                    </div>
                </div>
            @empty
                <div class="rounded-2xl border border-slate-200 bg-white p-6 text-sm text-slate-600">
                    Aucun message en attente.
                </div>
            @endforelse
        </div>

        <div class="mt-4">
            {{ $pending->links() }}
        </div>
    </div>
</x-admin-layout>
