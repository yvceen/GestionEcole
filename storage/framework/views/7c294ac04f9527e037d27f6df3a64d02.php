<?php if (isset($component)) { $__componentOriginale0f1cdd055772eb1d4a99981c240763e = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginale0f1cdd055772eb1d4a99981c240763e = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.admin-layout','data' => ['title' => 'Tableau de bord']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('admin-layout'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => 'Tableau de bord']); ?>
    
    <div class="flex flex-col gap-3 sm:flex-row sm:items-end sm:justify-between">
        <div class="min-w-0">
            <h1 class="text-2xl sm:text-3xl font-semibold tracking-tight text-slate-900">Tableau de bord</h1>
            <p class="mt-1 text-sm text-slate-500">Aperçu des élèves, des utilisateurs et des revenus.</p>
        </div>
        <?php echo app('Illuminate\Foundation\Vite')(['resources/css/app.css', 'resources/js/app.js']); ?>
        
        <div class="flex flex-wrap gap-2">
            <a href="<?php echo e(route('admin.students.create')); ?>"
               class="inline-flex items-center gap-2 rounded-2xl bg-black px-4 py-2 text-sm font-semibold text-white shadow-[0_18px_45px_-30px_rgba(0,0,0,.60)] hover:bg-slate-900">
                <span class="grid h-8 w-8 place-items-center rounded-xl bg-white/10">
                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none">
                        <path d="M12 5v14M5 12h14" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
                    </svg>
                </span>
                Nouvel élève
            </a>

            <a href="<?php echo e(route('admin.finance.payments.create')); ?>"
               class="inline-flex items-center gap-2 rounded-2xl border border-black/10 bg-white px-4 py-2 text-sm font-semibold text-slate-800 hover:bg-slate-50">
                <span class="grid h-8 w-8 place-items-center rounded-xl bg-slate-900/5">
                    <svg class="h-4 w-4 text-slate-700" viewBox="0 0 24 24" fill="none">
                        <path d="M12 1v22" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
                        <path d="M17 5H9.5a3.5 3.5 0 000 7H14a3.5 3.5 0 010 7H6" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
                    </svg>
                </span>
                Ajouter paiement
            </a>

            <a href="<?php echo e(route('admin.structure.index')); ?>"
               class="inline-flex items-center gap-2 rounded-2xl border border-black/10 bg-white px-4 py-2 text-sm font-semibold text-slate-800 hover:bg-slate-50">
                <span class="grid h-8 w-8 place-items-center rounded-xl bg-slate-900/5">
                    <svg class="h-4 w-4 text-slate-700" viewBox="0 0 24 24" fill="none">
                        <path d="M4 7h16M4 12h16M4 17h10" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
                    </svg>
                </span>
                Structure
            </a>

            <a href="<?php echo e(route('admin.users.index')); ?>"
               class="inline-flex items-center gap-2 rounded-2xl border border-black/10 bg-white px-4 py-2 text-sm font-semibold text-slate-800 hover:bg-slate-50">
                <span class="grid h-8 w-8 place-items-center rounded-xl bg-slate-900/5">
                    <svg class="h-4 w-4 text-slate-700" viewBox="0 0 24 24" fill="none">
                        <path d="M20 21v-2a4 4 0 00-4-4H8a4 4 0 00-4 4v2" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
                        <path d="M12 11a4 4 0 100-8 4 4 0 000 8z" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
                    </svg>
                </span>
                Utilisateurs
            </a>
        </div>
    </div>

    
    <?php
        $statCard = "group relative overflow-hidden rounded-[28px] border border-black/5 bg-white p-5 shadow-[0_18px_45px_-30px_rgba(0,0,0,.35)] transition hover:-translate-y-0.5 hover:shadow-[0_26px_65px_-40px_rgba(0,0,0,.55)]";
        $muted = "text-xs font-semibold text-slate-600";
        $big = "mt-3 text-3xl font-semibold tracking-tight text-slate-900 tabular-nums";
    ?>

    <div class="mt-6 grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-5 gap-4">

        
        <div class="<?php echo e($statCard); ?>">
            <div class="pointer-events-none absolute inset-0">
                <div class="absolute -top-20 -right-20 h-44 w-44 rounded-full blur-2xl bg-emerald-200/70"></div>
                <div class="absolute -bottom-24 -left-24 h-56 w-56 rounded-full blur-2xl bg-emerald-100/80"></div>
            </div>

            <div class="relative flex items-start justify-between gap-3">
                <div class="min-w-0">
                    <div class="<?php echo e($muted); ?>">Élèves</div>
                    <div class="<?php echo e($big); ?>"><?php echo e($studentsCount); ?></div>
                    <div class="mt-2 text-xs text-slate-500">Effectif total</div>
                </div>

                <div class="h-11 w-11 rounded-2xl bg-emerald-600 text-white grid place-items-center shadow-sm shadow-emerald-700/20">
                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none">
                        <path d="M16 21v-2a4 4 0 00-4-4H6a4 4 0 00-4 4v2" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
                        <path d="M9 11a4 4 0 100-8 4 4 0 000 8z" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
                        <path d="M22 21v-2a4 4 0 00-3-3.87" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
                        <path d="M16 3.13a4 4 0 010 7.75" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
                    </svg>
                </div>
            </div>
        </div>

        
        <div class="<?php echo e($statCard); ?>">
            <div class="pointer-events-none absolute inset-0">
                <div class="absolute -top-20 -right-20 h-44 w-44 rounded-full blur-2xl bg-indigo-200/70"></div>
                <div class="absolute -bottom-24 -left-24 h-56 w-56 rounded-full blur-2xl bg-indigo-100/80"></div>
            </div>

            <div class="relative flex items-start justify-between gap-3">
                <div class="min-w-0">
                    <div class="<?php echo e($muted); ?>">Classes</div>
                    <div class="<?php echo e($big); ?>"><?php echo e($classroomsCount); ?></div>
                    <div class="mt-2 text-xs text-slate-500">Structure actuelle</div>
                </div>

                <div class="h-11 w-11 rounded-2xl bg-indigo-600 text-white grid place-items-center shadow-sm shadow-indigo-700/20">
                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none">
                        <path d="M3 7h18" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
                        <path d="M6 7v14" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
                        <path d="M18 7v14" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
                        <path d="M6 21h12" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
                        <path d="M9 11h6" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
                        <path d="M9 15h6" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
                    </svg>
                </div>
            </div>
        </div>

        
        <div class="<?php echo e($statCard); ?>">
            <div class="pointer-events-none absolute inset-0">
                <div class="absolute -top-20 -right-20 h-44 w-44 rounded-full blur-2xl bg-sky-200/70"></div>
                <div class="absolute -bottom-24 -left-24 h-56 w-56 rounded-full blur-2xl bg-sky-100/80"></div>
            </div>

            <div class="relative flex items-start justify-between gap-3">
                <div class="min-w-0">
                    <div class="<?php echo e($muted); ?>">Utilisateurs</div>
                    <div class="<?php echo e($big); ?>"><?php echo e($usersCount); ?></div>

                    <div class="mt-2 flex flex-wrap gap-2">
                        <span class="inline-flex items-center gap-1 rounded-full border border-black/5 bg-white/70 px-2.5 py-1 text-[11px] font-semibold text-slate-700">
                            Parents: <span class="tabular-nums"><?php echo e($parentsCount); ?></span>
                        </span>
                        <span class="inline-flex items-center gap-1 rounded-full border border-black/5 bg-white/70 px-2.5 py-1 text-[11px] font-semibold text-slate-700">
                            Ens.: <span class="tabular-nums"><?php echo e($teachersCount); ?></span>
                        </span>
                    </div>
                </div>

                <div class="h-11 w-11 rounded-2xl bg-sky-600 text-white grid place-items-center shadow-sm shadow-sky-700/20">
                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none">
                        <path d="M20 21v-2a4 4 0 00-4-4H8a4 4 0 00-4 4v2" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
                        <path d="M12 11a4 4 0 100-8 4 4 0 000 8z" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
                    </svg>
                </div>
            </div>
        </div>

        
        <div class="<?php echo e($statCard); ?>">
            <div class="pointer-events-none absolute inset-0">
                <div class="absolute -top-20 -right-20 h-44 w-44 rounded-full blur-2xl bg-violet-200/70"></div>
                <div class="absolute -bottom-24 -left-24 h-56 w-56 rounded-full blur-2xl bg-violet-100/80"></div>
            </div>

            <div class="relative flex items-start justify-between gap-3">
                <div class="min-w-0">
                    <div class="<?php echo e($muted); ?>">Enseignants</div>
                    <div class="<?php echo e($big); ?>"><?php echo e($teachersCount); ?></div>
                    <div class="mt-2 text-xs text-slate-500">Total enseignants</div>
                </div>

                <div class="h-11 w-11 rounded-2xl bg-violet-600 text-white grid place-items-center shadow-sm shadow-violet-700/20">
                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none">
                        <path d="M22 10L12 5 2 10l10 5 10-5z" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                        <path d="M6 12v5c0 1 3 3 6 3s6-2 6-3v-5" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
                    </svg>
                </div>
            </div>
        </div>

        
        <div class="<?php echo e($statCard); ?> min-w-0">
            <div class="pointer-events-none absolute inset-0">
                <div class="absolute -top-20 -right-20 h-44 w-44 rounded-full blur-2xl bg-amber-200/70"></div>
                <div class="absolute -bottom-24 -left-24 h-56 w-56 rounded-full blur-2xl bg-amber-100/80"></div>
            </div>

            <div class="relative flex items-start justify-between gap-3">
                <div class="min-w-0">
                    <div class="flex items-center gap-2">
                        <div class="<?php echo e($muted); ?>">Revenus du mois</div>
                        <span class="text-[11px] font-semibold text-amber-800 rounded-full border border-amber-200 bg-amber-50 px-2 py-0.5">
                            MAD
                        </span>
                    </div>

                    <div class="mt-3 text-[26px] sm:text-[28px] font-semibold tracking-tight text-slate-900 tabular-nums leading-none whitespace-nowrap">
                        <?php echo e(number_format($revenueThisMonth, 2)); ?>

                    </div>

                    <div class="mt-2 text-xs text-slate-500">
                        Cliquez sur un mois pour voir le détail.
                    </div>
                </div>

                <div class="h-11 w-11 rounded-2xl bg-amber-600 text-white grid place-items-center shadow-sm shadow-amber-700/20">
                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none">
                        <path d="M12 1v22" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
                        <path d="M17 5H9.5a3.5 3.5 0 000 7H14a3.5 3.5 0 010 7H6" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
                    </svg>
                </div>
            </div>

            <div class="relative mt-4 h-1.5 w-full rounded-full bg-black/5 overflow-hidden">
                <div class="h-full w-[65%] rounded-full bg-gradient-to-r from-amber-600 to-amber-400"></div>
            </div>
        </div>
    </div>

    
    <div class="mt-6 grid grid-cols-1 xl:grid-cols-3 gap-6">

        
        <div class="xl:col-span-2 overflow-hidden rounded-[32px] border border-black/5 bg-white shadow-[0_22px_60px_-40px_rgba(0,0,0,.50)]">
            <div class="relative px-6 py-6">
                <div class="absolute inset-0 bg-gradient-to-br from-slate-50 via-white to-slate-100"></div>

                <div class="relative flex items-start justify-between gap-4">
                    <div class="min-w-0">
                        <div class="flex items-center gap-2">
                            <span class="inline-flex h-9 w-9 items-center justify-center rounded-2xl bg-black text-white shadow-sm">
                                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none">
                                    <path d="M4 19V5" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
                                    <path d="M4 19H20" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
                                    <path d="M7 14l3-3 3 2 4-5" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                </svg>
                            </span>
                            <div>
                                <div class="text-sm font-semibold text-slate-900">Revenus (12 derniers mois)</div>
                                <div class="mt-0.5 text-xs text-slate-500">Clique sur un point pour afficher les paiements.</div>
                            </div>
                        </div>
                    </div>

                    <div class="text-xs font-semibold text-slate-600 rounded-full border border-black/5 bg-white/70 px-3 py-1">
                        MAD
                    </div>
                </div>
            </div>

            <div class="px-6 pb-6">
                <div class="h-[340px] rounded-3xl border border-black/5 bg-white p-4 shadow-[0_14px_40px_-28px_rgba(0,0,0,.35)]">
                    <canvas id="revChart"></canvas>
                </div>

                <div class="mt-3 flex flex-wrap items-center gap-2 text-[11px] text-slate-500">
                    <span class="inline-flex items-center gap-2 rounded-full border border-black/5 bg-white px-3 py-1">
                        <span class="h-2 w-2 rounded-full bg-slate-900"></span>
                        Revenus / mois
                    </span>

                    <?php if(!empty($selected)): ?>
                        <span class="inline-flex items-center gap-2 rounded-full border border-emerald-200 bg-emerald-50 px-3 py-1 text-emerald-800">
                            Mois sélectionné: <span class="font-semibold"><?php echo e($selected); ?></span>
                        </span>
                    <?php else: ?>
                        <span class="inline-flex items-center gap-2 rounded-full border border-black/5 bg-white px-3 py-1">
                            Astuce: clique sur نقطة فـ chart باش يبان detail
                        </span>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        
        <div class="rounded-[32px] border border-black/5 bg-white p-6 shadow-[0_22px_60px_-40px_rgba(0,0,0,.50)]">
            <div class="flex items-center justify-between gap-3">
                <div>
                    <div class="text-sm font-semibold text-slate-900">Détails du mois</div>
                    <div class="mt-1 text-xs text-slate-500">
                        <?php if(!empty($selected)): ?>
                            Mois: <span class="font-semibold text-slate-900"><?php echo e($selected); ?></span>
                        <?php else: ?>
                            Clique sur un mois
                        <?php endif; ?>
                    </div>
                </div>

                <?php if(!empty($selected)): ?>
                    <a href="<?php echo e(route('admin.dashboard')); ?>"
                       class="text-xs font-semibold rounded-xl border border-black/10 bg-white px-3 py-1.5 hover:bg-slate-50">
                        Effacer
                    </a>
                <?php endif; ?>
            </div>

            <div class="mt-4 overflow-hidden rounded-2xl border border-black/5">
                <div class="max-h-[360px] overflow-auto">
                    <table class="min-w-full text-sm">
                        <thead class="bg-slate-50/80">
                        <tr class="text-left">
                            <th class="p-3 text-xs font-semibold text-slate-500">Date</th>
                            <th class="p-3 text-xs font-semibold text-slate-500 text-right">Montant</th>
                        </tr>
                        </thead>

                        <tbody class="divide-y divide-black/5">
                        <?php $__empty_1 = true; $__currentLoopData = $monthPayments; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $p): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                            <tr class="hover:bg-slate-50/70">
                                <td class="p-3 text-slate-700">
                                    <?php echo e(\Carbon\Carbon::parse($p->paid_at)->format('d/m/Y')); ?>

                                </td>
                                <td class="p-3 text-right font-semibold text-slate-900 tabular-nums">
                                    <?php echo e(number_format((float)$p->amount, 2)); ?> MAD
                                </td>
                            </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                            <tr>
                                <td colspan="2" class="p-6 text-center text-slate-500">
                                    <?php if(!empty($selected)): ?>
                                        Aucun paiement pour ce mois.
                                    <?php else: ?>
                                        Sélectionne un mois depuis le chart.
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>

            
            <div class="mt-4 text-xs text-slate-500">
                Astuce:chart.
            </div>
        </div>
    </div>

    
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1"></script>

    <script>
        (function () {
            const labels   = <?php echo json_encode($chartLabels, 15, 512) ?>;
            const values   = <?php echo json_encode($chartValues, 15, 512) ?>;
            const monthKey = <?php echo json_encode($chartKeys, 15, 512) ?>; // YYYY-MM

            const canvas = document.getElementById('revChart');
            const ctx = canvas.getContext('2d');

            function makeGradient() {
                const h = canvas.clientHeight || 340;
                const g = ctx.createLinearGradient(0, 0, 0, h);
                g.addColorStop(0, 'rgba(15, 23, 42, 0.25)');
                g.addColorStop(1, 'rgba(15, 23, 42, 0.00)');
                return g;
            }

            const selectedMonth = <?php echo json_encode($selected, 15, 512) ?>;

            const chart = new Chart(ctx, {
                type: 'line',
                data: {
                    labels,
                    datasets: [{
                        data: values,
                        fill: true,
                        backgroundColor: makeGradient(),
                        borderColor: '#0f172a',
                        borderWidth: 3,
                        tension: 0.38,
                        pointRadius: (c) => {
                            const i = c.dataIndex;
                            return (selectedMonth && monthKey[i] === selectedMonth) ? 6 : 4;
                        },
                        pointHoverRadius: 8,
                        pointBorderWidth: 2,
                        pointBorderColor: '#0f172a',
                        pointBackgroundColor: '#ffffff',
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: { display: false },
                        tooltip: {
                            displayColors: false,
                            padding: 12,
                            backgroundColor: 'rgba(15, 23, 42, 0.95)',
                            titleColor: '#fff',
                            bodyColor: '#fff',
                            callbacks: {
                                title: (items) => items?.[0]?.label ?? '',
                                label: (tt) => {
                                    const v = (tt.parsed.y ?? 0);
                                    return v.toFixed(2) + ' MAD';
                                }
                            }
                        }
                    },
                    interaction: { mode: 'nearest', intersect: false },
                    scales: {
                        y: {
                            beginAtZero: true,
                            grid: { color: 'rgba(0,0,0,0.06)' },
                            ticks: { callback: (v) => v + ' MAD' }
                        },
                        x: {
                            grid: { display: false },
                            ticks: { maxRotation: 35, minRotation: 35 }
                        }
                    },
                    onHover: (evt, elements) => {
                        canvas.style.cursor = elements?.length ? 'pointer' : 'default';
                    },
                    onClick: (evt) => {
                        const points = chart.getElementsAtEventForMode(evt, 'nearest', { intersect: false }, true);
                        if (!points.length) return;

                        const idx = points[0].index;
                        const ym = monthKey[idx];

                        const url = new URL(window.location.href);
                        url.searchParams.set('month', ym);
                        window.location.href = url.toString();
                    }
                }
            });

            window.addEventListener('resize', () => {
                chart.data.datasets[0].backgroundColor = makeGradient();
                chart.update('none');
            });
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
<?php /**PATH C:\xampp\htdocs\schoolapp\resources\views\admin\dashboard.blade.php ENDPATH**/ ?>