{{-- resources/views/teacher/messages/index.blade.php --}}
<x-teacher-layout title="Messagerie (Enseignant)">
    @php
        // Expected:
        // $messages = inbox threads/messages for this teacher (approved + direct)
        $mid = request('mid');
        $selected = null;
        if(isset($messages) && $mid){
            $selected = $messages->firstWhere('id', (int)$mid);
        }
    @endphp

    <div class="grid grid-cols-1 lg:grid-cols-[320px_1fr] gap-6">
        {{-- List --}}
        <div class="rounded-[28px] border border-black/5 bg-white/70 backdrop-blur-2xl overflow-hidden shadow-[0_22px_60px_-40px_rgba(0,0,0,.45)]">
            <div class="p-4 border-b border-black/5 flex items-center justify-between">
                <div>
                    <div class="text-sm font-semibold text-slate-900">📥 Messages</div>
                    <div class="text-xs text-slate-500">Inbox enseignant</div>
                </div>
                <a href="{{ route('teacher.messages.create') }}"
                   class="rounded-2xl bg-slate-900 px-4 py-2 text-sm font-semibold text-white hover:bg-black transition">
                    Nouveau
                </a>
            </div>

            <div class="max-h-[72vh] overflow-auto">
                @forelse(($messages ?? collect()) as $m)
                    @php
                        $isActive = ((string)$m->id === (string)$mid);
                        $from = $m->sender->name ?? $m->sender_name ?? '—';
                        $subject = $m->subject ?? '(Sans sujet)';
                        $snippet = \Illuminate\Support\Str::limit(strip_tags($m->body ?? ''), 90);
                        $status = $m->status ?? null; // pending/approved/rejected/sent
                    @endphp

                    <a href="{{ route('teacher.messages.index', ['mid'=>$m->id]) }}"
                       class="block border-b border-black/5 px-4 py-3 transition {{ $isActive ? 'bg-slate-900 text-white' : 'hover:bg-white' }}">
                        <div class="flex items-start justify-between gap-3">
                            <div class="min-w-0">
                                <div class="flex items-center gap-2">
                                    <div class="truncate text-sm font-semibold {{ $isActive ? 'text-white' : 'text-slate-900' }}">
                                        {{ $from }}
                                    </div>
                                    @if($status)
                                        <span class="rounded-full px-2 py-0.5 text-[11px] font-semibold
                                            {{ $isActive ? 'bg-white/15 text-white' : 'bg-slate-900/5 text-slate-700' }}">
                                            {{ strtoupper($status) }}
                                        </span>
                                    @endif
                                </div>
                                <div class="truncate text-sm {{ $isActive ? 'text-white/90' : 'text-slate-800' }}">{{ $subject }}</div>
                                <div class="truncate text-xs {{ $isActive ? 'text-white/70' : 'text-slate-500' }}">{{ $snippet }}</div>
                            </div>
                            <div class="text-xs {{ $isActive ? 'text-white/70' : 'text-slate-500' }}">
                                {{ optional($m->created_at)->format('d/m H:i') }}
                            </div>
                        </div>
                    </a>
                @empty
                    <div class="p-6 text-sm text-slate-600">📭 Aucun message.</div>
                @endforelse
            </div>
        </div>

        {{-- Read --}}
        <div class="rounded-[28px] border border-black/5 bg-white/70 backdrop-blur-2xl p-6 shadow-[0_22px_60px_-40px_rgba(0,0,0,.45)]">
            @if($selected)
                @php $from = $selected->sender->name ?? $selected->sender_name ?? '—'; @endphp
                <div class="flex items-start justify-between gap-4">
                    <div class="min-w-0">
                        <div class="text-lg font-semibold text-slate-900 truncate">{{ $selected->subject ?? '(Sans sujet)' }}</div>
                        <div class="mt-1 text-sm text-slate-600">De: <span class="font-semibold text-slate-900">{{ $from }}</span></div>
                        <div class="text-xs text-slate-500">{{ optional($selected->created_at)->format('d/m/Y H:i') }}</div>
                    </div>
                    <a href="{{ route('teacher.messages.create', ['reply_to'=>$selected->id]) }}"
                       class="rounded-2xl border border-black/10 bg-white/70 px-4 py-2 text-sm font-semibold hover:bg-white">
                        ↩ Répondre
                    </a>
                </div>

                <div class="my-4 h-px bg-black/5"></div>

                <div class="prose prose-slate max-w-none text-sm">
                    {!! nl2br(e($selected->body ?? '')) !!}
                </div>
            @else
                <div class="h-full grid place-items-center text-center p-10">
                    <div>
                        <div class="text-xl font-semibold text-slate-900">✉️ Messagerie</div>
                        <div class="mt-2 text-sm text-slate-600">اختار message من اللائحة باش تقراه هنا.</div>
                    </div>
                </div>
            @endif
        </div>
    </div>
</x-teacher-layout>