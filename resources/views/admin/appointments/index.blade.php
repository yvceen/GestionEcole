<x-admin-layout title="Rendez-vous">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 py-6 space-y-6">
        <div class="rounded-[28px] border border-white/15 bg-white/10 backdrop-blur-xl p-5 shadow-sm">
            <div class="flex flex-col gap-4 lg:flex-row lg:items-end lg:justify-between">
                <div>
                    <h1 class="text-2xl sm:text-3xl font-semibold tracking-tight text-white">Rendez-vous</h1>
                    <p class="mt-1 text-sm text-white/75">Gestion des demandes parents: tri, filtres, approbation et rejet.</p>
                </div>

                <form method="GET" class="flex w-full flex-col gap-3 sm:w-auto sm:flex-row">
                    <input
                        name="q"
                        value="{{ $q ?? '' }}"
                        placeholder="Rechercher parent / telephone / titre..."
                        class="w-full sm:w-80 rounded-2xl border border-white/15 bg-white/10 px-4 py-2.5 text-sm text-white placeholder:text-white/55 focus:outline-none focus:ring-2 focus:ring-white/25"
                    >
                    <select
                        name="status"
                        class="rounded-2xl border border-white/15 bg-white/10 px-4 py-2.5 text-sm text-white focus:outline-none focus:ring-2 focus:ring-white/25"
                    >
                        <option value="all" @selected(($statusFilter ?? 'all') === 'all')>All</option>
                        <option value="pending" @selected(($statusFilter ?? 'all') === 'pending')>Pending</option>
                        <option value="approved" @selected(($statusFilter ?? 'all') === 'approved')>Approved</option>
                        <option value="rejected" @selected(($statusFilter ?? 'all') === 'rejected')>Rejected</option>
                    </select>
                    <button class="rounded-2xl bg-white/95 px-4 py-2.5 text-sm font-semibold text-slate-900 hover:bg-white">
                        Filtrer
                    </button>
                </form>
            </div>

            <div class="mt-4 grid grid-cols-1 gap-3 sm:grid-cols-2 xl:grid-cols-4">
                <div class="rounded-2xl border border-amber-200/25 bg-amber-500/10 px-4 py-3">
                    <p class="text-xs uppercase tracking-wide text-amber-100/80">Pending</p>
                    <p class="mt-1 text-2xl font-semibold text-amber-50">{{ $stats['pending'] ?? 0 }}</p>
                </div>
                <div class="rounded-2xl border border-emerald-200/25 bg-emerald-500/10 px-4 py-3">
                    <p class="text-xs uppercase tracking-wide text-emerald-100/80">Approved</p>
                    <p class="mt-1 text-2xl font-semibold text-emerald-50">{{ $stats['approved'] ?? 0 }}</p>
                </div>
                <div class="rounded-2xl border border-rose-200/25 bg-rose-500/10 px-4 py-3">
                    <p class="text-xs uppercase tracking-wide text-rose-100/80">Rejected</p>
                    <p class="mt-1 text-2xl font-semibold text-rose-50">{{ $stats['rejected'] ?? 0 }}</p>
                </div>
                <div class="rounded-2xl border border-cyan-200/25 bg-cyan-500/10 px-4 py-3">
                    <p class="text-xs uppercase tracking-wide text-cyan-100/80">Total this week</p>
                    <p class="mt-1 text-2xl font-semibold text-cyan-50">{{ $stats['this_week'] ?? 0 }}</p>
                </div>
            </div>
        </div>

        @if(session('success'))
            <div class="rounded-2xl border border-emerald-300/30 bg-emerald-500/15 px-4 py-3 text-sm text-emerald-100">
                {{ session('success') }}
            </div>
        @endif

        <div class="rounded-[28px] border border-white/15 bg-white/10 backdrop-blur-xl p-4 shadow-sm">
            <div class="overflow-x-auto">
                <table class="min-w-full text-sm">
                    <thead>
                        <tr class="text-left text-xs uppercase tracking-wider text-white/65">
                            <th class="py-3 px-3">Parent</th>
                            <th class="py-3 px-3">Title</th>
                            <th class="py-3 px-3">Scheduled date/time</th>
                            <th class="py-3 px-3">Status</th>
                            <th class="py-3 px-3">Created at</th>
                            <th class="py-3 px-3 text-right">Actions</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-white/10">
                        @forelse($items as $item)
                            @php
                                $status = $item->normalized_status ?? 'pending';
                                $scheduled = $item->scheduled_for;
                                $badgeClasses = match($status) {
                                    'approved' => 'border-emerald-300/35 bg-emerald-500/15 text-emerald-100',
                                    'rejected' => 'border-rose-300/35 bg-rose-500/15 text-rose-100',
                                    default => 'border-amber-300/35 bg-amber-500/15 text-amber-100',
                                };
                            @endphp
                            <tr class="text-white/95 align-top">
                                <td class="px-3 py-3">
                                    <p class="font-semibold">
                                        {{ optional($item->parentUser)->name ?? $item->parent_name ?? 'Parent inconnu' }}
                                    </p>
                                    <div class="mt-1 flex items-center gap-2">
                                        <span class="text-xs text-white/70">{{ $item->parent_phone ?: '-' }}</span>
                                        @if($item->parent_phone)
                                            <button
                                                type="button"
                                                class="rounded-lg border border-white/15 bg-white/10 px-2 py-0.5 text-[11px] font-semibold text-white/90 hover:bg-white/15"
                                                onclick="navigator.clipboard && navigator.clipboard.writeText('{{ $item->parent_phone }}')"
                                            >
                                                Copy phone
                                            </button>
                                        @endif
                                    </div>
                                </td>

                                <td class="px-3 py-3">
                                    <p class="font-semibold">{{ $item->title }}</p>
                                    @if($item->message)
                                        <p class="mt-1 max-w-md text-xs text-white/70 line-clamp-2">{{ $item->message }}</p>
                                    @endif
                                </td>

                                <td class="px-3 py-3 text-white/85">
                                    {{ $scheduled ? $scheduled->format('d/m/Y H:i') : '-' }}
                                </td>

                                <td class="px-3 py-3">
                                    <span class="inline-flex items-center rounded-xl border px-2.5 py-1 text-xs font-semibold {{ $badgeClasses }}">
                                        {{ strtoupper($status) }}
                                    </span>
                                </td>

                                <td class="px-3 py-3 text-white/75">
                                    {{ optional($item->created_at)->format('d/m/Y H:i') }}
                                </td>

                                <td class="px-3 py-3">
                                    <div class="flex justify-end flex-wrap gap-2">
                                        <a
                                            href="{{ route('admin.appointments.show', $item) }}"
                                            class="rounded-xl border border-white/15 bg-white/10 px-3 py-1.5 text-xs font-semibold text-white hover:bg-white/15"
                                        >
                                            View
                                        </a>

                                        @if(Route::has('admin.users.edit') && $item->parentUser)
                                            <a
                                                href="{{ route('admin.users.edit', $item->parentUser) }}"
                                                class="rounded-xl border border-white/15 bg-white/10 px-3 py-1.5 text-xs font-semibold text-white hover:bg-white/15"
                                            >
                                                Parent profile
                                            </a>
                                        @endif

                                        @if($status === 'pending')
                                            <form method="POST" action="{{ route('admin.appointments.approve', $item) }}">
                                                @csrf
                                                <button
                                                    type="submit"
                                                    class="rounded-xl border border-emerald-300/35 bg-emerald-500/15 px-3 py-1.5 text-xs font-semibold text-emerald-100 hover:bg-emerald-500/25"
                                                >
                                                    Approve
                                                </button>
                                            </form>

                                            <form method="POST" action="{{ route('admin.appointments.reject', $item) }}">
                                                @csrf
                                                <button
                                                    type="submit"
                                                    class="rounded-xl border border-rose-300/35 bg-rose-500/15 px-3 py-1.5 text-xs font-semibold text-rose-100 hover:bg-rose-500/25"
                                                >
                                                    Reject
                                                </button>
                                            </form>
                                        @elseif($status === 'approved')
                                            <span class="rounded-xl border border-emerald-300/35 bg-emerald-500/15 px-3 py-1.5 text-xs font-semibold text-emerald-100">
                                                Approved
                                            </span>
                                        @else
                                            <span class="rounded-xl border border-rose-300/35 bg-rose-500/15 px-3 py-1.5 text-xs font-semibold text-rose-100">
                                                Rejected
                                            </span>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="py-10 text-center">
                                    <p class="text-sm font-semibold text-white/80">Aucun rendez-vous pour ce filtre.</p>
                                    <p class="mt-1 text-xs text-white/60">Essayez une recherche plus large ou revenez sur "All".</p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div>
            {{ $items->links() }}
        </div>
    </div>
</x-admin-layout>

