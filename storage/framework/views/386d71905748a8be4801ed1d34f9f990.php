<?php if (isset($component)) { $__componentOriginale0f1cdd055772eb1d4a99981c240763e = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginale0f1cdd055772eb1d4a99981c240763e = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.admin-layout','data' => ['title' => 'Reçu']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('admin-layout'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => 'Reçu']); ?>
    <div class="flex items-start justify-between gap-4">
        <div>
            <h1 class="text-2xl font-semibold tracking-tight text-slate-900">Reçu</h1>
            <p class="mt-1 text-sm text-slate-500">Preuve de paiement imprimable.</p>
        </div>

        <div class="flex items-center gap-3">
            <button onclick="window.print()"
                    class="rounded-2xl bg-black px-4 py-2 text-sm font-semibold text-white hover:bg-slate-900">
                Imprimer
            </button>
            <a href="<?php echo e(route('admin.finance.index')); ?>"
               class="text-sm font-semibold text-slate-700 hover:underline">← Retour</a>
        </div>
    </div>

    <?php
        $payments = $receipt->payments ?? collect();
        $total = (float) ($receipt->total_amount ?? $payments->sum('amount'));
        $parentName = $receipt->parent?->name ?? ($payments->first()?->student?->parentUser?->name ?? '—');
        $parentEmail = $receipt->parent?->email ?? ($payments->first()?->student?->parentUser?->email ?? null);

        // months unique (YYYY-MM)
        $months = $payments->map(function($p){
            return optional($p->period_month)->format('Y-m');
        })->filter()->unique()->values();
    ?>

    <div class="mt-8 rounded-[28px] border border-white/60 bg-white/70 backdrop-blur-2xl p-6 shadow-[0_20px_40px_-20px_rgba(0,0,0,0.25)]">
        <div class="flex items-start justify-between">
            <div>
                <div class="text-lg font-semibold text-slate-900">SchoolApp</div>
                <div class="text-sm text-slate-500">Reçu officiel</div>
            </div>
            <div class="text-right">
                <div class="text-sm font-semibold text-slate-900"><?php echo e($receipt->receipt_number); ?></div>
                <div class="text-xs text-slate-500"><?php echo e(optional($receipt->issued_at)->format('Y-m-d H:i')); ?></div>
            </div>
        </div>

        <div class="mt-6 grid grid-cols-1 md:grid-cols-2 gap-4">
            <div class="rounded-2xl border border-slate-200 bg-white p-4">
                <div class="text-xs text-slate-500">Parent</div>
                <div class="mt-1 text-base font-semibold text-slate-900"><?php echo e($parentName); ?></div>
                <?php if($parentEmail): ?>
                    <div class="text-xs text-slate-500"><?php echo e($parentEmail); ?></div>
                <?php endif; ?>

                <div class="mt-4 text-xs text-slate-500">Mois payés</div>
                <div class="mt-1 flex flex-wrap gap-2">
                    <?php $__empty_1 = true; $__currentLoopData = $months; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $m): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <span class="inline-flex items-center rounded-full border border-slate-200 bg-slate-50 px-3 py-1 text-xs font-semibold text-slate-900">
                            <?php echo e($m); ?>

                        </span>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <span class="text-sm text-slate-500">—</span>
                    <?php endif; ?>
                </div>
            </div>

            <div class="rounded-2xl border border-slate-200 bg-white p-4">
                <div class="text-xs text-slate-500">Montant payé</div>
                <div class="mt-1 text-2xl font-semibold text-slate-900"><?php echo e(number_format($total, 2)); ?> MAD</div>

                <div class="mt-3 text-xs text-slate-500">Méthode</div>
                <div class="mt-1 text-sm font-semibold text-slate-900"><?php echo e(strtoupper($receipt->method ?? ($payments->first()?->method ?? '—'))); ?></div>

                <div class="mt-3 text-xs text-slate-500">Reçu par</div>
                <div class="mt-1 text-sm font-semibold text-slate-900">
                    <?php echo e($receipt->receivedBy?->name ?? ('Admin #' . ($receipt->received_by_admin_user_id ?? '—'))); ?>

                </div>
            </div>
        </div>

        <div class="mt-6 rounded-2xl border border-slate-200 bg-white p-4">
            <div class="text-sm font-semibold text-slate-900">Détails des paiements</div>

            <div class="mt-4 overflow-x-auto">
                <table class="w-full text-sm">
                    <thead class="text-xs text-slate-500">
                        <tr class="border-b">
                            <th class="py-2 text-left">Élève</th>
                            <th class="py-2 text-left">Classe</th>
                            <th class="py-2 text-left">Mois</th>
                            <th class="py-2 text-right">Montant</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $__empty_1 = true; $__currentLoopData = $payments; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $p): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                            <tr class="border-b last:border-0">
                                <td class="py-2 font-semibold text-slate-900">
                                    <?php echo e($p->student?->full_name ?? '—'); ?>

                                </td>
                                <td class="py-2 text-slate-700">
                                    <?php echo e($p->student?->classroom?->name ?? '—'); ?>

                                </td>
                                <td class="py-2 text-slate-700">
                                    <?php echo e(optional($p->period_month)->format('Y-m') ?? '—'); ?>

                                </td>
                                <td class="py-2 text-right font-semibold text-slate-900">
                                    <?php echo e(number_format((float)$p->amount, 2)); ?> MAD
                                </td>
                            </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                            <tr>
                                <td colspan="4" class="py-6 text-center text-slate-500">Aucun paiement trouvé pour ce reçu.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>

            <?php if(!empty($receipt->note)): ?>
                <div class="mt-4 text-xs text-slate-500">
                    <span class="font-semibold text-slate-900">Note:</span> <?php echo e($receipt->note); ?>

                </div>
            <?php endif; ?>
        </div>

        <div class="mt-6 text-xs text-slate-500 flex items-center justify-between">
            <div>Merci</div>
            <div><?php echo e(config('app.name')); ?></div>
        </div>
    </div>

    <style>
        @media print {
            nav, aside, .no-print { display: none !important; }
            body { background: white !important; }
        }
    </style>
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
<?php /**PATH C:\xampp\htdocs\schoolapp\resources\views\admin\finance\receipt.blade.php ENDPATH**/ ?>