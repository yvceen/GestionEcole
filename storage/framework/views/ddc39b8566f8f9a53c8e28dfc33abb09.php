<?php if (isset($component)) { $__componentOriginale0f1cdd055772eb1d4a99981c240763e = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginale0f1cdd055772eb1d4a99981c240763e = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.admin-layout','data' => ['title' => 'Structure scolaire']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('admin-layout'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => 'Structure scolaire']); ?>
    <div class="flex items-start justify-between gap-4">
        <div>
            <h1 class="text-2xl font-semibold tracking-tight text-slate-900">Structure scolaire</h1>
            <p class="mt-1 text-sm text-slate-500">
                Ajouter des niveaux et des classes بسهولة، ومن هنا غادي يتعمّر dropdown ديال classes فـ élèves.
            </p>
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

    <div class="mt-8 grid grid-cols-1 lg:grid-cols-2 gap-6">
        
        <div class="rounded-[28px] border border-black/5 bg-white p-6 shadow-[0_18px_45px_-30px_rgba(0,0,0,.35)]">
            <div class="flex items-center justify-between">
                <h2 class="text-lg font-semibold text-slate-900">Niveaux</h2>
            </div>

            <form method="POST" action="<?php echo e(route('admin.structure.levels.store')); ?>" class="mt-4 grid grid-cols-1 md:grid-cols-3 gap-3">
                <?php echo csrf_field(); ?>
                <div>
                    <label class="block text-xs font-semibold text-slate-600 mb-1">Code</label>
                    <input name="code" value="<?php echo e(old('code')); ?>"
                           class="w-full rounded-2xl border-slate-200/70 bg-white/70 focus:border-slate-900 focus:ring-slate-900"
                           placeholder="MAT / PRI / COL / LYC" required>
                </div>
                <div class="md:col-span-2">
                    <label class="block text-xs font-semibold text-slate-600 mb-1">Nom</label>
                    <input name="name" value="<?php echo e(old('name')); ?>"
                           class="w-full rounded-2xl border-slate-200/70 bg-white/70 focus:border-slate-900 focus:ring-slate-900"
                           placeholder="Maternelle / Primaire ..." required>
                </div>

                <div class="md:col-span-3 flex justify-end">
                    <button class="rounded-2xl bg-black px-5 py-2 text-sm font-semibold text-white hover:bg-slate-900">
                        + Ajouter niveau
                    </button>
                </div>
            </form>

            <div class="mt-6 space-y-2">
                <?php $__empty_1 = true; $__currentLoopData = $levels; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $lvl): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <div class="rounded-2xl border border-slate-200/70 bg-slate-50 px-4 py-3 flex items-center justify-between">
                        <div>
                            <div class="text-sm font-semibold text-slate-900"><?php echo e($lvl->name); ?></div>
                            <div class="text-xs text-slate-500">Code: <?php echo e($lvl->code); ?> • Classes: <?php echo e($lvl->classrooms->count()); ?></div>
                        </div>
                        <div class="text-xs text-slate-500">Ordre: <?php echo e($lvl->sort_order); ?></div>
                    </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <div class="text-sm text-slate-500">Aucun niveau. Ajoute un niveau pour commencer.</div>
                <?php endif; ?>
            </div>
        </div>

        
        <div class="rounded-[28px] border border-black/5 bg-white p-6 shadow-[0_18px_45px_-30px_rgba(0,0,0,.35)]">
            <div class="flex items-center justify-between">
                <h2 class="text-lg font-semibold text-slate-900">Classes</h2>
            </div>

            <form method="POST" action="<?php echo e(route('admin.structure.classrooms.store')); ?>" class="mt-4 space-y-3">
                <?php echo csrf_field(); ?>

                <div>
                    <label class="block text-xs font-semibold text-slate-600 mb-1">Niveau</label>
                    <select name="level_id"
                            class="w-full rounded-2xl border-slate-200/70 bg-white/70 focus:border-slate-900 focus:ring-slate-900"
                            required>
                        <option value="">— Choisir niveau —</option>
                        <?php $__currentLoopData = $levels; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $lvl): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <option value="<?php echo e($lvl->id); ?>" <?php if(old('level_id') == $lvl->id): echo 'selected'; endif; ?>>
                                <?php echo e($lvl->name); ?> (<?php echo e($lvl->code); ?>)
                            </option>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </select>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-semibold text-slate-600 mb-1">Nom de la classe</label>
                        <input name="name" value="<?php echo e(old('name')); ?>"
                               class="w-full rounded-2xl border-slate-200/70 bg-white/70 focus:border-slate-900 focus:ring-slate-900"
                               placeholder="CP A / CE1 B / 1AC C ..." required>
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-slate-600 mb-1">Section (optionnel)</label>
                        <input name="section" value="<?php echo e(old('section')); ?>"
                               class="w-full rounded-2xl border-slate-200/70 bg-white/70 focus:border-slate-900 focus:ring-slate-900"
                               placeholder="CP-A / CE1-B ... (sinon auto)">
                    </div>
                </div>

                <div class="flex justify-end">
                    <button class="rounded-2xl bg-black px-5 py-2 text-sm font-semibold text-white hover:bg-slate-900">
                        + Ajouter classe
                    </button>
                </div>
            </form>

            <div class="mt-6 space-y-5">
                <?php $__empty_1 = true; $__currentLoopData = $levels; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $lvl): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <div class="rounded-3xl border border-slate-200/70 bg-white p-4">
                        <div class="flex items-center justify-between">
                            <div class="text-sm font-semibold text-slate-900"><?php echo e($lvl->name); ?> <span class="text-xs text-slate-500">(<?php echo e($lvl->code); ?>)</span></div>
                            <div class="text-xs text-slate-500"><?php echo e($lvl->classrooms->count()); ?> classes</div>
                        </div>

                        <div class="mt-3 grid grid-cols-1 md:grid-cols-2 gap-2">
                            <?php $__empty_2 = true; $__currentLoopData = $lvl->classrooms; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $c): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_2 = false; ?>
                                <a href="<?php echo e(route('admin.structure.classrooms.show', $c)); ?>"
                                   class="rounded-2xl border border-slate-200/70 bg-slate-50 px-3 py-2 hover:bg-white transition">
                                    <div class="text-sm font-semibold text-slate-900"><?php echo e($c->name); ?></div>
                                    <div class="text-xs text-slate-500">Section: <?php echo e($c->section); ?> • Ordre: <?php echo e($c->sort_order); ?></div>
                                </a>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_2): ?>
                                <div class="text-sm text-slate-500">Aucune classe.</div>
                            <?php endif; ?>
                        </div>
                    </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <div class="text-sm text-slate-500">Ajoute un niveau d’abord.</div>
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
<?php /**PATH C:\xampp\htdocs\schoolapp\resources\views\admin\classrooms\index.blade.php ENDPATH**/ ?>