<?php if (isset($component)) { $__componentOriginale0f1cdd055772eb1d4a99981c240763e = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginale0f1cdd055772eb1d4a99981c240763e = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.admin-layout','data' => ['title' => 'Matières']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('admin-layout'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => 'Matières']); ?>
    <div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
        <div>
            <h1 class="text-2xl font-semibold tracking-tight text-slate-900">Matières</h1>
            <p class="mt-1 text-sm text-slate-500">Créer et gérer les matières de votre établissement.</p>
        </div>

        <div class="flex flex-col gap-2 sm:flex-row sm:items-center sm:gap-3">
            <form method="GET" class="relative w-full sm:w-80">
                <input name="q" value="<?php echo e($q ?? ''); ?>" placeholder="Search by name or code..."
                       class="w-full rounded-2xl border border-black/10 bg-white/80 px-4 py-2.5 pr-10 text-sm shadow-sm
                              focus:outline-none focus:ring-4 focus:ring-black/10"/>
                <button class="absolute right-2 top-1/2 -translate-y-1/2 rounded-xl px-2 py-1 text-slate-500 hover:bg-slate-100">🔎</button>
            </form>

            <a href="<?php echo e(route('admin.subjects.create')); ?>"
               class="rounded-2xl bg-black px-4 py-2.5 text-sm font-semibold text-white shadow-sm hover:bg-slate-900">
                + Nouvelle matière
            </a>
        </div>
    </div>

    <?php if(session('success')): ?>
        <div class="mt-5 rounded-3xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-900 shadow-sm">
            <?php echo e(session('success')); ?>

        </div>
    <?php endif; ?>

    <div class="mt-6 overflow-hidden rounded-[28px] border border-black/10 bg-white/80 shadow-sm">
        <div class="border-b border-black/10 bg-white/60 px-5 py-4 flex items-center justify-between">
            <div class="text-sm font-semibold text-slate-900">Liste des matières</div>
            <div class="text-xs text-slate-500">Total : <span class="font-semibold text-slate-900"><?php echo e($subjects->total()); ?></span></div>
        </div>

        <div class="overflow-x-auto">
            <table class="min-w-full text-sm">
                <thead class="bg-slate-50/80">
                <tr class="text-left border-b border-black/5">
                    <th class="p-4 text-xs font-semibold text-slate-500">Nom</th>
                    <th class="p-4 text-xs font-semibold text-slate-500">Statut</th>
                    <th class="p-4 text-xs font-semibold text-slate-500 text-right">Actions</th>
                </tr>
                </thead>
                <tbody class="divide-y divide-black/5">
                <?php $__empty_1 = true; $__currentLoopData = $subjects; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $s): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <tr class="hover:bg-slate-50/70 transition">
                        <td class="p-4 font-medium text-slate-900"><?php echo e($s->name); ?></td>
                        <td class="p-4">
                            <span class="inline-flex items-center rounded-full px-3 py-1 text-xs font-semibold
                                <?php echo e($s->is_active ? 'bg-emerald-50 text-emerald-800' : 'bg-slate-100 text-slate-700'); ?>">
                                <?php echo e($s->is_active ? 'Active' : 'Inactive'); ?>

                            </span>
                        </td>
                        <td class="p-4">
                            <div class="flex justify-end gap-2">
                                <a href="<?php echo e(route('admin.subjects.edit', $s)); ?>"
                                   class="rounded-xl border border-black/10 bg-white px-3 py-1.5 text-xs font-semibold hover:bg-slate-50">
                                    Modifier
                                </a>

                                <form method="POST" action="<?php echo e(route('admin.subjects.destroy', $s)); ?>"
                                      onsubmit="return confirm('Supprimer cette matière ?')">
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
                    <tr><td colspan="3" class="p-10 text-center text-slate-500">No results found.</td></tr>
                <?php endif; ?>
                </tbody>
            </table>
        </div>

        <div class="p-4">
            <?php echo e($subjects->links()); ?>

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
<?php /**PATH C:\xampp\htdocs\schoolapp\resources\views\admin\subjects\index.blade.php ENDPATH**/ ?>