<x-admin-layout title="Detail rendez-vous">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 py-6 space-y-4">
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-2xl font-semibold text-white">Detail de la demande</h1>
                <p class="mt-1 text-sm text-white/70">Lecture complete du rendez-vous parent.</p>
            </div>
            <a
                href="{{ route('admin.appointments.index') }}"
                class="rounded-2xl border border-white/15 bg-white/10 px-4 py-2 text-sm font-semibold text-white hover:bg-white/15"
            >
                Retour liste
            </a>
        </div>

        @php
            $status = $appointment->normalized_status ?? 'pending';
            $badgeClasses = match($status) {
                'approved' => 'border-emerald-300/35 bg-emerald-500/15 text-emerald-100',
                'rejected' => 'border-rose-300/35 bg-rose-500/15 text-rose-100',
                default => 'border-amber-300/35 bg-amber-500/15 text-amber-100',
            };
        @endphp

        <div class="rounded-[28px] border border-white/15 bg-white/10 backdrop-blur-xl p-6 shadow-sm text-white/90">
            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                <div>
                    <p class="text-xs uppercase tracking-wide text-white/60">Parent</p>
                    <p class="mt-1 font-semibold">{{ optional($appointment->parentUser)->name ?? $appointment->parent_name ?? 'Parent inconnu' }}</p>
                </div>
                <div>
                    <p class="text-xs uppercase tracking-wide text-white/60">Phone</p>
                    <p class="mt-1">{{ $appointment->parent_phone ?: '-' }}</p>
                </div>
                <div>
                    <p class="text-xs uppercase tracking-wide text-white/60">Scheduled</p>
                    <p class="mt-1">{{ optional($appointment->scheduled_for)->format('d/m/Y H:i') ?? '-' }}</p>
                </div>
                <div>
                    <p class="text-xs uppercase tracking-wide text-white/60">Status</p>
                    <span class="mt-1 inline-flex items-center rounded-xl border px-2.5 py-1 text-xs font-semibold {{ $badgeClasses }}">
                        {{ strtoupper($status) }}
                    </span>
                </div>
                <div class="sm:col-span-2">
                    <p class="text-xs uppercase tracking-wide text-white/60">Title</p>
                    <p class="mt-1 font-semibold">{{ $appointment->title }}</p>
                </div>
                <div class="sm:col-span-2">
                    <p class="text-xs uppercase tracking-wide text-white/60">Message</p>
                    <p class="mt-1 whitespace-pre-line">{{ $appointment->message ?: '-' }}</p>
                </div>
            </div>
        </div>
    </div>
</x-admin-layout>

