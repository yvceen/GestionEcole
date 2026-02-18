<?php if (isset($component)) { $__componentOriginale0f1cdd055772eb1d4a99981c240763e = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginale0f1cdd055772eb1d4a99981c240763e = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.admin-layout','data' => ['title' => 'Rendez-vous']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('admin-layout'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => 'Rendez-vous']); ?>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 py-6">
        <div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <h1 class="text-2xl sm:text-3xl font-semibold tracking-tight text-white">Rendez-vous</h1>
                <p class="mt-1 text-sm text-white/70">Demandes envoyées par les parents.</p>
            </div>

            <form method="GET" class="flex gap-2">
                <input name="q" value="<?php echo e($q ?? ''); ?>"
                       placeholder="Rechercher parent / téléphone / titre..."
                       class="w-72 rounded-2xl border border-white/10 bg-white/10 px-4 py-2.5 text-sm text-white placeholder:text-white/50">
                <button class="rounded-2xl bg-white/90 px-4 py-2.5 text-sm font-semibold text-slate-900">
                    Chercher
                </button>
            </form>
        </div>

        <?php if(session('success')): ?>
            <div class="mt-4 rounded-2xl border border-emerald-200/30 bg-emerald-500/10 px-4 py-3 text-emerald-100 text-sm">
                <?php echo e(session('success')); ?>

            </div>
        <?php endif; ?>

        <div class="mt-6 rounded-[28px] border border-white/10 bg-white/10 backdrop-blur-xl p-4 shadow-sm">
            <div class="overflow-x-auto">
                <table class="min-w-full text-sm">
                    <thead>
                        <tr class="text-left text-xs uppercase tracking-wider text-white/60">
                            <th class="py-3 px-3">Parent</th>
                            <th class="py-3 px-3">Téléphone</th>
                            <th class="py-3 px-3">Titre</th>
                            <th class="py-3 px-3">Date / Heure</th>
                            <th class="py-3 px-3">Statut</th>
                            <th class="py-3 px-3 text-right">Actions</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-white/10">
                        <?php $__empty_1 = true; $__currentLoopData = $items; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                            <tr class="text-white/90">
                                <td class="py-3 px-3 font-semibold">
                                    <?php echo e($item->parent_name); ?>

                                    <?php if($item->parent_email): ?>
                                        <div class="text-xs text-white/60"><?php echo e($item->parent_email); ?></div>
                                    <?php endif; ?>
                                </td>

                                <td class="py-3 px-3 text-white/80"><?php echo e($item->parent_phone ?? '—'); ?></td>

                                <td class="py-3 px-3">
                                    <div class="font-semibold"><?php echo e($item->title); ?></div>
                                    <?php if($item->message): ?>
                                        <div class="text-xs text-white/60 line-clamp-2"><?php echo e($item->message); ?></div>
                                    <?php endif; ?>
                                </td>

                                <td class="py-3 px-3 text-white/80">
                                    <?php echo e(optional($item->scheduled_at)->format('d/m/Y H:i')); ?>

                                </td>

                                <td class="py-3 px-3">
                                    <?php
                                        $badge = match($item->status){
                                            'confirmed' => 'bg-emerald-500/15 text-emerald-100 border-emerald-400/20',
                                            'cancelled' => 'bg-rose-500/15 text-rose-100 border-rose-400/20',
                                            default => 'bg-amber-500/15 text-amber-100 border-amber-400/20',
                                        };
                                    ?>
                                    <span class="inline-flex items-center rounded-xl border px-2.5 py-1 text-xs font-semibold <?php echo e($badge); ?>">
                                        <?php echo e(strtoupper($item->status)); ?>

                                    </span>
                                </td>

                                <td class="py-3 px-3">
                                    <div class="flex justify-end gap-2">
                                        <a href="<?php echo e(route('admin.appointments.edit', $item)); ?>"
                                           class="rounded-xl border border-white/10 bg-white/10 px-3 py-1.5 text-xs font-semibold text-white hover:bg-white/15">
                                            Gérer
                                        </a>

                                        <form method="POST" action="<?php echo e(route('admin.appointments.destroy', $item)); ?>"
                                              onsubmit="return confirm('Supprimer ce rendez-vous ?')">
                                            <?php echo csrf_field(); ?>
                                            <?php echo method_field('DELETE'); ?>
                                            <button class="rounded-xl border border-rose-400/20 bg-rose-500/10 px-3 py-1.5 text-xs font-semibold text-rose-100 hover:bg-rose-500/15">
                                                Supprimer
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                            <tr>
                                <td colspan="6" class="py-6 text-center text-white/60">Aucun rendez-vous.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <div class="mt-6">
            <?php echo e($items->links()); ?>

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
<?php endif; ?><?php /**PATH C:\xampp\htdocs\schoolapp\resources\views\admin\appointments\index.blade.php ENDPATH**/ ?>