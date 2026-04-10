<x-parent-layout title="Message">
    <div class="max-w-4xl mx-auto">
        @if(session('success'))
            <div class="mb-5 rounded-2xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-900">
                ? {{ session('success') }}
            </div>
        @endif

        <div class="mb-6">
            <a href="{{ route('parent.messages.index') }}"
               class="rounded-xl border border-slate-200 bg-white px-4 py-2 text-sm font-semibold text-slate-700 hover:bg-slate-50 transition inline-flex items-center gap-2">
                ? Retour à la messagerie
            </a>
        </div>

        <div class="rounded-2xl border border-slate-200 bg-white overflow-hidden">
            <div class="border-b border-slate-200 bg-slate-50 px-6 py-4">
                <div class="min-w-0 flex-1">
                    <h1 class="text-2xl font-semibold text-slate-900">{{ $message->subject ?: '(Sans sujet)' }}</h1>
                    <div class="mt-3 flex items-center gap-4 text-sm text-slate-600">
                        <div>
                            De: <span class="font-semibold text-slate-900">
                                {{ $message->sender?->name ?? ('Utilisateur #'.$message->sender_id) }}
                            </span>
                        </div>
                        <div class="text-xs text-slate-500">
                            {{ $message->created_at?->format('d/m/Y H:i') ?? '—' }}
                        </div>
                        @if($message->status)
                            <div class="inline-flex items-center gap-1.5 rounded-full px-2.5 py-0.5 text-xs font-semibold
                                {{ $message->status === 'approved' ? 'bg-emerald-100 text-emerald-700' : '' }}
                                {{ $message->status === 'pending' ? 'bg-amber-100 text-amber-700' : '' }}
                                {{ $message->status === 'rejected' ? 'bg-rose-100 text-rose-700' : '' }}">
                                @if($message->status === 'approved')
                                    ? Approuvé
                                @elseif($message->status === 'pending')
                                    ? En attente
                                @elseif($message->status === 'rejected')
                                    ? Refusé
                                @endif
                            </div>
                        @endif
                    </div>
                </div>
            </div>

            <div class="px-6 py-6">
                <div class="max-w-[90%] rounded-2xl bg-slate-100 text-slate-900 px-4 py-3 text-sm leading-6">
                    {!! nl2br(htmlspecialchars($message->body ?? '', ENT_QUOTES, 'UTF-8')) !!}
                </div>
            </div>
        </div>
    </div>
</x-parent-layout>