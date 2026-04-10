<x-admin-layout title="Detail devoir">
    @php
        $normalized = $homework->normalized_status ?? 'pending';
        $badge = match($normalized) {
            'approved' => 'border-emerald-200 bg-emerald-50 text-emerald-700',
            'rejected' => 'border-rose-200 bg-rose-50 text-rose-700',
            default => 'border-amber-200 bg-amber-50 text-amber-700',
        };
    @endphp

    <section class="rounded-2xl border border-slate-200 bg-white p-6">
        <div class="flex flex-wrap items-start justify-between gap-3">
            <div>
                <h1 class="text-xl font-semibold text-slate-900">{{ $homework->title }}</h1>
                <p class="mt-1 text-sm text-slate-500">Classe: {{ $homework->classroom?->name ?? '-' }}</p>
            </div>
            <span class="inline-flex rounded-xl border px-3 py-1 text-xs font-semibold {{ $badge }}">{{ strtoupper($normalized) }}</span>
        </div>

        <dl class="mt-5 grid gap-4 text-sm text-slate-700 sm:grid-cols-2">
            <div>
                <dt class="text-xs uppercase tracking-wide text-slate-500">Enseignant</dt>
                <dd class="mt-1 font-medium">{{ $homework->teacher?->name ?? '-' }}</dd>
            </div>
            <div>
                <dt class="text-xs uppercase tracking-wide text-slate-500">Echeance</dt>
                <dd class="mt-1 font-medium">{{ optional($homework->due_at)->format('Y-m-d H:i') ?? '-' }}</dd>
            </div>
            <div>
                <dt class="text-xs uppercase tracking-wide text-slate-500">Cree le</dt>
                <dd class="mt-1 font-medium">{{ optional($homework->created_at)->format('Y-m-d H:i') ?? '-' }}</dd>
            </div>
            <div>
                <dt class="text-xs uppercase tracking-wide text-slate-500">Approuve le</dt>
                <dd class="mt-1 font-medium">{{ optional($homework->approved_at)->format('Y-m-d H:i') ?? '-' }}</dd>
            </div>
            <div>
                <dt class="text-xs uppercase tracking-wide text-slate-500">Rejete le</dt>
                <dd class="mt-1 font-medium">{{ optional($homework->rejected_at)->format('Y-m-d H:i') ?? '-' }}</dd>
            </div>
        </dl>

        @if($homework->description)
            <div class="mt-6 rounded-xl border border-slate-200 bg-slate-50 p-4 text-sm text-slate-700 whitespace-pre-line">{{ $homework->description }}</div>
        @endif

        @if($homework->attachments->count())
            <div class="mt-6">
                <h2 class="text-sm font-semibold text-slate-900">Pieces jointes</h2>
                <ul class="mt-2 space-y-2 text-sm">
                    @foreach($homework->attachments as $attachment)
                        <li class="flex items-center justify-between gap-3 rounded-lg border border-slate-200 px-3 py-2 text-slate-700">
                            <span>{{ $attachment->original_name }} <span class="text-xs text-slate-500">({{ number_format(((int) $attachment->size) / 1024, 1) }} KB)</span></span>
                            <a href="{{ asset('storage/'.$attachment->path) }}" target="_blank" class="rounded-lg border border-slate-200 px-2 py-1 text-xs font-semibold text-slate-700 hover:bg-slate-50">Download</a>
                        </li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="mt-6 flex flex-wrap gap-2">
            <a href="{{ route('admin.homeworks.index') }}" class="rounded-xl border border-slate-200 px-4 py-2 text-sm font-semibold text-slate-700 hover:bg-slate-50">Retour</a>
            @if($normalized === 'pending')
                <form method="POST" action="{{ route('admin.homeworks.approve', $homework) }}">
                    @csrf
                    <button class="rounded-xl bg-emerald-600 px-4 py-2 text-sm font-semibold text-white hover:bg-emerald-700">Approve</button>
                </form>
                <form method="POST" action="{{ route('admin.homeworks.reject', $homework) }}">
                    @csrf
                    <button class="rounded-xl bg-rose-600 px-4 py-2 text-sm font-semibold text-white hover:bg-rose-700">Reject</button>
                </form>
            @endif
        </div>
    </section>
</x-admin-layout>
