<?php if (isset($component)) { $__componentOriginale0f1cdd055772eb1d4a99981c240763e = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginale0f1cdd055772eb1d4a99981c240763e = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.admin-layout','data' => ['title' => 'Classe: '.$classroom->name]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('admin-layout'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute('Classe: '.$classroom->name)]); ?>
    <div class="flex items-start justify-between gap-4">
        <div>
            <h1 class="text-2xl font-semibold tracking-tight text-slate-900"><?php echo e($classroom->name); ?></h1>
            <p class="mt-1 text-sm text-slate-500">
                Niveau: <span class="font-semibold text-slate-800"><?php echo e($classroom->level->name); ?></span>
                • Section: <span class="font-semibold text-slate-800"><?php echo e($classroom->section); ?></span>
            </p>
        </div>
        <a href="<?php echo e(route('admin.structure.index')); ?>" class="text-sm font-semibold text-slate-700 hover:underline">← Retour</a>
    </div>

    <div class="mt-8 rounded-[28px] border border-black/5 bg-white p-6 shadow-[0_18px_45px_-30px_rgba(0,0,0,.35)]">
        <div class="flex items-center justify-between">
            <h2 class="text-lg font-semibold text-slate-900">Élèves dans cette classe</h2>
            <div class="text-sm text-slate-500">
                Total: <span class="font-semibold text-slate-900"><?php echo e($students->count()); ?></span>
            </div>
        </div>

        <div class="mt-4 overflow-hidden rounded-2xl border border-slate-200/70">
            <table class="w-full text-sm">
                <thead class="bg-slate-50 text-slate-600">
                    <tr>
                        <th class="text-left px-4 py-3 font-semibold">Élève</th>
                        <th class="text-left px-4 py-3 font-semibold">Parent</th>
                        <th class="text-left px-4 py-3 font-semibold">Date naissance</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200/70">
                    <?php $__empty_1 = true; $__currentLoopData = $students; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $s): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <tr class="hover:bg-slate-50/70">
                            <td class="px-4 py-3 font-semibold text-slate-900"><?php echo e($s->full_name); ?></td>
                            <td class="px-4 py-3 text-slate-700"><?php echo e($s->parentUser?->name ?? '-'); ?></td>
                            <td class="px-4 py-3 text-slate-700"><?php echo e($s->birth_date ?? '-'); ?></td>
                        </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <tr>
                            <td colspan="3" class="px-4 py-6 text-center text-slate-500">
                                Aucun élève dans cette classe.
                            </td>
                        </tr>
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
<?php /**PATH C:\xampp\htdocs\schoolapp\resources\views\admin\classrooms\show.blade.php ENDPATH**/ ?>