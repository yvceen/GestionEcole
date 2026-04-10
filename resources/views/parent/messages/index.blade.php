<x-parent-layout title="Messagerie (Parents)">
    @php
        $mid = request('mid');
        $selected = null;
        if(isset($messages) && $mid){
            $selected = $messages->firstWhere('id', (int)$mid);
        }
    @endphp

    <div class="max-w-6xl mx-auto">
        @if(session('success'))
            <div class="mb-5 rounded-2xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-900">
                ✅ {{ session('success') }}
            </div>
        @endif

        <div class="mb-6">
            <h1 class="text-2xl font-semibold text-slate-900">Messagerie</h1>
            <p class="mt-1 text-sm text-slate-600">Messages reçus des enseignants et de l'établissement.</p>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-[380px_1fr] gap-6">
            {{-- Sidebar: Message List --}}
            <div class="rounded-2xl border border-slate-200 bg-white overflow-hidden">
                <div class="border-b border-slate-200 bg-slate-50 px-4 py-3">
                    <div class="text-sm font-semibold text-slate-900">Boîte de réception</div>
                    <div class="text-xs text-slate-500">{{ count($messages ?? []) }} message(s)</div>
                </div>

                <div class="max-h-[70vh] overflow-auto divide-y divide-slate-200">
                    @forelse(($messages ?? collect()) as $m)
                        @php
                            $isActive = ((string)$m->id === (string)$mid);
                            $from = $m->sender?->name ?? '—';
                            $subject = $m->subject ?? '(Sans sujet)';
                            $snippet = \Illuminate\Support\Str::limit(strip_tags($m->body ?? ''), 60);
                        @endphp

                        <a href="{{ route('parent.messages.index', ['mid' => $m->id]) }}"
                           class="block px-4 py-3 hover:bg-slate-50 transition {{ $isActive ? 'bg-slate-100 border-l-4 border-emerald-600' : 'border-l-4 border-transparent' }}">
                            <div class="flex items-start justify-between gap-2 mb-1">
                                <div class="font-semibold text-slate-900 truncate text-sm">{{ $from }}</div>
                                <span class="text-xs font-semibold bg-emerald-100 text-emerald-700 px-2 py-0.5 rounded-full whitespace-nowrap">
                                    ✓ Approuvé
                                </span>
                            </div>
                            <div class="text-xs text-slate-600 line-clamp-1">{{ $subject }}</div>
                            <div class="text-xs text-slate-500 line-clamp-1 mt-1">{{ $snippet }}</div>
                            <div class="text-xs text-slate-400 mt-2">{{ $m->created_at?->format('d/m/Y H:i') ?? '—' }}</div>
                        </a>
                    @empty
                        <div class="p-6 text-sm text-slate-600 text-center">
                            📭 Aucun message pour le moment.
                        </div>
                    @endforelse
                </div>
            </div>

            {{-- Main Content: Message Detail --}}
            <div class="rounded-2xl border border-slate-200 bg-white overflow-hidden flex flex-col">
                @if($selected)
                    @php $from = $selected->sender?->name ?? '—'; @endphp
                    <div class="border-b border-slate-200 bg-slate-50 px-6 py-4">
                        <div class="flex items-start justify-between gap-4">
                            <div class="min-w-0 flex-1">
                                <h2 class="text-lg font-semibold text-slate-900">{{ $selected->subject ?? '(Sans sujet)' }}</h2>
                                <div class="mt-2 flex items-center gap-3">
                                    <div class="text-sm text-slate-600">
                                        De: <span class="font-semibold text-slate-900">{{ $from }}</span>
                                    </div>
                                    <span class="inline-block text-xs font-semibold bg-emerald-100 text-emerald-700 px-2 py-0.5 rounded-full">
                                        ✓ Approuvé
                                    </span>
                                    <div class="text-xs text-slate-500">{{ $selected->created_at?->format('d/m/Y H:i') ?? '—' }}</div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="p-6 overflow-auto flex-1">
                        <div class="max-w-[90%] rounded-2xl bg-slate-100 text-slate-900 px-4 py-3 text-sm leading-6">
                            {!! nl2br(htmlspecialchars($selected->body)) !!}
                        </div>
                    </div>

                    <div class="border-t border-slate-200 bg-slate-50 px-6 py-3 flex gap-2">
                        <a href="{{ route('parent.messages.index') }}"
                           class="rounded-xl border border-slate-200 bg-white px-4 py-2 text-sm font-semibold text-slate-700 hover:bg-slate-50 transition">
                            ← Retour
                        </a>
                    </div>
                @else
                    <div class="flex flex-col items-center justify-center h-full min-h-[50vh] text-slate-500 p-6">
                        <div class="text-5xl mb-3">💬</div>
                        <p class="text-center">Sélectionnez un message pour le lire.</p>
                    </div>
                @endif
            </div>
        </div>
    </div>
</x-parent-layout>
