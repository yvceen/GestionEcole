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
            <h1 class="text-2xl font-semibold tracking-tight text-slate-900">Niveaux</h1>
            <p class="mt-1 text-sm text-slate-500">Gérez Maternel / Primaire / Collège / Lycée…</p>
        </div>
    </div>

    <?php if(session('success')): ?>
        <div class="mt-6 rounded-3xl border border-emerald-200 bg-emerald-50 p-4 text-emerald-900">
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

    <div class="mt-8 grid grid-cols-1 lg:grid-cols-3 gap-6">
        <div class="rounded-[28px] border border-black/5 bg-white p-6">
            <h2 class="text-lg font-semibold text-slate-900">Ajouter un niveau</h2>

            <form method="POST" action="<?php echo e(route('admin.levels.store')); ?>" class="mt-4 space-y-4">
                <?php echo csrf_field(); ?>

                <div>
                    <label class="block text-sm font-semibold mb-1">Nom</label>
                    <input name="name" class="w-full rounded-2xl border-slate-200/70 bg-white/70"
                           placeholder="Ex: Primaire" required>
                </div>

                <div>
                    <label class="block text-sm font-semibold mb-1">Code (optionnel)</label>
                    <input name="code" class="w-full rounded-2xl border-slate-200/70 bg-white/70"
                           placeholder="Ex: PRI">
                </div>

                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-sm font-semibold mb-1">Ordre</label>
                        <input name="sort_order" type="number" class="w-full rounded-2xl border-slate-200/70 bg-white/70" value="0">
                    </div>
                    <div class="flex items-center gap-2 pt-7">
                        <input id="is_active" type="checkbox" name="is_active" value="1" checked class="rounded border-slate-300">
                        <label for="is_active" class="text-sm font-semibold">Actif</label>
                    </div>
                </div>

                <button class="rounded-2xl bg-black px-5 py-2 text-sm font-semibold text-white">
                    Ajouter
                </button>
            </form>
        </div>

        <div class="lg:col-span-2 rounded-[28px] border border-black/5 bg-white overflow-hidden">
            <div class="px-6 py-4 border-b border-black/5">
                <div class="text-sm font-semibold text-slate-900">Liste des niveaux</div>
            </div>

            <div class="p-6">
                <?php if($levels->isEmpty()): ?>
                    <div class="text-sm text-slate-500">Aucun niveau pour le moment.</div>
                <?php else: ?>
                    <div class="space-y-3">
                        <?php $__currentLoopData = $levels; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $lvl): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <div class="rounded-2xl border border-black/5 bg-white/70 px-4 py-3 flex items-center justify-between">
                                <div>
                                    <div class="font-semibold text-slate-900">
                                        <?php echo e($lvl->name); ?>

                                        <?php if($lvl->code): ?>
                                            <span class="text-xs text-slate-500">(<?php echo e($lvl->code); ?>)</span>
                                        <?php endif; ?>
                                    </div>
                                    <div class="text-xs text-slate-500">
                                        Ordre: <?php echo e($lvl->sort_order); ?> • <?php echo e($lvl->is_active ? 'Actif' : 'Inactif'); ?>

                                    </div>
                                </div>

                                <div class="flex items-center gap-2">
                                    <a href="<?php echo e(route('admin.levels.edit', $lvl)); ?>"
                                       class="rounded-2xl border border-slate-200 bg-white px-3 py-1.5 text-sm font-semibold hover:bg-slate-50">
                                        Modifier
                                    </a>

                                    <form method="POST" action="<?php echo e(route('admin.levels.destroy', $lvl)); ?>"
                                          onsubmit="return confirm('Supprimer ce niveau ?')">
                                        <?php echo csrf_field(); ?>
                                        <?php echo method_field('DELETE'); ?>
                                        <button class="rounded-2xl border border-red-200 bg-red-50 px-3 py-1.5 text-sm font-semibold text-red-700 hover:bg-red-100">
                                            Supprimer
                                        </button>
                                    </form>
                                </div>
                            </div>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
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
<?php /**PATH C:\xampp\htdocs\schoolapp\resources\views\admin\levels\index.blade.php ENDPATH**/ ?>