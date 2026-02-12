<x-admin-layout title="Message">
    <div class="max-w-5xl mx-auto">
        @if(session('success'))
            <div class="mb-5 rounded-2xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-900">
                {{ session('success') }}
            </div>
        @endif

        <div class="flex items-center justify-between mb-6">
            <a href="{{ route('admin.messages.index') }}"
               class="rounded-xl border border-slate-200 bg-white px-4 py-2 text-sm font-semibold text-slate-700 hover:bg-slate-50">
                ← Retour
            </a>

            @if($message->status === 'pending' && $message->approval_required)
                <div class="flex items-center gap-2">
                    <form method="POST" action="{{ route('admin.messages.approve', $message) }}">
                        @csrf
                        <button class="rounded-xl bg-emerald-600 px-4 py-2 text-sm font-semibold text-white hover:bg-emerald-700">
                            Approuver
                        </button>
                    </form>

                    <form method="POST" action="{{ route('admin.messages.reject', $message) }}">
                        @csrf
                        <input type="text" name="reason"
                               class="hidden" value="Refusé par l’administration">
                        <button class="rounded-xl bg-rose-600 px-4 py-2 text-sm font-semibold text-white hover:bg-rose-700">
                            Refuser
                        </button>
                    </form>
                </div>
            @endif
        </div>

        <div class="rounded-2xl border border-slate-200 bg-white p-6">
            <div class="flex items-start justify-between gap-4">
                <div class="min-w-0">
                    <div class="text-2xl font-semibold text-slate-900 truncate">
                        {{ $message->subject ?: '(Sans sujet)' }}
                    </div>
                    <div class="mt-2 text-sm text-slate-600">
                        De :
                        <span class="font-semibold text-slate-900">
                            {{ $message->sender?->name ?? ('Utilisateur #'.$message->sender_id) }}
                        </span>
                        <span class="text-slate-400">•</span>
                        {{ $message->created_at?->format('d/m/Y H:i') }}
                    </div>
                </div>

                <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-semibold
                    {{ match($message->status) {
                        'pending' => 'bg-amber-100 text-amber-700',
                        'approved' => 'bg-emerald-100 text-emerald-700',
                        'rejected' => 'bg-rose-100 text-rose-700',
                        default => 'bg-slate-100 text-slate-700'
                    } }}">
                    {{ strtoupper($message->status) }}
                </span>
            </div>

            @if($message->status === 'rejected')
                <div class="mt-4 rounded-xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-800">
                    <div class="font-semibold">Motif du refus</div>
                    <div class="mt-1">{{ $message->rejection_reason ?? 'Non spécifié' }}</div>
                </div>
            @endif

            <div class="mt-6 flex justify-start">
                <div class="max-w-[90%] rounded-2xl bg-slate-100 text-slate-900 px-4 py-3 text-sm leading-6">
                    {!! nl2br(htmlspecialchars($message->body)) !!}
                </div>
            </div>
        </div>
    </div>
</x-admin-layout>
