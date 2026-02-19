<x-admin-layout title="Devoirs">
    <section class="grid gap-3 sm:grid-cols-2 lg:grid-cols-4">
        <article class="rounded-2xl border border-amber-100 bg-amber-50/70 p-4">
            <p class="text-xs font-semibold uppercase tracking-wide text-amber-700">Pending</p>
            <p class="mt-2 text-2xl font-bold text-amber-900">{{ $stats['pending'] ?? 0 }}</p>
        </article>
        <article class="rounded-2xl border border-emerald-100 bg-emerald-50/70 p-4">
            <p class="text-xs font-semibold uppercase tracking-wide text-emerald-700">Approved</p>
            <p class="mt-2 text-2xl font-bold text-emerald-900">{{ $stats['approved'] ?? 0 }}</p>
        </article>
        <article class="rounded-2xl border border-rose-100 bg-rose-50/70 p-4">
            <p class="text-xs font-semibold uppercase tracking-wide text-rose-700">Rejected</p>
            <p class="mt-2 text-2xl font-bold text-rose-900">{{ $stats['rejected'] ?? 0 }}</p>
        </article>
        <article class="rounded-2xl border border-slate-200 bg-slate-50/80 p-4">
            <p class="text-xs font-semibold uppercase tracking-wide text-slate-600">Cette semaine</p>
            <p class="mt-2 text-2xl font-bold text-slate-900">{{ $stats['this_week'] ?? 0 }}</p>
        </article>
    </section>

    <section class="mt-4 rounded-2xl border border-slate-200/80 bg-white/80 p-4 backdrop-blur">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <div>
                <h1 class="text-2xl font-semibold text-slate-900">Validation des devoirs</h1>
                <p class="mt-1 text-sm text-slate-500">Demandes enseignant avec validation admin.</p>
            </div>
            <a href="{{ route('admin.homeworks.create') }}" class="rounded-xl bg-slate-900 px-4 py-2 text-sm font-semibold text-white hover:bg-black">
                Nouveau devoir
            </a>
        </div>

        <form method="GET" class="mt-4 grid gap-3 md:grid-cols-5">
            <input name="q" value="{{ $q }}" placeholder="Rechercher (titre / classe / enseignant)" class="w-full rounded-xl border-black/10">
            <select name="status" class="w-full rounded-xl border-black/10">
                <option value="all" @selected(($statusFilter ?? 'all') === 'all')>Tous les statuts</option>
                <option value="pending" @selected(($statusFilter ?? 'all') === 'pending')>Pending</option>
                <option value="approved" @selected(($statusFilter ?? 'all') === 'approved')>Approved</option>
                <option value="rejected" @selected(($statusFilter ?? 'all') === 'rejected')>Rejected</option>
            </select>
            <select name="classroom_id" class="w-full rounded-xl border-black/10">
                <option value="">Toutes les classes</option>
                @foreach(($classrooms ?? collect()) as $classroom)
                    <option value="{{ $classroom->id }}" @selected(((int) ($classroomId ?? 0)) === (int) $classroom->id)>{{ $classroom->name }}</option>
                @endforeach
            </select>
            <input type="date" name="date" value="{{ $dateFilter ?? '' }}" class="w-full rounded-xl border-black/10">
            <div class="flex gap-2">
                <button class="rounded-xl bg-slate-900 px-4 py-2 text-sm font-semibold text-white hover:bg-black">Filtrer</button>
                <a href="{{ route('admin.homeworks.index') }}" class="rounded-xl border border-slate-200 px-4 py-2 text-sm font-semibold text-slate-700 hover:bg-slate-50">Reset</a>
            </div>
        </form>
    </section>

    <section class="mt-5 overflow-hidden rounded-2xl border border-slate-200/80 bg-white/90 shadow-sm">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-200 text-sm">
                <thead class="bg-slate-50/90 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">
                    <tr>
                        <th class="px-4 py-3">Classe</th>
                        <th class="px-4 py-3">Titre</th>
                        <th class="px-4 py-3">Enseignant</th>
                        <th class="px-4 py-3">Echeance</th>
                        <th class="px-4 py-3">Pieces jointes</th>
                        <th class="px-4 py-3">Statut</th>
                        <th class="px-4 py-3">Cree le</th>
                        <th class="px-4 py-3 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($homeworks as $hw)
                        @php
                            $normalized = $hw->normalized_status ?? 'pending';
                            $badge = match($normalized) {
                                'approved' => 'border-emerald-200 bg-emerald-50 text-emerald-700',
                                'rejected' => 'border-rose-200 bg-rose-50 text-rose-700',
                                default => 'border-amber-200 bg-amber-50 text-amber-700',
                            };
                        @endphp
                        <tr class="hover:bg-slate-50/60">
                            <td class="px-4 py-3 font-medium text-slate-700">{{ $hw->classroom?->name ?? '-' }}</td>
                            <td class="px-4 py-3 text-slate-900">{{ $hw->title }}</td>
                            <td class="px-4 py-3 text-slate-600">{{ $hw->teacher?->name ?? '-' }}</td>
                            <td class="px-4 py-3 text-slate-600">{{ optional($hw->due_at)->format('Y-m-d H:i') ?? '-' }}</td>
                            <td class="px-4 py-3 text-slate-600">{{ (int) ($hw->attachments_count ?? 0) }}</td>
                            <td class="px-4 py-3">
                                <span class="inline-flex rounded-xl border px-2 py-1 text-xs font-semibold {{ $badge }}">{{ strtoupper($normalized) }}</span>
                            </td>
                            <td class="px-4 py-3 text-slate-500">{{ optional($hw->created_at)->format('Y-m-d H:i') }}</td>
                            <td class="px-4 py-3">
                                <div class="flex justify-end gap-2">
                                    <a href="{{ route('admin.homeworks.show', $hw) }}" class="rounded-lg border border-slate-200 px-2 py-1 text-xs font-semibold text-slate-700 hover:bg-slate-50">View</a>
                                    @if($normalized === 'pending')
                                        <form method="POST" action="{{ route('admin.homeworks.approve', $hw) }}">
                                            @csrf
                                            <button class="rounded-lg bg-emerald-600 px-2 py-1 text-xs font-semibold text-white hover:bg-emerald-700">Approve</button>
                                        </form>
                                        <form method="POST" action="{{ route('admin.homeworks.reject', $hw) }}">
                                            @csrf
                                            <button class="rounded-lg bg-rose-600 px-2 py-1 text-xs font-semibold text-white hover:bg-rose-700">Reject</button>
                                        </form>
                                    @elseif($normalized === 'approved')
                                        <span class="rounded-lg bg-emerald-100 px-2 py-1 text-xs font-semibold text-emerald-700">Approved</span>
                                    @else
                                        <span class="rounded-lg bg-rose-100 px-2 py-1 text-xs font-semibold text-rose-700">Rejected</span>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="px-4 py-10 text-center text-sm text-slate-500">
                                Aucun devoir pour ce filtre.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>

    <div class="mt-6">{{ $homeworks->links() }}</div>
</x-admin-layout>
