<?php if (isset($component)) { $__componentOriginale0f1cdd055772eb1d4a99981c240763e = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginale0f1cdd055772eb1d4a99981c240763e = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.admin-layout','data' => ['title' => 'Niveaux']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('admin-layout'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => 'Niveaux']); ?>
    <h1 class="text-2xl font-semibold text-slate-900">Créer un niveau</h1>

    <?php if($errors->any()): ?>
        <div class="mt-6 rounded-2xl border border-red-200 bg-red-50 p-4 text-red-900">
            <ul class="list-disc ml-5">
                <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $e): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><li><?php echo e($e); ?></li><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </ul>
        </div>
    <?php endif; ?>

    <form method="POST" action="<?php echo e(route('admin.levels.store')); ?>"
          class="mt-6 space-y-4 rounded-2xl border border-slate-200 bg-white p-6">
        <?php echo csrf_field(); ?>

        <div>
            <label class="block text-sm font-semibold mb-1">Nom</label>
            <input name="name" value="<?php echo e(old('name')); ?>"
                   class="w-full rounded-xl border border-slate-200 px-4 py-2" required>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
                <label class="block text-sm font-semibold mb-1">Code (optionnel)</label>
                <input name="code" value="<?php echo e(old('code')); ?>"
                       class="w-full rounded-xl border border-slate-200 px-4 py-2">
            </div>
            <div>
                <label class="block text-sm font-semibold mb-1">Ordre</label>
                <input type="number" name="sort_order" value="<?php echo e(old('sort_order', 0)); ?>"
                       class="w-full rounded-xl border border-slate-200 px-4 py-2">
            </div>
        </div>

        <div class="flex items-center
<?php /**PATH C:\xampp\htdocs\schoolapp\resources\views\admin\levels\create.blade.php ENDPATH**/ ?>