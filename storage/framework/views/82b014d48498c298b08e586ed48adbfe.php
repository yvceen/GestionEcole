<?php if (isset($component)) { $__componentOriginale0f1cdd055772eb1d4a99981c240763e = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginale0f1cdd055772eb1d4a99981c240763e = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.admin-layout','data' => ['title' => 'Finance']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('admin-layout'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => 'Finance']); ?>
    <div class="flex items-start justify-between gap-4">
        <div>
            <h1 class="text-2xl font-semibold tracking-tight text-slate-900">Ajouter un paiement</h1>
            <p class="mt-1 text-sm text-slate-500">
                Recherchez un parent, sélectionnez les élèves, choisissez les mois à payer (multi).
            </p>
        </div>
        <a href="<?php echo e(route('admin.finance.index')); ?>" class="text-sm font-semibold text-slate-700 hover:underline">← Retour</a>
    </div>

    <?php if(session('success')): ?>
        <div class="mt-6 rounded-3xl border border-emerald-200 bg-emerald-50 p-4 text-emerald-900">
            <?php echo e(session('success')); ?>

        </div>
    <?php endif; ?>

    <?php if(session('warning')): ?>
        <div class="mt-4 rounded-3xl border border-amber-200 bg-amber-50 p-4 text-amber-900">
            <?php echo session('warning'); ?>

        </div>
    <?php endif; ?>

    <?php if($errors->any()): ?>
        <div class="mt-6 rounded-3xl border border-red-200 bg-red-50 p-4 text-red-900">
            <ul class="list-disc ml-5">
                <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $e): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><li><?php echo e($e); ?></li><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </ul>
        </div>
    <?php endif; ?>

    <form method="POST" action="<?php echo e(route('admin.finance.payments.store')); ?>"
          class="mt-8 rounded-[28px] border border-white/60 bg-white/70 backdrop-blur-2xl p-6 shadow-[0_20px_40px_-20px_rgba(0,0,0,0.25)] space-y-6">
        <?php echo csrf_field(); ?>

        
        <div>
            <label class="block text-sm font-semibold text-slate-900 mb-2">Parent</label>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
                <div>
                    <div class="text-xs text-slate-500 mb-1">Rechercher</div>
                    <input id="parent_search" type="text"
                           placeholder="Tapez un nom / email (min 2 lettres)…"
                           class="w-full rounded-2xl border-slate-200/70 bg-white/70 focus:border-slate-900 focus:ring-slate-900">
                    <div id="parentSearchHint" class="mt-1 text-xs text-slate-500">
                        Commencez à taper pour filtrer.
                    </div>
                </div>

                <div class="relative">
                    <div class="text-xs text-slate-500 mb-1">Choisir</div>
                    <select id="parent_id" name="parent_id"
                            class="w-full rounded-2xl border-slate-200/70 bg-white/70 focus:border-slate-900 focus:ring-slate-900">
                        <option value="">— Choisir un parent —</option>
                        <?php $__currentLoopData = $parents; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $p): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <option value="<?php echo e($p->id); ?>" <?php if((int)old('parent_id') === (int)$p->id): echo 'selected'; endif; ?>>
                                <?php echo e($p->name); ?> (<?php echo e($p->email); ?>)
                            </option>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </select>

                    <div id="parentLoading" class="absolute right-3 top-8 text-xs text-slate-500 hidden">
                        Chargement…
                    </div>
                </div>
            </div>

            <div id="kidsInfo" class="mt-2 text-xs text-slate-500 hidden">
                Enfants inscrits : <span id="kidsCount" class="font-semibold text-slate-900">0</span>
            </div>

            
            <div id="debugBox" class="mt-3 hidden rounded-2xl border border-red-200 bg-red-50 p-3 text-xs text-red-800">
                <div class="font-semibold">Erreur API</div>
                <pre id="debugText" class="mt-2 whitespace-pre-wrap"></pre>
            </div>
        </div>

        
        <div>
            <label class="block text-sm font-semibold text-slate-900 mb-2">Élèves</label>

            <div id="studentsBox" class="rounded-2xl border border-slate-200/70 bg-white/70 p-3">
                <div class="text-sm text-slate-500">— Choisir d’abord un parent —</div>
            </div>

            <div class="mt-3 rounded-2xl bg-slate-50 p-4 border border-slate-200/60">
                <div class="flex items-center justify-between">
                    <div>
                        <div class="text-xs text-slate-500">Total sélectionné</div>
                        <div id="totalDisplay" class="text-2xl font-semibold text-slate-900">0.00 MAD</div>
                        <p class="mt-1 text-xs text-slate-500">
                            Total = (mensuel élèves sélectionnés) × (nombre de mois).
                        </p>
                    </div>
                    <div class="text-right">
                        <div class="text-xs text-slate-500">Mois</div>
                        <div class="text-sm font-semibold text-slate-900">
                            <span id="monthsCount">0</span> sélectionné(s)
                        </div>
                    </div>
                </div>
            </div>
        </div>

        
        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
            <div>
                <label class="block text-sm font-semibold text-slate-900 mb-2">Méthode</label>
                <select name="method"
                        class="w-full rounded-2xl border-slate-200/70 bg-white/70 focus:border-slate-900 focus:ring-slate-900">
                    <option value="cash" <?php if(old('method')==='cash'): echo 'selected'; endif; ?>>Espèces</option>
                    <option value="transfer" <?php if(old('method')==='transfer'): echo 'selected'; endif; ?>>Virement</option>
                    <option value="card" <?php if(old('method')==='card'): echo 'selected'; endif; ?>>Carte</option>
                    <option value="check" <?php if(old('method')==='check'): echo 'selected'; endif; ?>>Chèque</option>
                </select>
            </div>

            <div>
                <label class="block text-sm font-semibold text-slate-900 mb-2">Période (choisir les mois)</label>

                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <div class="text-xs text-slate-500 mb-1">De</div>
                        <input id="month_start" type="month"
                               class="w-full rounded-2xl border-slate-200/70 bg-white/70 focus:border-slate-900 focus:ring-slate-900"
                               value="<?php echo e(old('month_start')); ?>">
                    </div>

                    <div>
                        <div class="text-xs text-slate-500 mb-1">À</div>
                        <input id="month_end" type="month"
                               class="w-full rounded-2xl border-slate-200/70 bg-white/70 focus:border-slate-900 focus:ring-slate-900"
                               value="<?php echo e(old('month_end')); ?>">
                    </div>
                </div>

                <div class="mt-3 flex flex-wrap items-center gap-2">
                    <button type="button" id="genMonthsBtn"
                            class="rounded-2xl bg-slate-900 px-4 py-2 text-sm font-semibold text-white hover:bg-black">
                        Générer les mois
                    </button>

                    <button type="button" id="selectAllMonthsBtn"
                            class="rounded-2xl border border-slate-200 bg-white/70 px-4 py-2 text-sm font-semibold text-slate-800 hover:bg-white">
                        Tout sélectionner
                    </button>

                    <button type="button" id="clearMonthsBtn"
                            class="rounded-2xl border border-slate-200 bg-white/70 px-4 py-2 text-sm font-semibold text-slate-800 hover:bg-white">
                        Vider
                    </button>
                </div>

                <p class="mt-2 text-xs text-slate-500">
                    Astuce : parent en retard → اختر الشهور اللي بغا يخلصهم مرة وحدة.
                </p>
            </div>
        </div>

        
        <div>
            <label class="block text-sm font-semibold text-slate-900 mb-2">Mois à payer</label>

            <div id="monthsBox"
                 class="min-h-[56px] rounded-2xl border border-slate-200/70 bg-white/70 p-3 flex flex-wrap gap-2">
                <div class="text-sm text-slate-500">— Générer d’abord les mois —</div>
            </div>

            <div id="monthsHint" class="mt-2 text-xs text-red-600 hidden">
                Choisissez au moins un mois.
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
            <div>
                <label class="block text-sm font-semibold text-slate-900 mb-2">Payé le (optionnel)</label>
                <input name="paid_at" type="datetime-local" value="<?php echo e(old('paid_at')); ?>"
                       class="w-full rounded-2xl border-slate-200/70 bg-white/70 focus:border-slate-900 focus:ring-slate-900" />
            </div>

            <div>
                <label class="block text-sm font-semibold text-slate-900 mb-2">Note (optionnel)</label>
                <input name="note" value="<?php echo e(old('note')); ?>"
                       class="w-full rounded-2xl border-slate-200/70 bg-white/70 focus:border-slate-900 focus:ring-slate-900" />
            </div>
        </div>

        <div class="pt-2 flex items-center justify-end gap-3">
            <a href="<?php echo e(route('admin.finance.index')); ?>"
               class="rounded-2xl border border-slate-200/70 bg-white/70 px-4 py-2 text-sm font-semibold text-slate-800 hover:bg-white transition">
                Annuler
            </a>
            <button id="submitBtn"
                    class="rounded-2xl bg-black px-5 py-2 text-sm font-semibold text-white shadow-sm hover:bg-slate-900 transition">
                Enregistrer + Générer le reçu
            </button>
        </div>
    </form>

    <script>
    (function(){
        const parentSearch = document.getElementById('parent_search');
        const parentSel = document.getElementById('parent_id');
        const parentLoading = document.getElementById('parentLoading');

        const kidsInfo = document.getElementById('kidsInfo');
        const kidsCount = document.getElementById('kidsCount');

        const debugBox = document.getElementById('debugBox');
        const debugText = document.getElementById('debugText');

        const studentsBox = document.getElementById('studentsBox');
        const totalDisplay = document.getElementById('totalDisplay');

        const monthStart = document.getElementById('month_start');
        const monthEnd   = document.getElementById('month_end');
        const genBtn     = document.getElementById('genMonthsBtn');
        const selectAllMonthsBtn = document.getElementById('selectAllMonthsBtn');
        const clearMonthsBtn = document.getElementById('clearMonthsBtn');
        const monthsBox  = document.getElementById('monthsBox');
        const monthsCountEl = document.getElementById('monthsCount');
        const monthsHint = document.getElementById('monthsHint');
        const submitBtn  = document.getElementById('submitBtn');

        function pad2(n){ return String(n).padStart(2,'0'); }

        function monthsBetween(startYM, endYM){
            const [sy, sm] = startYM.split('-').map(Number);
            const [ey, em] = endYM.split('-').map(Number);

            const out = [];
            let y = sy, m = sm;

            while(y < ey || (y === ey && m <= em)){
                out.push(`${y}-${pad2(m)}`);
                m++;
                if(m === 13){ m = 1; y++; }
            }
            return out;
        }

        function setTotal(v){
            const num = Number(v || 0);
            totalDisplay.textContent = num.toFixed(2) + ' MAD';
        }

        function getSelectedStudentsMonthlySum(){
            let total = 0;
            studentsBox.querySelectorAll('.student-check:checked').forEach(chk => {
                total += Number(chk.dataset.monthly || 0);
            });
            return total;
        }

        function getSelectedMonths(){
            return Array.from(monthsBox.querySelectorAll('.month-check:checked')).map(x => x.value);
        }

        function recalcTotal(){
            const monthlySum = getSelectedStudentsMonthlySum();
            const months = getSelectedMonths();
            monthsCountEl.textContent = months.length;
            setTotal(monthlySum * months.length);
        }

        function renderStudents(items){
            if(!items || items.length === 0){
                studentsBox.innerHTML = `<div class="text-sm text-slate-500">Aucun élève pour ce parent.</div>`;
                recalcTotal();
                return;
            }

            studentsBox.innerHTML = items.map(s => {
                const tuition   = Number(s.details?.tuition ?? 0).toFixed(2);
                const canteen   = Number(s.details?.canteen ?? 0).toFixed(2);
                const transport = Number(s.details?.transport ?? 0).toFixed(2);
                const monthly   = Number(s.monthly_total ?? 0);

                return `
                <label class="flex items-center justify-between gap-3 rounded-xl px-3 py-2 hover:bg-white/70">
                    <div class="flex items-center gap-3">
                        <input type="checkbox" class="student-check"
                               name="student_ids[]"
                               value="${s.id}"
                               data-monthly="${monthly}">
                        <div>
                            <div class="text-sm font-semibold text-slate-900">${s.full_name}</div>
                            <div class="text-xs text-slate-500">
                                Scolarité ${tuition} • Cantine ${canteen} • Transport ${transport}
                            </div>
                        </div>
                    </div>
                    <div class="text-sm font-semibold text-slate-900">${monthly.toFixed(2)} MAD / mois</div>
                </label>`;
            }).join('');

            studentsBox.querySelectorAll('.student-check').forEach(chk => {
                chk.addEventListener('change', recalcTotal);
            });

            recalcTotal();
        }

        function showDebug(txt){
            debugText.textContent = txt || 'Unknown error';
            debugBox.classList.remove('hidden');
        }
        function hideDebug(){
            debugText.textContent = '';
            debugBox.classList.add('hidden');
        }

        async function loadStudents(parentId){
            hideDebug();
            studentsBox.innerHTML = `<div class="text-sm text-slate-500">Chargement…</div>`;
            setTotal(0);
            parentLoading.classList.remove('hidden');

            try{
                const url = "<?php echo e(route('admin.parents.students', 'PARENT_ID')); ?>".replace('PARENT_ID', parentId);
                const res = await fetch(url, { headers: { 'Accept':'application/json' }});

                if(!res.ok){
                    const text = await res.text();
                    throw new Error(`HTTP ${res.status}\n` + text);
                }

                const data = await res.json();
                kidsInfo.classList.remove('hidden');
                kidsCount.textContent = data.count ?? 0;
                renderStudents(data.students || []);
            }catch(e){
                studentsBox.innerHTML = `<div class="text-sm text-red-600">Erreur de chargement.</div>`;
                setTotal(0);
                showDebug(String(e));
            }finally{
                parentLoading.classList.add('hidden');
            }
        }

        function renderMonths(months, checked=true){
            if(!months || months.length === 0){
                monthsBox.innerHTML = `<div class="text-sm text-slate-500">— Générer d’abord les mois —</div>`;
                recalcTotal();
                return;
            }

            monthsBox.innerHTML = months.map(m => `
                <label class="inline-flex items-center gap-2 rounded-full border border-slate-200 bg-white px-3 py-1.5 text-sm hover:bg-slate-50 cursor-pointer">
                    <input type="checkbox" class="month-check"
                           name="months[]"
                           value="${m}"
                           ${checked ? 'checked' : ''}>
                    <span class="font-semibold text-slate-900">${m}</span>
                </label>
            `).join('');

            monthsBox.querySelectorAll('.month-check').forEach(chk => {
                chk.addEventListener('change', recalcTotal);
            });

            recalcTotal();
        }

        genBtn.addEventListener('click', () => {
            const s = monthStart.value;
            const e = monthEnd.value;

            if(!s || !e){
                monthsBox.innerHTML = `<div class="text-sm text-red-600">Choisissez "De" et "À".</div>`;
                monthsCountEl.textContent = '0';
                recalcTotal();
                return;
            }
            if(s > e){
                monthsBox.innerHTML = `<div class="text-sm text-red-600">La date "De" doit être ≤ "À".</div>`;
                monthsCountEl.textContent = '0';
                recalcTotal();
                return;
            }

            const list = monthsBetween(s, e);
            renderMonths(list, true);
        });

        selectAllMonthsBtn.addEventListener('click', () => {
            monthsBox.querySelectorAll('.month-check').forEach(c => c.checked = true);
            recalcTotal();
        });

        clearMonthsBtn.addEventListener('click', () => {
            monthsBox.querySelectorAll('.month-check').forEach(c => c.checked = false);
            recalcTotal();
        });

        parentSel.addEventListener('change', function(){
            const parentId = parentSel.value;
            if(!parentId){
                studentsBox.innerHTML = `<div class="text-sm text-slate-500">— Choisir d’abord un parent —</div>`;
                kidsInfo.classList.add('hidden');
                kidsCount.textContent = '0';
                hideDebug();
                recalcTotal();
                return;
            }
            loadStudents(parentId);
        });

        // ✅ Search filter for parents dropdown
        const originalOptions = Array.from(parentSel.options).map(o => ({
            value: o.value,
            text: o.text
        }));

        let searchTimer = null;
        parentSearch.addEventListener('input', () => {
            clearTimeout(searchTimer);
            searchTimer = setTimeout(() => {
                const q = parentSearch.value.trim().toLowerCase();

                // restore options first
                parentSel.innerHTML = '';
                for(const opt of originalOptions){
                    const optionEl = document.createElement('option');
                    optionEl.value = opt.value;
                    optionEl.textContent = opt.text;
                    parentSel.appendChild(optionEl);
                }

                if(q.length < 2) return;

                // filter keep first option + matching
                const keep = [originalOptions[0]];
                for(let i=1;i<originalOptions.length;i++){
                    if(originalOptions[i].text.toLowerCase().includes(q)){
                        keep.push(originalOptions[i]);
                    }
                }
                parentSel.innerHTML = '';
                for(const opt of keep){
                    const optionEl = document.createElement('option');
                    optionEl.value = opt.value;
                    optionEl.textContent = opt.text;
                    parentSel.appendChild(optionEl);
                }
            }, 120);
        });

        // Front validation: months required
        submitBtn.closest('form').addEventListener('submit', (e) => {
            const months = getSelectedMonths();
            monthsHint.classList.toggle('hidden', months.length > 0);
            if(months.length === 0){
                e.preventDefault();
                monthsBox.scrollIntoView({behavior:'smooth', block:'center'});
            }
        });

        // init
        setTotal(0);
        monthsCountEl.textContent = '0';

        const initialParent = parentSel.value;
        if(initialParent) loadStudents(initialParent);
    })();
    </script>
 <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginale0f1cdd055772eb1d4a99981c240763e)): ?>
<?php $attributes = $__attributesOriginale0f1cdd055772eb1d4a99981c240763e; ?>
<?php unset($__attributesOriginale0f1cdd055772eb1d4a99981c240763e); ?>
<?php endif; ?>
<?php if (isset($__componentOriginale0f1cdd055772eb1d4a99981c240763e)): ?>
<?php $component = $__componentOriginale0f1cdd055772eb1d4a99981c240763e; ?>
<?php unset($__componentOriginale0f1cdd055772eb1d4a99981c240763e); ?>
<?php endif; ?>
<?php /**PATH C:\xampp\htdocs\schoolapp\resources\views\admin\finance\create-payment.blade.php ENDPATH**/ ?>