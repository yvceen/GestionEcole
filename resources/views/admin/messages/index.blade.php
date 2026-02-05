<x-admin-layout title="Messagerie">
    @php
        $mid = request('mid');
        $selected = null;
        if(isset($messages) && $mid){
            $selected = $messages->firstWhere('id', (int)$mid);
        }

        $isSent = (($folder ?? 'inbox') === 'sent');
    @endphp

    <div class="max-w-7xl mx-auto">
        @if(session('success'))
            <div class="mb-5 rounded-2xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-900">
                {{ session('success') }}
            </div>
        @endif

        <div class="grid grid-cols-1 lg:grid-cols-[280px_380px_1fr] gap-6">
            {{-- Sidebar --}}
            <aside class="rounded-2xl border border-slate-200 bg-white p-4">
                <a href="{{ route('admin.messages.create') }}"
                   class="w-full inline-flex items-center justify-center rounded-xl bg-slate-900 px-4 py-3 text-sm font-semibold text-white hover:bg-black">
                    Nouveau message
                </a>

                <div class="mt-4 space-y-2">
                    <a href="{{ route('admin.messages.index') }}"
                       class="flex items-center justify-between rounded-xl border border-slate-200 px-4 py-3 text-sm font-semibold hover:bg-slate-50 {{ !$isSent ? 'bg-slate-50' : 'bg-white' }}">
                        <span>Boîte de réception</span>
                        <span class="text-xs text-slate-600">{{ $counts['inbox'] ?? 0 }}</span>
                    </a>

                    <a href="{{ route('admin.messages.pending') }}"
                       class="flex items-center justify-between rounded-xl border border-slate-200 px-4 py-3 text-sm font-semibold hover:bg-slate-50">
                        <span>En attente</span>
                        <span class="text-xs text-slate-600">{{ $counts['pending'] ?? 0 }}</span>
                    </a>

                    <a href="{{ route('admin.messages.index', ['folder' => 'sent']) }}"
                       class="flex items-center justify-between rounded-xl border border-slate-200 px-4 py-3 text-sm font-semibold hover:bg-slate-50 {{ $isSent ? 'bg-slate-50' : 'bg-white' }}">
                        <span>Envoyés</span>
                        <span class="text-xs text-slate-600">{{ $counts['sent'] ?? 0 }}</span>
                    </a>
                </div>

                <div class="mt-5 rounded-xl border border-slate-200 bg-slate-50 p-4 text-xs text-slate-600">
                    Astuce : les messages des enseignants vers les parents peuvent être soumis à validation.
                </div>
            </aside>

            {{-- List --}}
            <section class="rounded-2xl border border-slate-200 bg-white overflow-hidden">
                <div class="p-4 border-b border-slate-200 flex items-center justify-between gap-3">
                    <div class="min-w-0">
                        <div class="text-sm font-semibold text-slate-900">
                            {{ $isSent ? 'Messages envoyés' : 'Boîte de réception' }}
                        </div>
                        <div class="text-xs text-slate-500">Sélectionnez un message pour l’ouvrir.</div>
                    </div>

                    <form method="GET" class="flex items-center gap-2">
                        @if($isSent)
                            <input type="hidden" name="folder" value="sent">
                        @endif
                        <input name="q" value="{{ request('q') }}"
                               class="w-44 rounded-xl border border-slate-200 bg-white px-3 py-2 text-sm outline-none focus:ring-2 focus:ring-slate-900/10"
                               placeholder="Rechercher...">
                        <button class="rounded-xl border border-slate-200 bg-white px-3 py-2 text-sm font-semibold hover:bg-slate-50">
                            OK
                        </button>
                    </form>
                </div>

                <div class="max-h-[70vh] overflow-auto">
                    @forelse(($messages ?? collect()) as $m)
                        @php
                            $active = ((string)$m->id === (string)$mid);
                            $senderName = $m->sender?->name ?? ('Utilisateur #'.$m->sender_id);
                            $subject = $m->subject ?: '(Sans sujet)';
                            $snippet = \Illuminate\Support\Str::limit(strip_tags($m->body ?? ''), 90);
                            $status = strtoupper($m->status ?? '');
                        @endphp

                        <a href="{{ route('admin.messages.index', array_filter([
                                'folder' => $isSent ? 'sent' : null,
                                'mid' => $m->id,
                                'q' => request('q')
                            ])) }}"
                           class="block border-b border-slate-200 px-4 py-3 hover:bg-slate-50 {{ $active ? 'bg-slate-900 text-white hover:bg-slate-900' : '' }}">
                            <div class="flex items-start justify-between gap-3">
                                <div class="min-w-0">
                                    <div class="flex items-center gap-2">
                                        <div class="truncate text-sm font-semibold {{ $active ? 'text-white' : 'text-slate-900' }}">
                                            {{ $isSent ? 'Moi' : $senderName }}
                                        </div>
                                        <span class="rounded-full px-2 py-0.5 text-[11px] font-semibold
                                            {{ $active ? 'bg-white/15 text-white' : 'bg-slate-100 text-slate-700' }}">
                                            {{ $status }}
                                        </span>
                                    </div>

                                    <div class="truncate text-sm {{ $active ? 'text-white/90' : 'text-slate-800' }}">
                                        {{ $subject }}
                                    </div>

                                    <div class="truncate text-xs {{ $active ? 'text-white/70' : 'text-slate-500' }}">
                                        {{ $snippet }}
                                    </div>
                                </div>

                                <div class="text-xs {{ $active ? 'text-white/70' : 'text-slate-500' }}">
                                    {{ optional($m->created_at)->format('d/m H:i') }}
                                </div>
                            </div>
                        </a>
                    @empty
                        <div class="p-6 text-sm text-slate-600">Aucun message.</div>
                    @endforelse
                </div>

                <div class="p-4 border-t border-slate-200">
                    {{ $messages->links() }}
                </div>
            </section>

            {{-- Reader --}}
            <section class="rounded-2xl border border-slate-200 bg-white p-5">
                @if($selected)
                    @php
                        $senderName = $selected->sender?->name ?? ('Utilisateur #'.$selected->sender_id);
                        $subject = $selected->subject ?: '(Sans sujet)';
                    @endphp

                    <div class="flex items-start justify-between gap-4">
                        <div class="min-w-0">
                            <div class="text-xl font-semibold text-slate-900 truncate">{{ $subject }}</div>
                            <div class="mt-1 text-sm text-slate-600">
                                {{ $isSent ? 'À: ' : 'De: ' }}
                                <span class="font-semibold text-slate-900">
                                    {{ $isSent ? 'Destinataire(s)' : $senderName }}
                                </span>
                            </div>
                            <div class="text-xs text-slate-500">
                                {{ optional($selected->created_at)->format('d/m/Y H:i') }} • Statut : {{ $selected->status }}
                            </div>
                        </div>

                        <a href="{{ route('admin.messages.show', $selected) }}"
                           class="rounded-xl border border-slate-200 bg-white px-4 py-2 text-sm font-semibold text-slate-700 hover:bg-slate-50">
                            Ouvrir
                        </a>
                    </div>

                    <div class="my-4 h-px bg-slate-200"></div>

                    <div class="whitespace-pre-wrap text-sm text-slate-800 leading-7">
                        {{ $selected->body }}
                    </div>
                @else
                    <div class="h-full grid place-items-center text-center py-10">
                        <div>
                            <div class="text-lg font-semibold text-slate-900">Messagerie</div>
                            <div class="mt-2 text-sm text-slate-600">Sélectionnez un message pour l’afficher ici.</div>
                        </div>
                    </div>
                @endif
            </section>
        </div>
    </div>
</x-admin-layout>