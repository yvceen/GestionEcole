<?php if (isset($component)) { $__componentOriginale0f1cdd055772eb1d4a99981c240763e = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginale0f1cdd055772eb1d4a99981c240763e = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.admin-layout','data' => ['title' => 'Classes']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('admin-layout'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => 'Classes']); ?>
    <div class="flex items-start justify-between gap-4">
        <div>
            <h1 class="text-2xl font-semibold tracking-tight text-slate-900">Créer une classe</h1>
            <p class="mt-1 text-sm text-slate-500">Ajoutez une classe (et niveau si besoin).</p>
        </div>
        <a href="<?php echo e(route('admin.classrooms.index')); ?>" class="text-sm font-semibold text-slate-700 hover:underline">← Retour</a>
    </div>

    <?php if($errors->any()): ?>
        <div class="mt-6 rounded-3xl border border-red-200 bg-red-50 p-4 text-red-900">
            <ul class="list-disc ml-5">
                <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $e): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><li><?php echo e($e); ?></li><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </ul>
        </div>
    <?php endif; ?>

    <form method="POST" action="<?php echo e(route('admin.classrooms.store')); ?>"
          class="mt-8 rounded-[28px] border border-white/60 bg-white/70 backdrop-blur-2xl p-6 space-y-5">
        <?php echo csrf_field(); ?>

        <?php if($levels->isEmpty()): ?>
            <div class="rounded-2xl border border-amber-200 bg-amber-50 p-4 text-amber-900 text-sm">
                ⚠️ ما كاين حتى Niveau. تقدر تزيد “level_name” هنا مباشرة.
            </div>
        <?php endif; ?>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
                <label class="block text-sm font-semibold mb-1">Niveau</label>
                <select name="level_id" class="w-full rounded-2xl border-slate-200/70 bg-white/70">
                    <option value="">— (optionnel) —</option>
                    <?php $__currentLoopData = $levels; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $lvl): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option value="<?php echo e($lvl->id); ?>" <?php if(old('level_id') == $lvl->id): echo 'selected'; endif; ?>>
                            <?php echo e($lvl->name); ?> <?php echo e($lvl->code ? "({$lvl->code})" : ''); ?>

                        </option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </select>
                <div class="mt-2 text-xs text-slate-500">إذا ما تختارش مستوى، تقدر تكتب واحد جديد فالخانة اللي تحت.</div>
            </div>

            <div>
                <label class="block text-sm font-semibold mb-1">Ou créer niveau (level_name)</label>
                <input name="level_name" class="w-full rounded-2xl border-slate-200/70 bg-white/70"
                       value="<?php echo e(old('level_name')); ?>" placeholder="Ex: Primaire">
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
                <label class="block text-sm font-semibold mb-1">Nom de la classe</label>
                <input name="name" class="w-full rounded-2xl border-slate-200/70 bg-white/70"
                       value="<?php echo e(old('name')); ?>" placeholder="Ex: CE1" required>
            </div>

            <div>
                <label class="block text-sm font-semibold mb-1">Section (optionnel)</label>
                <input name="section" class="w-full rounded-2xl border-slate-200/70 bg-white/70"
                       value="<?php echo e(old('section')); ?>" placeholder="Ex: A / B / C">
            </div>
        </div>

        <div class="grid grid-cols-2 gap-4">
            <div>
                <label class="block text-sm font-semibold mb-1">Ordre</label>
                <input name="sort_order" type="number"
                       class="w-full rounded-2xl border-slate-200/70 bg-white/70"
                       value="<?php echo e(old('sort_order', 0)); ?>">
            </div>

            <div class="flex items-center gap-2 pt-7">
                <input id="is_active" type="checkbox" name="is_active" value="1"
                       class="rounded border-slate-300" checked>
                <label for="is_active" class="text-sm font-semibold">Actif</label>
            </div>
        </div>

        <div class="pt-2 flex items-center justify-end gap-3">
            <a href="<?php echo e(route('admin.classrooms.index')); ?>"
               class="rounded-2xl border border-slate-200 bg-white px-4 py-2 text-sm font-semibold hover:bg-slate-50">
                Annuler
            </a>
            <button class="rounded-2xl bg-black px-5 py-2 text-sm font-semibold text-white">
                Créer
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
<?php /**PATH C:\xampp\htdocs\schoolapp\resources\views\admin\classrooms\create.blade.php ENDPATH**/ ?>