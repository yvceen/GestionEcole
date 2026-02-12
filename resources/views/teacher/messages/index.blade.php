<x-teacher-layout title="Messagerie (Enseignant)">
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

        <div class="mb-6 flex items-center justify-between">
            <div>
                <h1 class="text-2xl font-semibold text-slate-900">Messagerie</h1>
                <p class="mt-1 text-sm text-slate-600">Vos messages reçus des parents et admins.</p>
            </div>
            <a href="{{ route('teacher.messages.create') }}"
               class="rounded-2xl bg-slate-900 px-6 py-2.5 text-sm font-semibold text-white hover:bg-black transition shadow-sm">
                Nouveau
            </a>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-[380px_1fr] gap-6">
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
                            $badgeClass = match($m->status ?? 'approved') {
                                'pending' => 'bg-amber-100 text-amber-700',
                                'approved' => 'bg-emerald-100 text-emerald-700',
                                'rejected' => 'bg-rose-100 text-rose-700',
                                default => 'bg-slate-100 text-slate-700'
                            };
                        @endphp

                        <a href="{{ route('teacher.messages.index', ['mid' => $m->id]) }}"
                           class="block px-4 py-3 hover:bg-slate-50 transition {{ $isActive ? 'bg-slate-100 border-l-4 border-slate-900' : 'border-l-4 border-transparent' }}">
                            <div class="flex items-start justify-between gap-2 mb-1">
                                <div class="font-semibold text-slate-900 truncate text-sm">{{ $from }}</div>
                                <span class="text-xs font-semibold {{ $badgeClass }} px-2 py-0.5 rounded-full whitespace-nowrap">
                                    {{ strtoupper($m->status ?? 'approved') }}
                                </span>
                            </div>
                            <div class="text-xs text-slate-600 line-clamp-1">{{ $subject }}</div>
                            <div class="text-xs text-slate-500 line-clamp-1 mt-1">{{ $snippet }}</div>
                            <div class="text-xs text-slate-400 mt-2">{{ $m->created_at?->format('d/m/Y H:i') ?? '—' }}</div>
                        </a>
                    @empty
                        <div class="p-6 text-sm text-slate-600 text-center">
                            Aucun message pour le moment.
                        </div>
                    @endforelse
                </div>
            </div>

            <div class="rounded-2xl border border-slate-200 bg-white overflow-hidden flex flex-col">
                @if($selected)
                    @php $from = $selected->sender?->name ?? '—'; @endphp
                    <div class="border-b border-slate-200 bg-slate-50 px-6 py-4">
                        <div class="min-w-0">
                            <h2 class="text-lg font-semibold text-slate-900">{{ $selected->subject ?? '(Sans sujet)' }}</h2>
                            <div class="mt-2 flex items-center gap-3">
                                <div class="text-sm text-slate-600">
                                    De: <span class="font-semibold text-slate-900">{{ $from }}</span>
                                </div>
                                <div class="text-xs text-slate-500">{{ $selected->created_at?->format('d/m/Y H:i') ?? '—' }}</div>
                            </div>
                        </div>
                    </div>

                    <div class="p-6 overflow-auto flex-1">
                        <div class="max-w-[90%] rounded-2xl bg-slate-100 text-slate-900 px-4 py-3 text-sm leading-6">
                            {!! nl2br(htmlspecialchars($selected->body)) !!}
                        </div>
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
</x-teacher-layout>
