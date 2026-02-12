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
    <?php
        $totalLevels = $levels->count();
        $totalClasses = $levels->sum(fn($l) => $l->classrooms->count());
        $totalStudents = $levels->sum(fn($l) => $l->classrooms->sum('students_count'));
    ?>

    
    <div class="flex flex-col gap-4 lg:flex-row lg:items-start lg:justify-between">
        <div>
            <h1 class="text-2xl font-semibold tracking-tight text-slate-900">Structure scolaire</h1>
            <p class="mt-1 text-sm text-slate-500">
                Niveaux, classes et effectifs. Cliquez sur une classe pour voir ses élèves.
            </p>
        </div>

        <div class="flex flex-wrap items-center gap-3">
            
            <div class="flex flex-wrap gap-2">
                <div class="rounded-2xl border border-black/10 bg-white px-4 py-2 text-sm">
                    <div class="text-xs text-slate-500">Niveaux</div>
                    <div class="font-semibold text-slate-900"><?php echo e($totalLevels); ?></div>
                </div>
                <div class="rounded-2xl border border-black/10 bg-white px-4 py-2 text-sm">
                    <div class="text-xs text-slate-500">Classes</div>
                    <div class="font-semibold text-slate-900"><?php echo e($totalClasses); ?></div>
                </div>
                <div class="rounded-2xl border border-black/10 bg-white px-4 py-2 text-sm">
                    <div class="text-xs text-slate-500">Élèves</div>
                    <div class="font-semibold text-slate-900"><?php echo e($totalStudents); ?></div>
                </div>
            </div>

            
            <a href="#forms" class="rounded-2xl bg-black px-4 py-2.5 text-sm font-semibold text-white hover:bg-slate-900">
                + Ajouter
            </a>
        </div>
    </div>

    
    <?php if(session('success')): ?>
        <div class="mt-6 rounded-3xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-900">
            <?php echo e(session('success')); ?>

        </div>
    <?php endif; ?>

    <?php if($errors->any()): ?>
        <div class="mt-6 rounded-3xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-900">
            <div class="font-semibold mb-2">Erreur(s)</div>
            <ul class="list-disc ml-5 space-y-1">
                <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $e): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><li><?php echo e($e); ?></li><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </ul>
        </div>
    <?php endif; ?>

    
    <div class="mt-6 flex flex-col gap-3 lg:flex-row lg:items-center lg:justify-between">
        <div class="relative w-full lg:w-[520px]">
            <input id="searchBox" type="text"
                   placeholder="Rechercher (niveau / classe / section)..."
                   class="w-full rounded-2xl border border-black/10 bg-white/80 px-4 py-2.5 pr-10 text-sm shadow-sm
                          focus:outline-none focus:ring-4 focus:ring-black/10" />
            <div class="absolute right-3 top-1/2 -translate-y-1/2 text-slate-400">⌘K</div>
        </div>

        <div class="rounded-2xl border border-black/10 bg-white px-4 py-2 text-xs text-slate-600">
            💡 Astuce: “CP B” → slug auto “CP-B”. L’ordre des classes est automatique.
        </div>
    </div>

    
    <div id="forms" class="mt-8 grid grid-cols-1 lg:grid-cols-2 gap-6">
        
        <div class="rounded-[28px] border border-black/10 bg-white/80 p-6 shadow-sm">
            <div class="flex items-center justify-between">
                <div>
                    <div class="text-sm font-semibold text-slate-900">Ajouter un niveau</div>
                    <div class="text-xs text-slate-500">Ex: MAT / PRI / COL / LYC</div>
                </div>
            </div>

            <form method="POST" action="<?php echo e(route('admin.structure.levels.store')); ?>" class="mt-5 space-y-4">
                <?php echo csrf_field(); ?>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-2">Code</label>
                        <input name="code" value="<?php echo e(old('code')); ?>" required
                               class="w-full rounded-2xl border border-black/10 bg-white px-4 py-2.5 text-sm">
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-2">Nom</label>
                        <input name="name" value="<?php echo e(old('name')); ?>" required
                               class="w-full rounded-2xl border border-black/10 bg-white px-4 py-2.5 text-sm">
                    </div>
                </div>

                <button class="rounded-2xl bg-black px-5 py-2.5 text-sm font-semibold text-white hover:bg-slate-900">
                    Ajouter niveau
                </button>
            </form>
        </div>

        
        <div class="rounded-[28px] border border-black/10 bg-white/80 p-6 shadow-sm">
            <div class="flex items-center justify-between">
                <div>
                    <div class="text-sm font-semibold text-slate-900">Ajouter une classe</div>
                    <div class="text-xs text-slate-500">Ex: CP A / CE1 B…</div>
                </div>
            </div>

            <form method="POST" action="<?php echo e(route('admin.structure.classrooms.store')); ?>" class="mt-5 space-y-4">
                <?php echo csrf_field(); ?>

                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-2">Niveau</label>
                    <select name="level_id" required
                            class="w-full rounded-2xl border border-black/10 bg-white px-4 py-2.5 text-sm">
                        <option value="">— Choisir —</option>
                        <?php $__currentLoopData = $levels; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $lvl): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <option value="<?php echo e($lvl->id); ?>" <?php if((int)old('level_id') === (int)$lvl->id): echo 'selected'; endif; ?>>
                                <?php echo e($lvl->name); ?> (<?php echo e($lvl->code); ?>)
                            </option>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </select>
                    <?php if($levels->count() === 0): ?>
                        <p class="mt-2 text-xs text-amber-700">⚠️ Aucun niveau. Ajoute un niveau d’abord.</p>
                    <?php endif; ?>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-2">Nom (affiché)</label>
                        <input name="name" value="<?php echo e(old('name')); ?>" required placeholder="CP A"
                               class="w-full rounded-2xl border border-black/10 bg-white px-4 py-2.5 text-sm">
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-2">Section (slug)</label>
                        <input name="section" value="<?php echo e(old('section')); ?>" placeholder="CP-A"
                               class="w-full rounded-2xl border border-black/10 bg-white px-4 py-2.5 text-sm">
                        <p class="mt-2 text-xs text-slate-500">Optionnel. Sinon auto.</p>
                    </div>
                </div>

                <button class="rounded-2xl bg-black px-5 py-2.5 text-sm font-semibold text-white hover:bg-slate-900"
                        <?php if($levels->count() === 0): echo 'disabled'; endif; ?>>
                    Ajouter classe
                </button>
            </form>
        </div>
    </div>

    
    <div class="mt-10">
        <div class="flex items-center justify-between">
            <h2 class="text-lg font-semibold text-slate-900">Niveaux & classes</h2>
            <div class="text-xs text-slate-500">Clique sur un niveau pour afficher ses classes.</div>
        </div>

        <?php if($levels->count() === 0): ?>
            <div class="mt-4 rounded-3xl border border-black/10 bg-white/70 p-6 text-slate-700">
                Aucun niveau pour le moment.
            </div>
        <?php else: ?>
            <div id="levelsWrap" class="mt-4 space-y-3">
                <?php $__currentLoopData = $levels; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $lvl): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <details class="level-item rounded-[28px] border border-black/10 bg-white/80 shadow-sm overflow-hidden" data-search="<?php echo e(strtolower($lvl->name.' '.$lvl->code)); ?>">
                        <summary class="cursor-pointer select-none px-5 py-4 hover:bg-slate-50/70 transition flex items-center justify-between gap-4">
                            <div class="min-w-0">
                                <div class="flex items-center gap-2">
                                    <div class="truncate text-sm font-semibold text-slate-900">
                                        <?php echo e(strtoupper($lvl->name)); ?>

                                    </div>
                                    <span class="rounded-full border border-black/10 bg-white px-2 py-0.5 text-xs font-semibold text-slate-700">
                                        <?php echo e(strtoupper($lvl->code)); ?>

                                    </span>
                                </div>

                                <div class="mt-2 flex flex-wrap gap-2">
                                    <span class="inline-flex items-center rounded-full border border-black/10 bg-white px-3 py-1 text-xs font-semibold text-slate-700">
                                        🏫 <?php echo e($lvl->classrooms->count()); ?> classe(s)
                                    </span>

                                    <?php
                                        $lvlStudents = $lvl->classrooms->sum('students_count');
                                    ?>
                                    <span class="inline-flex items-center rounded-full border border-black/10 bg-white px-3 py-1 text-xs font-semibold text-slate-700">
                                        👥 <?php echo e($lvlStudents); ?> élève(s)
                                    </span>

                                    <span class="inline-flex items-center rounded-full border border-black/10 bg-white px-3 py-1 text-xs font-semibold text-slate-700">
                                        Ordre: <?php echo e($lvl->sort_order ?? '-'); ?>

                                    </span>
                                </div>
                            </div>

                            <div class="flex items-center gap-2 shrink-0">
                                
                                <details class="relative">
                                    <summary class="list-none cursor-pointer rounded-xl border border-black/10 bg-white px-3 py-1.5 text-xs font-semibold hover:bg-slate-50">
                                        ✏️ Modifier
                                    </summary>
                                    <div class="absolute right-0 mt-2 w-[340px] rounded-2xl border border-black/10 bg-white p-4 shadow-lg z-20">
                                        <form method="POST" action="<?php echo e(route('admin.structure.levels.update', $lvl)); ?>" class="space-y-3">
                                            <?php echo csrf_field(); ?>
                                            <?php echo method_field('PUT'); ?>

                                            <div class="grid grid-cols-2 gap-3">
                                                <div>
                                                    <label class="block text-xs font-semibold mb-1">Code</label>
                                                    <input name="code" value="<?php echo e($lvl->code); ?>"
                                                           class="w-full rounded-xl border border-black/10 px-3 py-2 text-sm">
                                                </div>
                                                <div>
                                                    <label class="block text-xs font-semibold mb-1">Nom</label>
                                                    <input name="name" value="<?php echo e($lvl->name); ?>"
                                                           class="w-full rounded-xl border border-black/10 px-3 py-2 text-sm">
                                                </div>
                                            </div>

                                            <div class="flex justify-end gap-2">
                                                <button class="rounded-xl bg-black px-3 py-2 text-xs font-semibold text-white">
                                                    Enregistrer
                                                </button>
                                            </div>
                                        </form>
                                    </div>
                                </details>

                                
                                <form method="POST" action="<?php echo e(route('admin.structure.levels.destroy', $lvl)); ?>"
                                      onsubmit="return confirm('Supprimer ce niveau ? (il doit être vide)')">
                                    <?php echo csrf_field(); ?>
                                    <?php echo method_field('DELETE'); ?>
                                    <button type="submit"
                                            class="rounded-xl border border-red-200 bg-red-50 px-3 py-1.5 text-xs font-semibold text-red-700 hover:bg-red-100">
                                        🗑️ Supprimer
                                    </button>
                                </form>

                                <span class="text-slate-400 text-sm">▾</span>
                            </div>
                        </summary>

                        
                        <div class="px-5 pb-5 pt-2">
                            <?php if($lvl->classrooms->count() === 0): ?>
                                <div class="mt-2 rounded-2xl border border-black/10 bg-white p-4 text-sm text-slate-600">
                                    Aucune classe dans ce niveau.
                                </div>
                            <?php else: ?>
                                <div class="mt-3 grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-3">
                                    <?php $__currentLoopData = $lvl->classrooms; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $c): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <?php
                                            $cSearch = strtolower($lvl->name.' '.$lvl->code.' '.$c->name.' '.$c->section);
                                        ?>
                                        <div class="class-item rounded-2xl border border-black/10 bg-white p-4 hover:bg-slate-50/70 transition"
                                             data-search="<?php echo e($cSearch); ?>">
                                            <a href="<?php echo e(route('admin.structure.classrooms.show', $c)); ?>" class="block">
                                                <div class="flex items-start justify-between gap-3">
                                                    <div class="min-w-0">
                                                        <div class="truncate text-sm font-semibold text-slate-900">
                                                            <?php echo e($c->name); ?>

                                                            <?php if($c->section): ?>
                                                                <span class="text-xs font-semibold text-slate-500">(<?php echo e($c->section); ?>)</span>
                                                            <?php endif; ?>
                                                        </div>

                                                        <div class="mt-2 flex flex-wrap gap-2">
                                                            <span class="inline-flex items-center rounded-full border border-black/10 bg-white px-3 py-1 text-xs font-semibold text-slate-700">
                                                                👥 <?php echo e($c->students_count); ?> élève(s)
                                                            </span>
                                                            <span class="inline-flex items-center rounded-full border border-black/10 bg-white px-3 py-1 text-xs font-semibold text-slate-700">
                                                                Ordre: <?php echo e($c->sort_order ?? '-'); ?>

                                                            </span>
                                                        </div>
                                                    </div>
                                                    <span class="text-slate-400">→</span>
                                                </div>
                                            </a>

                                            <div class="mt-3 flex justify-end gap-2">
                                                
                                                <details class="relative">
                                                    <summary class="list-none cursor-pointer rounded-xl border border-black/10 bg-white px-3 py-1.5 text-xs font-semibold hover:bg-slate-50">
                                                        ✏️ Modifier
                                                    </summary>
                                                    <div class="absolute right-0 mt-2 w-[320px] rounded-2xl border border-black/10 bg-white p-4 shadow-lg z-20">
                                                        <form method="POST" action="<?php echo e(route('admin.structure.classrooms.update', $c)); ?>" class="space-y-3">
                                                            <?php echo csrf_field(); ?>
                                                            <?php echo method_field('PUT'); ?>

                                                            <div>
                                                                <label class="block text-xs font-semibold mb-1">Nom</label>
                                                                <input name="name" value="<?php echo e($c->name); ?>"
                                                                       class="w-full rounded-xl border border-black/10 px-3 py-2 text-sm">
                                                            </div>

                                                            <div>
                                                                <label class="block text-xs font-semibold mb-1">Section</label>
                                                                <input name="section" value="<?php echo e($c->section); ?>"
                                                                       class="w-full rounded-xl border border-black/10 px-3 py-2 text-sm">
                                                                <p class="mt-1 text-xs text-slate-500">Optionnel. Sinon auto.</p>
                                                            </div>

                                                            <div class="flex justify-end">
                                                                <button class="rounded-xl bg-black px-3 py-2 text-xs font-semibold text-white">
                                                                    Enregistrer
                                                                </button>
                                                            </div>
                                                        </form>
                                                    </div>
                                                </details>

                                                
                                                <form method="POST" action="<?php echo e(route('admin.structure.classrooms.destroy', $c)); ?>"
                                                      onsubmit="return confirm('Supprimer cette classe ? (elle doit être vide)')">
                                                    <?php echo csrf_field(); ?>
                                                    <?php echo method_field('DELETE'); ?>
                                                    <button type="submit"
                                                            class="rounded-xl border border-red-200 bg-red-50 px-3 py-1.5 text-xs font-semibold text-red-700 hover:bg-red-100">
                                                        🗑️ Supprimer
                                                    </button>
                                                </form>
                                            </div>
                                        </div>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                </div>
                            <?php endif; ?>
                        </div>
                    </details>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
        <?php endif; ?>
    </div>

    
    <script>
        (function () {
            const input = document.getElementById('searchBox');
            const levelsWrap = document.getElementById('levelsWrap');
            if (!input || !levelsWrap) return;

            function applyFilter() {
                const q = (input.value || '').trim().toLowerCase();

                const levelItems = Array.from(levelsWrap.querySelectorAll('.level-item'));
                levelItems.forEach(level => {
                    const levelText = level.getAttribute('data-search') || '';
                    const classItems = Array.from(level.querySelectorAll('.class-item'));

                    if (!q) {
                        level.classList.remove('hidden');
                        classItems.forEach(c => c.classList.remove('hidden'));
                        return;
                    }

                    // filter classes first
                    let anyClassVisible = false;
                    classItems.forEach(c => {
                        const t = c.getAttribute('data-search') || '';
                        const ok = t.includes(q);
                        c.classList.toggle('hidden', !ok);
                        if (ok) anyClassVisible = true;
                    });

                    // show level if its own text matches OR any class matches
                    const showLevel = levelText.includes(q) || anyClassVisible;
                    level.classList.toggle('hidden', !showLevel);
                });
            }

            input.addEventListener('input', applyFilter);
        })();
    </script>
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
<?php /**PATH C:\xampp\htdocs\schoolapp\resources\views/admin/structure/index.blade.php ENDPATH**/ ?>