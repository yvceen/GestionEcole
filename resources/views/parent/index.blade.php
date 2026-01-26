<x-admin-layout title="Parents">
    <div class="flex items-start justify-between gap-4">
        <div>
            <h1 class="text-2xl font-semibold tracking-tight text-slate-900">Parents</h1>
            <p class="mt-1 text-sm text-slate-500">Rechercher un parent et gérer les tarifs de ses enfants.</p>
        </div>
    </div>

    @if(session('success'))
        <div class="mt-6 rounded-3xl border border-white/60 bg-white/70 backdrop-blur-2xl p-4 text-slate-900 shadow-sm">
            {{ session('success') }}
        </div>
    @endif

    <div class="mt-6 rounded-[28px] border border-white/60 bg-white/70 backdrop-blur-2xl p-5 shadow-[0_20px_40px_-20px_rgba(0,0,0,0.25)]">
        <form method="GET" class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
            <div class="relative w-full sm:w-[420px]">
                <span class="pointer-events-none absolute inset-y-0 left-3 flex items-center text-slate-400">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <circle cx="11" cy="11" r="7"></circle>
                        <path d="M21 21l-4.3-4.3"></path>
                    </svg>
                </span>
                <input name="q" value="{{ $q }}"
                    placeholder="Rechercher (nom ou email)…"
                    class="w-full rounded-2xl border border-black/10 bg-white/80 pl-10 pr-4 py-2.5 text-sm
                           shadow-sm focus:outline-none focus:ring-4 focus:ring-black/10" />
            </div>

            <div class="flex items-center gap-2">
                <button class="rounded-2xl bg-black px-4 py-2 text-sm font-semibold text-white hover:bg-slate-900 transition">
                    Rechercher
                </button>
                <a href="{{ route('admin.parents.index') }}"
                   class="rounded-2xl border border-slate-200 bg-white/70 px-4 py-2 text-sm font-semibold text-slate-800 hover:bg-white transition">
                    Réinitialiser
                </a>
            </div>
        </form>
    </div>

    <div class="mt-6 overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
        <div class="border-b border-slate-200 p-4">
            <div class="text-sm font-semibold text-slate-900">Liste des parents</div>
            <div class="text-xs text-slate-500">Cliquez sur “Tarifs” pour gérer les montants par enfant.</div>
        </div>

        <table class="min-w-full text-sm">
            <thead class="bg-slate-50">
                <tr class="text-left">
                    <th class="p-4">Parent</th>
                    <th class="p-4">Email</th>
                    <th class="p-4">Enfants</th>
                    <th class="p-4"></th>
                </tr>
            </thead>
            <tbody>
                @foreach($parents as $p)
                    @php $cnt = $childrenCounts[$p->id] ?? 0; @endphp
                    <tr class="border-t border-slate-100 hover:bg-slate-50">
                        <td class="p-4 font-medium text-slate-900">{{ $p->name }}</td>
                        <td class="p-4 text-slate-600">{{ $p->email }}</td>
                        <td class="p-4">
                            <span class="inline-flex items-center rounded-full bg-slate-100 px-3 py-1 text-xs font-semibold text-slate-700">
                                {{ $cnt }}
                            </span>
                        </td>
                        <td class="p-4 text-right">
                            <a href="{{ route('admin.parents.fees.edit', $p) }}"
                               class="inline-flex items-center rounded-2xl bg-black px-4 py-2 text-xs font-semibold text-white hover:bg-slate-900 transition">
                                Tarifs →
                            </a>
                        </td>
                    </tr>
                @endforeach

                @if($parents->count() === 0)
                    <tr>
                        <td colspan="4" class="p-8 text-center text-slate-500">Aucun parent trouvé.</td>
                    </tr>
                @endif
            </tbody>
        </table>

        <div class="p-4">
            {{ $parents->links() }}
        </div>
    </div>
</x-admin-layout>
