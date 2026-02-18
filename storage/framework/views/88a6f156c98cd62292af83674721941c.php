<?php if (isset($component)) { $__componentOriginal92475441c40768bbc1a643da1d2da6b5 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal92475441c40768bbc1a643da1d2da6b5 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.director-layout','data' => ['title' => 'Fiche élève']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('director-layout'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => 'Fiche élève']); ?>
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-semibold text-slate-900"><?php echo e($student->full_name); ?></h1>
            <p class="text-sm text-slate-500 mt-1">
                Classe: <span class="font-semibold text-slate-900"><?php echo e($student->classroom?->name ?? '-'); ?></span>
            </p>
        </div>

        <a href="<?php echo e(route('director.students.index')); ?>"
           class="text-sm font-semibold text-slate-700 hover:underline">
            ← Retour
        </a>
    </div>

    <div class="mt-6 grid grid-cols-1 lg:grid-cols-2 gap-4">
        <div class="rounded-[28px] border border-black/10 bg-white/80 p-5">
            <div class="text-sm font-semibold text-slate-900 mb-3">Notes</div>

            <?php $__empty_1 = true; $__currentLoopData = $student->grades; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $g): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <div class="flex items-center justify-between py-2 border-b border-black/5">
                    <div class="text-sm text-slate-700"><?php echo e($g->subject?->name ?? '-'); ?></div>
                    <div class="text-sm font-semibold text-slate-900"><?php echo e($g->score); ?>/<?php echo e($g->max_score); ?></div>
                </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <div class="text-sm text-slate-500">Aucune note.</div>
            <?php endif; ?>
        </div>

        <div class="rounded-[28px] border border-black/10 bg-white/80 p-5">
            <div class="text-sm font-semibold text-slate-900 mb-3">Absences</div>

            <?php $__empty_1 = true; $__currentLoopData = $student->attendances; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $a): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <div class="flex items-center justify-between py-2 border-b border-black/5">
                    <div class="text-sm text-slate-700"><?php echo e($a->date->format('Y-m-d')); ?></div>
                    <div class="text-xs font-semibold px-3 py-1 rounded-full
                        <?php echo e($a->status === 'absent' ? 'bg-red-100 text-red-700' : ($a->status === 'late' ? 'bg-amber-100 text-amber-700' : 'bg-emerald-100 text-emerald-700')); ?>">
                        <?php echo e(strtoupper($a->status)); ?>

                    </div>
                </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <div class="text-sm text-slate-500">Aucune absence.</div>
            <?php endif; ?>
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
<?php /**PATH C:\xampp\htdocs\schoolapp\resources\views\director\students\fiche.blade.php ENDPATH**/ ?>