<?php if (isset($component)) { $__componentOriginale0f1cdd055772eb1d4a99981c240763e = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginale0f1cdd055772eb1d4a99981c240763e = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.admin-layout','data' => ['title' => 'Classe']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('admin-layout'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => 'Classe']); ?>
    <div class="flex flex-col gap-4 sm:flex-row sm:items-start sm:justify-between">
        <div>
            <h1 class="text-2xl font-semibold tracking-tight text-slate-900">
                <?php echo e($classroom->name); ?>

                <?php if($classroom->section): ?>
                    <span class="text-slate-400">•</span>
                    <span class="text-slate-600 text-lg font-semibold"><?php echo e($classroom->section); ?></span>
                <?php endif; ?>
            </h1>

            <div class="mt-2 flex flex-wrap items-center gap-2">
                <span class="rounded-full border border-black/10 bg-white px-3 py-1 text-xs font-semibold text-slate-700">
                    Niveau: <?php echo e($classroom->level?->name ?? '-'); ?>

                </span>
                <span class="rounded-full border border-black/10 bg-white px-3 py-1 text-xs font-semibold text-slate-700">
                    👥 <?php echo e($students->count()); ?> élève(s)
                </span>
                <span class="rounded-full border border-black/10 bg-slate-50 px-3 py-1 text-xs font-semibold text-slate-700">
                    Ordre: Nom (A → Z)
                </span>
            </div>
        </div>

        <div class="flex items-center gap-2">
            <a href="<?php echo e(route('admin.students.create', ['classroom_id' => $classroom->id])); ?>"
               class="rounded-2xl bg-black px-5 py-2.5 text-sm font-semibold text-white hover:bg-slate-900">
                + Ajouter élève
            </a>

            <a href="<?php echo e(route('admin.structure.index')); ?>"
               class="rounded-2xl border border-black/10 bg-white px-5 py-2.5 text-sm font-semibold hover:bg-slate-50">
                ← Retour
            </a>
        </div>
    </div>

    <?php if(session('success')): ?>
        <div class="mt-6 rounded-3xl border border-emerald-200 bg-emerald-50 p-4 text-emerald-900">
            <?php echo e(session('success')); ?>

        </div>
    <?php endif; ?>

    <div class="mt-6 overflow-hidden rounded-[28px] border border-black/10 bg-white/80 shadow-sm">
        <div class="border-b border-black/10 bg-white/60 px-5 py-4 flex items-center justify-between">
            <div class="text-sm font-semibold text-slate-900">Liste des élèves</div>
            <div class="text-xs text-slate-500">Total: <span class="font-semibold text-slate-900"><?php echo e($students->count()); ?></span></div>
        </div>

        <div class="overflow-x-auto">
            <table class="min-w-full text-sm">
                <thead class="bg-slate-50/80">
                <tr class="text-left border-b border-black/5">
                    <th class="p-4 text-xs font-semibold text-slate-500">#</th>
                    <th class="p-4 text-xs font-semibold text-slate-500">Nom complet</th>
                    <th class="p-4 text-xs font-semibold text-slate-500">Parent</th>
                    <th class="p-4 text-xs font-semibold text-slate-500 text-right">Actions</th>
                </tr>
                </thead>

                <tbody class="divide-y divide-black/5">
                <?php $__empty_1 = true; $__currentLoopData = $students; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $s): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <tr class="hover:bg-slate-50/70 transition">
                        <td class="p-4"><?php echo e($s->id); ?></td>

                        <td class="p-4">
                            <div class="font-semibold text-slate-900"><?php echo e($s->full_name); ?></div>
                            <?php if($s->birth_date): ?>
                                <div class="text-xs text-slate-500">
                                    <?php echo e(\Carbon\Carbon::parse($s->birth_date)->format('d/m/Y')); ?>

                                </div>
                            <?php endif; ?>
                        </td>

                        <td class="p-4 text-slate-700">
                            <div class="font-medium"><?php echo e($s->parentUser?->name ?? '-'); ?></div>
                            <div class="text-xs text-slate-500"><?php echo e($s->parentUser?->phone ?? '—'); ?></div>
                        </td>

                        <td class="p-4">
                            <div class="flex justify-end gap-2">
                                <a href="<?php echo e(route('admin.students.edit', $s)); ?>"
                                   class="rounded-xl border border-black/10 bg-white px-3 py-1.5 text-xs font-semibold hover:bg-slate-50">
                                    Modifier
                                </a>

                                <form method="POST" action="<?php echo e(route('admin.students.destroy', $s)); ?>"
                                      onsubmit="return confirm('Supprimer cet élève ?')">
                                    <?php echo csrf_field(); ?>
                                    <?php echo method_field('DELETE'); ?>
                                    <button class="rounded-xl border border-red-200 bg-red-50 px-3 py-1.5 text-xs font-semibold text-red-700 hover:bg-red-100">
                                        Supprimer
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <tr><td colspan="4" class="p-10 text-center text-slate-500">Aucun élève dans cette classe.</td></tr>
                <?php endif; ?>
                </tbody>
            </table>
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
<?php /**PATH C:\xampp\htdocs\schoolapp\resources\views/admin/structure/classroom.blade.php ENDPATH**/ ?>