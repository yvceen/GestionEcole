<?php if (isset($component)) { $__componentOriginale0f1cdd055772eb1d4a99981c240763e = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginale0f1cdd055772eb1d4a99981c240763e = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.admin-layout','data' => ['title' => 'Devoirs']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('admin-layout'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => 'Devoirs']); ?>
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-semibold text-slate-900">Devoirs</h1>
            <p class="mt-1 text-sm text-slate-500">Devoirs de l'ecole.</p>
        </div>
        <a href="<?php echo e(route('admin.homeworks.create')); ?>" class="rounded-xl bg-slate-900 px-4 py-2 text-sm font-semibold text-white hover:bg-black">
            Nouveau devoir
        </a>
    </div>

    <form method="GET" class="mt-4">
        <input name="q" value="<?php echo e($q); ?>" placeholder="Rechercher..." class="w-full max-w-sm rounded-xl border-black/10">
    </form>

    <div class="mt-6 space-y-3">
        <?php $__empty_1 = true; $__currentLoopData = $homeworks; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $hw): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <div class="rounded-2xl border border-black/10 bg-white p-4">
                <div class="text-base font-semibold text-slate-900"><?php echo e($hw->title); ?></div>
                <div class="mt-1 text-xs text-slate-500">
                    <?php echo e($hw->classroom?->name ?? '-'); ?>

                    <?php if($hw->due_at): ?>
                        - Echeance <?php echo e($hw->due_at->format('Y-m-d H:i')); ?>

                    <?php endif; ?>
                </div>
            </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <div class="rounded-2xl border border-black/10 bg-white p-4 text-sm text-slate-600">Aucun devoir.</div>
        <?php endif; ?>
    </div>

    <div class="mt-6"><?php echo e($homeworks->links()); ?></div>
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
<?php /**PATH C:\xampp\htdocs\schoolapp\resources\views\admin\homeworks\index.blade.php ENDPATH**/ ?>