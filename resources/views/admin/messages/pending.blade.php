<x-admin-layout title="Messages en attente">
    <div class="max-w-6xl mx-auto">
        @if(session('success'))
            <div class="mb-5 rounded-2xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-900">
                {{ session('success') }}
            </div>
        @endif

        <div class="flex items-center justify-between mb-6">
            <div>
                <h1 class="text-2xl font-semibold text-slate-900">Messages en attente</h1>
                <p class="text-sm text-slate-600">Validez ou refusez les messages soumis.</p>
            </div>
            <a href="{{ route('admin.messages.index') }}"
               class="rounded-xl border border-slate-200 bg-white px-4 py-2 text-sm font-semibold text-slate-700 hover:bg-slate-50">
                ← Retour
            </a>
        </div>

        <div class="rounded-2xl border border-slate-200 bg-white overflow-hidden">
            <div class="overflow-auto">
                <table class="w-full text-sm">
                    <thead class="bg-slate-50 text-xs uppercase tracking-wide text-slate-600">
                        <tr class="border-b border-slate-200">
                            <th class="py-3 px-4 text-left">Expéditeur</th>
                            <th class="py-3 px-4 text-left">Sujet</th>
                            <th class="py-3 px-4 text-left">Date</th>
                            <th class="py-3 px-4 text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse(($pending ?? collect()) as $m)
                            <tr class="border-b border-slate-200">
                                <td class="py-3 px-4 font-semibold text-slate-900">
                                    {{ $m->sender?->name ?? ('Utilisateur #'.$m->sender_id) }}
                                </td>
                                <td class="py-3 px-4">
                                    <div class="font-semibold text-slate-900">{{ $m->subject ?: '(Sans sujet)' }}</div>
                                    <div class="text-xs text-slate-500">
                                        {{ \Illuminate\Support\Str::limit(strip_tags($m->body ?? ''), 90) }}
                                    </div>
                                </td>
                                <td class="py-3 px-4 text-slate-600">
                                    {{ optional($m->created_at)->format('d/m/Y H:i') }}
                                </td>
                                <td class="py-3 px-4">
                                    <div class="flex items-center justify-end gap-2">
                                        <a href="{{ route('admin.messages.show', $m) }}"
                                           class="rounded-xl border border-slate-200 bg-white px-3 py-2 text-xs font-semibold text-slate-700 hover:bg-slate-50">
                                            Voir
                                        </a>

                                        <form method="POST" action="{{ route('admin.messages.approve', $m) }}">
                                            @csrf
                                            <button type="submit"
                                                    class="rounded-xl bg-emerald-600 px-3 py-2 text-xs font-semibold text-white hover:bg-emerald-700">
                                                Approuver
                                            </button>
                                        </form>

                                        <form method="POST" action="{{ route('admin.messages.reject', $m) }}">
                                            @csrf
                                            <input type="hidden" name="reason" value="Refusé par l’administration">
                                            <button type="submit"
                                                    class="rounded-xl bg-rose-600 px-3 py-2 text-xs font-semibold text-white hover:bg-rose-700">
                                                Refuser
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="py-8 px-4 text-slate-600">Aucun message en attente.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="p-4">
                {{ $pending->links() }}
            </div>
        </div>
    </div>
</x-admin-layout>