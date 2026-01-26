<x-admin-layout title="Finance">
    @php
        $month = $month ?? now()->format('Y-m');
        $q = $q ?? request('q', '');

        $thisMonthRevenue = $thisMonthRevenue ?? 0;

        $unpaidThisMonth = $unpaidThisMonth ?? [];
        $arrears = $arrears ?? [];
        $unpaidByMonth = $unpaidByMonth ?? [];

        // recentPayments خاصها تكون paginator
        $recentPayments = $recentPayments ?? null;

        if (!is_array($unpaidThisMonth)) $unpaidThisMonth = [];
        if (!is_array($arrears)) $arrears = [];
        if (!is_array($unpaidByMonth)) $unpaidByMonth = [];
    @endphp

    <div class="flex items-start justify-between gap-4">
        <div>
            <h1 class="text-2xl font-semibold tracking-tight text-slate-900">Finance</h1>
            <p class="mt-1 text-sm text-slate-500">Paiements, reçus, et revenus par mois.</p>
        </div>

        <a href="{{ route('admin.finance.payments.create') }}"
           class="rounded-2xl bg-black px-4 py-2 text-sm font-semibold text-white shadow-sm hover:bg-slate-900 transition">
            + Ajouter un paiement
        </a>
    </div>

    @if(session('success'))
        <div class="mt-6 rounded-3xl border border-white/60 bg-white/70 backdrop-blur-2xl p-4 text-slate-900 shadow-sm">
            {{ session('success') }}
        </div>
    @endif

    {{-- TOP KPI --}}
    <div class="mt-6 grid grid-cols-1 gap-6 md:grid-cols-3">
        <div class="rounded-[24px] border border-white/60 bg-white/70 backdrop-blur-2xl p-6 shadow-[0_12px_30px_-18px_rgba(0,0,0,0.25)]">
            <div class="text-xs text-slate-500">Revenu du mois ({{ $month }})</div>
            <div class="mt-3 text-3xl font-semibold tracking-tight text-slate-900">
                {{ number_format((float)$thisMonthRevenue, 2) }}
            </div>
            <div class="mt-1 text-xs text-slate-500">MAD</div>
        </div>

        <div class="rounded-[24px] border border-white/60 bg-white/70 backdrop-blur-2xl p-6">
            <div class="text-xs text-slate-500">Impayés ce mois</div>
            <div class="mt-3 text-3xl font-semibold text-slate-900">{{ count($unpaidThisMonth) }}</div>
            <div class="mt-1 text-xs text-slate-500">élèves non payés</div>
        </div>

        <div class="rounded-[24px] border border-white/60 bg-white/70 backdrop-blur-2xl p-6">
            <div class="text-xs text-slate-500">Arriérés</div>
            <div class="mt-3 text-3xl font-semibold text-slate-900">{{ count($arrears) }}</div>
            <div class="mt-1 text-xs text-slate-500">élèves en retard</div>
        </div>
    </div>

    @php $maxUnpaid = collect($unpaidByMonth)->max('count') ?: 1; @endphp

    <div class="mt-6 rounded-[28px] border border-white/60 bg-white/70 backdrop-blur-2xl p-6 shadow-[0_20px_40px_-20px_rgba(0,0,0,0.25)]">
        <div class="flex items-end justify-between">
            <div>
                <div class="text-sm font-semibold text-slate-900">Impayés (12 derniers mois)</div>
                <div class="mt-1 text-xs text-slate-500">Nombre d’élèves non payés par mois</div>
            </div>
            <div class="text-xs text-slate-500">Cliquez sur un mois (filtre)</div>
        </div>

        <div class="mt-6 overflow-x-auto">
            <div class="min-w-[900px]">
                <div class="flex items-end gap-3 h-52">
                    @forelse($unpaidByMonth as $m)
                        @php
                            $count = (int)($m['count'] ?? 0);
                            $h = (int) round(($count / $maxUnpaid) * 180);
                            $h = max(6, $h);
                        @endphp
                        <a href="{{ route('admin.finance.index', ['month'=>$m['ym'] ?? $month, 'q'=>request('q')]) }}" class="flex-1 group">
                            <div class="rounded-2xl bg-slate-900/10 border border-slate-200/60 overflow-hidden">
                                <div style="height: {{ $h }}px;" class="bg-slate-900/60 group-hover:bg-slate-900"></div>
                            </div>
                            <div class="mt-2 text-[11px] text-slate-500 text-center whitespace-nowrap">
                                {{ $m['label'] ?? '' }} · <span class="font-semibold text-slate-900">{{ $count }}</span>
                            </div>
                        </a>
                    @empty
                        <div class="py-10 text-sm text-slate-500">Aucune donnée.</div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>

    {{-- Impayés --}}
    <div class="mt-6 grid grid-cols-1 lg:grid-cols-2 gap-6">
        {{-- Unpaid this month --}}
        <div class="rounded-[28px] border border-white/60 bg-white/70 backdrop-blur-2xl p-6 shadow-[0_20px_40px_-20px_rgba(0,0,0,0.25)]">
            <div class="flex items-center justify-between">
                <div>
                    <div class="text-sm font-semibold text-slate-900">Impayés — {{ $month }}</div>
                    <div class="mt-1 text-xs text-slate-500">Non payés ce mois</div>
                </div>
                <div class="text-xs text-slate-500">Total: <span class="font-semibold text-slate-900">{{ count($unpaidThisMonth) }}</span></div>
            </div>

            <div class="mt-4 max-h-[340px] overflow-auto divide-y divide-slate-100">
                @forelse($unpaidThisMonth as $u)
                    <div class="py-3 flex items-start justify-between gap-3">
                        <div>
                            <div class="font-semibold text-slate-900">{{ $u['student'] ?? '—' }}</div>
                            <div class="text-xs text-slate-500">{{ $u['parent'] ?? '—' }} • {{ $u['classroom'] ?? '—' }}</div>
                        </div>
                        <div class="text-sm font-semibold text-slate-900">{{ number_format((float)($u['monthly_total'] ?? 0),2) }} MAD</div>
                    </div>
                @empty
                    <div class="py-8 text-sm text-slate-500">Aucun impayé ce mois.</div>
                @endforelse
            </div>
        </div>

        {{-- Arrears --}}
        <div class="rounded-[28px] border border-white/60 bg-white/70 backdrop-blur-2xl p-6 shadow-[0_20px_40px_-20px_rgba(0,0,0,0.25)]">
            <div class="flex items-center justify-between">
                <div>
                    <div class="text-sm font-semibold text-slate-900">Arriérés</div>
                    <div class="mt-1 text-xs text-slate-500">Mois précédents non payés</div>
                </div>
                <div class="text-xs text-slate-500">Total: <span class="font-semibold text-slate-900">{{ count($arrears) }}</span></div>
            </div>

            <div class="mt-4 max-h-[340px] overflow-auto divide-y divide-slate-100">
                @forelse($arrears as $a)
                    <div class="py-3">
                        <div class="flex items-start justify-between gap-3">
                            <div>
                                <div class="font-semibold text-slate-900">{{ $a['student'] ?? '—' }}</div>
                                <div class="text-xs text-slate-500">{{ $a['parent'] ?? '—' }} • {{ $a['classroom'] ?? '—' }}</div>
                            </div>
                            <div class="text-xs font-semibold text-slate-900">
                                {{ (int)($a['missing_count'] ?? 0) }} mois
                            </div>
                        </div>

                        <div class="mt-2 flex flex-wrap gap-2">
                            @foreach(array_slice(($a['missing_months'] ?? []), 0, 8) as $mm)
                                <span class="rounded-full bg-slate-100 px-3 py-1 text-xs font-semibold text-slate-700">{{ $mm }}</span>
                            @endforeach
                            @if(count(($a['missing_months'] ?? [])) > 8)
                                <span class="text-xs text-slate-500">+{{ count($a['missing_months']) - 8 }} autres…</span>
                            @endif
                        </div>
                    </div>
                @empty
                    <div class="py-8 text-sm text-slate-500">Aucun arriéré.</div>
                @endforelse
            </div>
        </div>
    </div>

    {{-- Niveaux (اختياري) --}}
    @php
        $levels = class_exists(\App\Models\Level::class)
            ? \App\Models\Level::orderBy('sort_order')->get()
            : collect([]);
    @endphp

    @if($levels->count())
        <div class="mt-6 flex flex-wrap gap-2">
            <a href="{{ route('admin.finance.index', ['month'=>$month,'q'=>$q]) }}"
               class="rounded-full px-4 py-2 text-xs font-semibold border border-slate-200 bg-white hover:bg-slate-50">
                Tous niveaux
            </a>

            @foreach($levels as $lvl)
                <a href="{{ route('admin.finance.index', ['month'=>$month,'q'=>$q,'level_id'=>$lvl->id]) }}"
                   class="rounded-full px-4 py-2 text-xs font-semibold border border-slate-200 bg-white hover:bg-slate-50">
                    {{ $lvl->name }}
                </a>
            @endforeach
        </div>
    @endif

    {{-- Filters --}}
    <form method="GET" action="{{ route('admin.finance.index') }}"
          class="mt-6 rounded-[28px] border border-white/60 bg-white/70 backdrop-blur-2xl p-5 shadow-[0_20px_40px_-20px_rgba(0,0,0,0.25)]">
        <div class="grid grid-cols-1 gap-4 md:grid-cols-3">

            {{-- Search + Suggest --}}
            <div class="relative">
                <label class="block text-xs font-semibold text-slate-700 mb-2">Recherche (parent / élève)</label>

                <input type="hidden" name="pick_type" id="pick_type" value="{{ request('pick_type','') }}">
                <input type="hidden" name="pick_id" id="pick_id" value="{{ request('pick_id','') }}">

                <div class="relative">
                    <span class="pointer-events-none absolute inset-y-0 left-3 flex items-center text-slate-400">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <circle cx="11" cy="11" r="7"></circle>
                            <path d="M21 21l-4.3-4.3"></path>
                        </svg>
                    </span>

                    <input id="searchBox" name="q" value="{{ $q }}"
                           placeholder="Tapez un parent ou un élève…"
                           autocomplete="off"
                           class="w-full rounded-2xl border border-slate-200/70 bg-white/80 pl-10 pr-4 py-2.5 text-sm focus:ring-4 focus:ring-black/10">

                    <div id="suggestBox"
                         class="hidden absolute z-20 mt-2 w-full rounded-2xl border border-slate-200 bg-white shadow-lg overflow-hidden">
                    </div>
                </div>

                <div class="mt-3 flex gap-2">
                    <a id="btnPrintStatement"
                       class="w-full text-center rounded-2xl border border-slate-200/70 bg-white/70 px-4 py-2.5 text-sm font-semibold text-slate-800 hover:bg-white transition"
                       href="#"
                       target="_blank">
                        Imprimer relevé
                    </a>
                </div>

                <p class="mt-2 text-xs text-slate-500">
                    Cliquez sur une suggestion, puis “Imprimer relevé”.
                </p>
            </div>

            {{-- Month --}}
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-2">Mois</label>
                <input id="monthInput" type="month" name="month" value="{{ $month }}"
                       class="w-full rounded-2xl border border-slate-200/70 bg-white/80 px-4 py-2.5 text-sm focus:ring-4 focus:ring-black/10">
                <p class="mt-2 text-xs text-slate-500">Choisissez un mois pour filtrer.</p>
            </div>

            {{-- Buttons --}}
            <div class="flex items-end gap-3">
                <button class="w-full rounded-2xl bg-black px-4 py-2.5 text-sm font-semibold text-white hover:bg-slate-900 transition">
                    Filtrer
                </button>
                <a href="{{ route('admin.finance.index') }}"
                   class="w-full text-center rounded-2xl border border-slate-200/70 bg-white/70 px-4 py-2.5 text-sm font-semibold text-slate-800 hover:bg-white transition">
                    Reset
                </a>
            </div>
        </div>
    </form>

    {{-- Stats --}}
    <div class="mt-6 grid grid-cols-1 gap-6 md:grid-cols-2">
        <div class="rounded-[24px] border border-white/60 bg-white/70 backdrop-blur-2xl p-6 shadow-[0_12px_30px_-18px_rgba(0,0,0,0.25)]">
            <div class="text-xs text-slate-500">Revenu du mois</div>
            <div class="mt-3 text-3xl font-semibold tracking-tight text-slate-900">
                {{ number_format((float)$thisMonthRevenue, 2) }}
            </div>
            <div class="mt-1 text-xs text-slate-500">MAD</div>
        </div>

        <div class="rounded-[24px] border border-white/60 bg-white/70 backdrop-blur-2xl p-6 shadow-[0_12px_30px_-18px_rgba(0,0,0,0.25)]">
            <div class="text-xs text-slate-500">Actions rapides</div>
            <div class="mt-4 flex flex-wrap gap-3">
                <a href="{{ route('admin.finance.payments.create') }}"
                   class="rounded-2xl border border-slate-200/70 bg-white/70 px-4 py-2 text-sm font-semibold text-slate-800 hover:bg-white transition">
                    Ajouter paiement
                </a>
                <a href="{{ route('admin.students.index') }}"
                   class="rounded-2xl border border-slate-200/70 bg-white/70 px-4 py-2 text-sm font-semibold text-slate-800 hover:bg-white transition">
                    Voir élèves
                </a>
            </div>
        </div>
    </div>

    {{-- Payments list --}}
    <div class="mt-8 rounded-[28px] border border-white/60 bg-white/70 backdrop-blur-2xl shadow-[0_20px_40px_-20px_rgba(0,0,0,0.25)] overflow-hidden">
        <div class="p-6 border-b border-slate-200/60 flex items-center justify-between">
            <div>
                <div class="text-sm font-semibold text-slate-900">Historique des paiements</div>
                <div class="mt-1 text-xs text-slate-500">Filtré par mois + recherche</div>
            </div>

            <div class="text-xs text-slate-500">
                Résultats : <span class="font-semibold text-slate-900">{{ $recentPayments?->total() ?? 0 }}</span>
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="min-w-full text-sm">
                <thead class="bg-white/60">
                    <tr class="text-left text-slate-600">
                        <th class="p-4">Date</th>
                        <th class="p-4">Parent</th>
                        <th class="p-4">Élève</th>
                        <th class="p-4">Montant</th>
                        <th class="p-4">Méthode</th>
                        <th class="p-4">Reçu</th>
                        <th class="p-4">Imprimer</th>
                    </tr>
                </thead>

                <tbody>
                    @if($recentPayments)
                        @forelse($recentPayments as $p)
                            <tr class="border-t border-slate-200/50 hover:bg-white/60">
                                <td class="p-4 text-slate-700">{{ $p->paid_at?->format('Y-m-d H:i') ?? '—' }}</td>

                                <td class="p-4 text-slate-900 font-semibold">
                                    {{ $p->student?->parentUser?->name ?? '—' }}
                                </td>

                                <td class="p-4 font-semibold text-slate-900">
                                    {{ $p->student?->full_name ?? '—' }}
                                </td>

                                {{-- ✅ FIX: amount --}}
                                <td class="p-4 text-slate-700">
                                    {{ number_format((float)($p->amount ?? 0), 2) }} MAD
                                </td>

                                <td class="p-4 text-slate-700">{{ $p->method ?? '—' }}</td>

                                <td class="p-4">
                                    @if($p->receipt)
                                        <a class="text-slate-900 font-semibold hover:underline"
                                           href="{{ route('admin.finance.receipts.show', $p->receipt) }}">
                                            {{ $p->receipt->receipt_number ?? 'Reçu' }}
                                        </a>
                                    @else
                                        —
                                    @endif
                                </td>

                                <td class="p-4">
                                    <a class="text-xs font-semibold text-slate-900 hover:underline"
                                       href="{{ route('admin.finance.statement.print') }}?type=student&id={{ $p->student_id }}&month={{ $month }}"
                                       target="_blank">
                                        Imprimer
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td class="p-8 text-slate-500" colspan="7">Aucun paiement trouvé pour ce filtre.</td>
                            </tr>
                        @endforelse
                    @else
                        <tr>
                            <td class="p-8 text-slate-500" colspan="7">Aucun paiement.</td>
                        </tr>
                    @endif
                </tbody>
            </table>
        </div>

        <div class="p-4">
            {{ $recentPayments?->links() }}
        </div>
    </div>

    {{-- Script --}}
    <script>
    (function(){
        const search = document.getElementById('searchBox');
        const box = document.getElementById('suggestBox');
        const pickType = document.getElementById('pick_type');
        const pickId = document.getElementById('pick_id');
        const monthInput = document.getElementById('monthInput');
        const btnPrint = document.getElementById('btnPrintStatement');

        let t = null;

        function hideBox(){ if(!box) return; box.classList.add('hidden'); box.innerHTML=''; }
        function showBox(){ if(!box) return; box.classList.remove('hidden'); }

        async function fetchSuggest(q){
            const url = "{{ route('admin.finance.suggest') }}" + "?q=" + encodeURIComponent(q);
            const res = await fetch(url, { headers: { 'Accept':'application/json' }});
            return await res.json();
        }

        function renderSuggest(items){
            if(!box) return;

            if(!items.length){
                box.innerHTML = `<div class="p-3 text-sm text-slate-500">Aucune suggestion</div>`;
                showBox();
                return;
            }
            box.innerHTML = items.map(it => `
                <button type="button"
                    class="w-full text-left px-4 py-3 hover:bg-slate-50 flex items-start justify-between gap-3"
                    data-type="${it.type}" data-id="${it.id}" data-label="${it.label}">
                    <div>
                        <div class="text-sm font-semibold text-slate-900">${it.label}</div>
                        <div class="text-xs text-slate-500">${it.meta ?? ''}</div>
                    </div>
                    <span class="text-[10px] uppercase tracking-wider text-slate-400">${it.type}</span>
                </button>
            `).join('');
            showBox();

            box.querySelectorAll('button').forEach(btn=>{
                btn.addEventListener('click', ()=>{
                    search.value = btn.dataset.label;
                    pickType.value = btn.dataset.type;
                    pickId.value = btn.dataset.id;
                    hideBox();
                    refreshPrintLink();
                });
            });
        }

        function refreshPrintLink(){
            if(!btnPrint || !pickType || !pickId || !monthInput) return;

            const type = pickType.value;
            const id = pickId.value;
            const month = monthInput.value;

            if(!type || !id){
                btnPrint.href = "#";
                btnPrint.classList.add('opacity-50','pointer-events-none');
                return;
            }

            btnPrint.classList.remove('opacity-50','pointer-events-none');
            btnPrint.href = "{{ route('admin.finance.statement.print') }}"
                + `?type=${encodeURIComponent(type)}&id=${encodeURIComponent(id)}&month=${encodeURIComponent(month)}`;
        }

        if(search){
            search.addEventListener('input', ()=>{
                pickType.value = '';
                pickId.value = '';
                refreshPrintLink();

                const q = search.value.trim();
                if(q.length < 2){ hideBox(); return; }

                clearTimeout(t);
                t = setTimeout(async ()=>{
                    try {
                        const items = await fetchSuggest(q);
                        renderSuggest(items);
                    } catch(e){
                        hideBox();
                    }
                }, 180);
            });
        }

        document.addEventListener('click', (e)=>{
            if(box && !box.contains(e.target) && e.target !== search) hideBox();
        });

        if(monthInput) monthInput.addEventListener('change', refreshPrintLink);
        refreshPrintLink();

        // unpaid loader (guarded)
        const btn = document.getElementById('btnLoadUnpaid');
        const unpaidMonth = document.getElementById('unpaidMonth');
        const unpaidInsurance = document.getElementById('unpaidInsurance');

        async function loadUnpaid(){
            const month = (monthInput && monthInput.value) ? monthInput.value : '';
            const url = "{{ route('admin.finance.unpaid') }}" + "?month=" + encodeURIComponent(month);
            const res = await fetch(url, { headers: { 'Accept':'application/json' }});
            return await res.json();
        }

        function renderUnpaid(list, target, kind){
            if(!target) return;

            if(!list || list.length === 0){
                target.innerHTML = `<div class="text-slate-500">Aucun</div>`;
                return;
            }
            target.innerHTML = list.slice(0, 12).map(x => `
                <div class="py-2 border-b border-slate-100 last:border-0 flex items-start justify-between gap-3">
                    <div>
                        <div class="font-semibold text-slate-900">${x.student}</div>
                        <div class="text-xs text-slate-500">${x.parent} • ${x.classroom}</div>
                        ${
                            kind === 'month'
                                ? `<div class="text-xs text-slate-600 mt-1">Reste: <span class="font-semibold">${Number(x.remaining).toFixed(2)} MAD</span></div>`
                                : `<div class="text-xs text-slate-600 mt-1">Assurance: <span class="font-semibold">${Number(x.insurance_yearly).toFixed(2)} MAD</span></div>`
                        }
                    </div>
                    <a class="text-xs font-semibold text-slate-900 hover:underline"
                        href="{{ route('admin.finance.statement.print') }}?type=student&id=${x.student_id}&month=${encodeURIComponent(monthInput ? monthInput.value : '')}"
                        target="_blank">
                        Imprimer
                    </a>
                </div>
            `).join('');
        }

        if(btn){
            btn.addEventListener('click', async ()=>{
                if(unpaidMonth) unpaidMonth.innerHTML = `<div class="text-slate-500">Chargement…</div>`;
                if(unpaidInsurance) unpaidInsurance.innerHTML = `<div class="text-slate-500">Chargement…</div>`;
                try{
                    const data = await loadUnpaid();
                    renderUnpaid(data.unpaid_month, unpaidMonth, 'month');
                    renderUnpaid(data.unpaid_insurance, unpaidInsurance, 'insurance');
                }catch(e){
                    if(unpaidMonth) unpaidMonth.innerHTML = `<div class="text-red-600">Erreur</div>`;
                    if(unpaidInsurance) unpaidInsurance.innerHTML = `<div class="text-red-600">Erreur</div>`;
                }
            });
        }
    })();
    </script>
</x-admin-layout>
