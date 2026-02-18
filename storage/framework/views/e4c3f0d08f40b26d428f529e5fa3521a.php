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
    <div class="flex items-start justify-between gap-4">
        <div>
            <h1 class="text-2xl font-semibold tracking-tight text-slate-900">Modifier niveau</h1>
            <p class="mt-1 text-sm text-slate-500"><?php echo e($level->name); ?></p>
        </div>

        <a href="<?php echo e(route('admin.levels.index')); ?>" class="text-sm font-semibold text-slate-700 hover:underline">← Retour</a>
    </div>

    <?php if($errors->any()): ?>
        <div class="mt-6 rounded-3xl border border-red-200 bg-red-50 p-4 text-red-900">
            <ul class="list-disc ml-5">
                <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $e): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><li><?php echo e($e); ?></li><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </ul>
        </div>
    <?php endif; ?>

    <form method="POST" action="<?php echo e(route('admin.levels.update', $level)); ?>"
          class="mt-8 rounded-[28px] border border-white/60 bg-white/70 backdrop-blur-2xl p-6 space-y-4">
        <?php echo csrf_field(); ?>
        <?php echo method_field('PUT'); ?>

        <div>
            <label class="block text-sm font-semibold mb-1">Nom</label>
            <input name="name" class="w-full rounded-2xl border-slate-200/70 bg-white/70"
                   value="<?php echo e(old('name', $level->name)); ?>" required>
        </div>

        <div>
            <label class="block text-sm font-semibold mb-1">Code</label>
            <input name="code" class="w-full rounded-2xl border-slate-200/70 bg-white/70"
                   value="<?php echo e(old('code', $level->code)); ?>">
        </div>

        <div class="grid grid-cols-2 gap-3">
            <div>
                <label class="block text-sm font-semibold mb-1">Ordre</label>
                <input name="sort_order" type="number" class="w-full rounded-2xl border-slate-200/70 bg-white/70"
                       value="<?php echo e(old('sort_order', $level->sort_order)); ?>">
            </div>

            <div class="flex items-center gap-2 pt-7">
                <input id="is_active" type="checkbox" name="is_active" value="1"
                       class="rounded border-slate-300"
                       <?php echo e(old('is_active', $level->is_active) ? 'checked' : ''); ?>>
                <label for="is_active" class="text-sm font-semibold">Actif</label>
            </div>
        </div>

        <div class="pt-2 flex items-center justify-end gap-3">
            <a href="<?php echo e(route('admin.levels.index')); ?>"
               class="rounded-2xl border border-slate-200 bg-white px-4 py-2 text-sm font-semibold hover:bg-slate-50">
                Annuler
            </a>
            <button class="rounded-2xl bg-black px-5 py-2 text-sm font-semibold text-white">
                Enregistrer
            </button>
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
<?php /**PATH C:\xampp\htdocs\schoolapp\resources\views\admin\levels\edit.blade.php ENDPATH**/ ?>