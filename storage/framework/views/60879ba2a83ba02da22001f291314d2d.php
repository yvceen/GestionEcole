<?php if (isset($component)) { $__componentOriginal92475441c40768bbc1a643da1d2da6b5 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal92475441c40768bbc1a643da1d2da6b5 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.director-layout','data' => ['title' => 'Rapports pédagogiques']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('director-layout'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => 'Rapports pédagogiques']); ?>
    <div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
        <div>
            <h1 class="text-2xl font-semibold tracking-tight text-slate-900">Rapports mensuels</h1>
            <p class="mt-1 text-sm text-slate-500">Suivi pédagogique par mois : activités, difficultés, recommandations.</p>
        </div>

        <a href="<?php echo e(route('director.reports.create')); ?>"
           class="rounded-2xl bg-black px-5 py-2.5 text-sm font-semibold text-white hover:bg-slate-900">
            + Nouveau rapport
        </a>
    </div>

    <?php if(session('success')): ?>
        <div class="mt-6 rounded-3xl border border-emerald-200 bg-emerald-50 p-4 text-emerald-900">
            <?php echo e(session('success')); ?>

        </div>
    <?php endif; ?>

    <div class="mt-6 overflow-hidden rounded-[28px] border border-black/10 bg-white/80 shadow-sm">
        <div class="border-b border-black/10 bg-white/60 px-5 py-4 flex items-center justify-between">
            <div class="text-sm font-semibold text-slate-900">Historique</div>
            <div class="text-xs text-slate-500">Éléments : <span class="font-semibold text-slate-900"><?php echo e(count($items ?? [])); ?></span></div>
        </div>

        <div class="overflow-x-auto">
            <table class="min-w-full text-sm">
                <thead class="bg-slate-50/80">
                    <tr class="text-left border-b border-black/5">
                        <th class="p-4 text-xs font-semibold text-slate-500">Mois</th>
                        <th class="p-4 text-xs font-semibold text-slate-500">Résumé</th>
                        <th class="p-4 text-xs font-semibold text-slate-500">Créé le</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-black/5">
                    <?php $__empty_1 = true; $__currentLoopData = ($items ?? []); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $it): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <tr class="hover:bg-slate-50/70 transition">
                            <td class="p-4 font-semibold text-slate-900"><?php echo e($it->month ?? '—'); ?></td>
                            <td class="p-4 text-slate-700"><div class="line-clamp-2"><?php echo e($it->summary ?? '—'); ?></div></td>
                            <td class="p-4 text-slate-700"><?php echo e(optional($it->created_at)->format('d/m/Y') ?? '—'); ?></td>
                        </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <tr><td colspan="3" class="p-10 text-center text-slate-500">Aucun rapport.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
 <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal92475441c40768bbc1a643da1d2da6b5)): ?>
<?php $attributes = $__attributesOriginal92475441c40768bbc1a643da1d2da6b5; ?>
<?php unset($__attributesOriginal92475441c40768bbc1a643da1d2da6b5); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal92475441c40768bbc1a643da1d2da6b5)): ?>
<?php $component = $__componentOriginal92475441c40768bbc1a643da1d2da6b5; ?>
<?php unset($__componentOriginal92475441c40768bbc1a643da1d2da6b5); ?>
<?php endif; ?>
<?php /**PATH C:\xampp\htdocs\schoolapp\resources\views\director\reports\index.blade.php ENDPATH**/ ?>