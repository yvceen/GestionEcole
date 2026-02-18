<?php if (isset($component)) { $__componentOriginale0f1cdd055772eb1d4a99981c240763e = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginale0f1cdd055772eb1d4a99981c240763e = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.admin-layout','data' => ['title' => 'Tarifs Parent']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('admin-layout'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => 'Tarifs Parent']); ?>
    <div class="flex items-start justify-between gap-4">
        <div>
            <h1 class="text-2xl font-semibold tracking-tight text-slate-900">Tarifs — <?php echo e($parent->name); ?></h1>
            <p class="mt-1 text-sm text-slate-500">
                Définissez les montants par enfant (Scolarité/Transport/Cantine mensuels + Assurance annuelle).
            </p>
        </div>

        <a href="<?php echo e(route('admin.parents.index')); ?>"
           class="rounded-2xl border border-slate-200 bg-white/70 px-4 py-2 text-sm font-semibold text-slate-800 hover:bg-white transition">
            ← Retour
        </a>
    </div>

    <?php if(session('success')): ?>
        <div class="mt-6 rounded-3xl border border-emerald-200 bg-emerald-50 p-4 text-emerald-900 shadow-sm">
            <?php echo e(session('success')); ?>

        </div>
    <?php endif; ?>

    <?php if($errors->any()): ?>
        <div class="mt-6 rounded-3xl border border-red-200 bg-red-50 p-4 text-red-900">
            <ul class="list-disc ml-5">
                <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $e): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><li><?php echo e($e); ?></li><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </ul>
        </div>
    <?php endif; ?>

    <form method="POST" action="<?php echo e(route('admin.parents.fees.update', $parent)); ?>" class="mt-6">
        <?php echo csrf_field(); ?>
        <?php echo method_field('PUT'); ?>

        <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
            <div class="border-b border-slate-200 p-4">
                <div class="text-sm font-semibold text-slate-900">Enfants</div>
                <div class="text-xs text-slate-500">Remplissez les montants puis “Enregistrer”.</div>
            </div>

            <div class="overflow-x-auto">
                <table class="min-w-full text-sm">
                    <thead class="bg-slate-50">
                        <tr class="text-left">
                            <th class="p-4">Élève</th>
                            <th class="p-4">Classe</th>
                            <th class="p-4">Scolarité /mois</th>
                            <th class="p-4">Transport /mois</th>
                            <th class="p-4">Cantine /mois</th>
                            <th class="p-4">Assurance /an</th>
                            <th class="p-4">Début (mois)</th>
                            <th class="p-4">Note</th>
                        </tr>
                    </thead>

                    <tbody>
                        <?php $__currentLoopData = $students; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $s): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <?php
                                $f = $fees[$s->id] ?? null;
                            ?>
                            <tr class="border-t border-slate-100 hover:bg-slate-50">
                                <td class="p-4 font-semibold text-slate-900">
                                    <?php echo e($s->full_name); ?>

                                    <div class="text-xs text-slate-500">ID: <?php echo e($s->id); ?></div>
                                </td>

                                <td class="p-4 text-slate-700">
                                    <?php echo e($s->classroom?->name ?? '—'); ?>

                                </td>

                                <td class="p-4">
                                    <input type="number" step="0.01"
                                           name="fees[<?php echo e($s->id); ?>][tuition_monthly]"
                                           value="<?php echo e(old("fees.$s->id.tuition_monthly", $f->tuition_monthly ?? 0)); ?>"
                                           class="w-32 rounded-xl border-slate-200 bg-white/70 focus:border-slate-900 focus:ring-slate-900" />
                                </td>

                                <td class="p-4">
                                    <input type="number" step="0.01"
                                           name="fees[<?php echo e($s->id); ?>][transport_monthly]"
                                           value="<?php echo e(old("fees.$s->id.transport_monthly", $f->transport_monthly ?? 0)); ?>"
                                           class="w-32 rounded-xl border-slate-200 bg-white/70 focus:border-slate-900 focus:ring-slate-900" />
                                </td>

                                <td class="p-4">
                                    <input type="number" step="0.01"
                                           name="fees[<?php echo e($s->id); ?>][canteen_monthly]"
                                           value="<?php echo e(old("fees.$s->id.canteen_monthly", $f->canteen_monthly ?? 0)); ?>"
                                           class="w-32 rounded-xl border-slate-200 bg-white/70 focus:border-slate-900 focus:ring-slate-900" />
                                </td>

                                <td class="p-4">
                                    <input type="number" step="0.01"
                                           name="fees[<?php echo e($s->id); ?>][insurance_yearly]"
                                           value="<?php echo e(old("fees.$s->id.insurance_yearly", $f->insurance_yearly ?? 0)); ?>"
                                           class="w-32 rounded-xl border-slate-200 bg-white/70 focus:border-slate-900 focus:ring-slate-900" />
                                </td>

                                <td class="p-4">
                                    <input type="number" min="1" max="12"
                                           name="fees[<?php echo e($s->id); ?>][starts_month]"
                                           value="<?php echo e(old("fees.$s->id.starts_month", $f->starts_month ?? 9)); ?>"
                                           class="w-24 rounded-xl border-slate-200 bg-white/70 focus:border-slate-900 focus:ring-slate-900" />
                                </td>

                                <td class="p-4">
                                    <input type="text"
                                           name="fees[<?php echo e($s->id); ?>][notes]"
                                           value="<?php echo e(old("fees.$s->id.notes", $f->notes ?? '')); ?>"
                                           placeholder="Optionnel"
                                           class="w-56 rounded-xl border-slate-200 bg-white/70 focus:border-slate-900 focus:ring-slate-900" />
                                </td>
                            </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

                        <?php if($students->count() === 0): ?>
                            <tr>
                                <td colspan="8" class="p-8 text-center text-slate-500">
                                    Aucun élève pour ce parent.
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>

            <div class="p-4 flex items-center justify-end gap-3">
                <a href="<?php echo e(route('admin.parents.index')); ?>"
                   class="rounded-2xl border border-slate-200 bg-white/70 px-4 py-2 text-sm font-semibold text-slate-800 hover:bg-white transition">
                    Annuler
                </a>
                <button class="rounded-2xl bg-black px-5 py-2 text-sm font-semibold text-white hover:bg-slate-900 transition">
                    Enregistrer
                </button>
            </div>
        </div>
    </form>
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
<?php /**PATH C:\xampp\htdocs\schoolapp\resources\views\parent\fees.blade.php ENDPATH**/ ?>