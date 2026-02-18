<?php if (isset($component)) { $__componentOriginale0f1cdd055772eb1d4a99981c240763e = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginale0f1cdd055772eb1d4a99981c240763e = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.admin-layout','data' => ['title' => 'Messages en attente']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('admin-layout'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => 'Messages en attente']); ?>
    <div class="max-w-6xl mx-auto">
        <?php if(session('success')): ?>
            <div class="mb-5 rounded-2xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-900">
                <?php echo e(session('success')); ?>

            </div>
        <?php endif; ?>

        <div class="flex items-center justify-between mb-6">
            <div>
                <h1 class="text-2xl font-semibold text-slate-900">Validation des messages</h1>
                <p class="mt-1 text-sm text-slate-600">Examinez et approuvez les messages des enseignants.</p>
            </div>
            <a href="<?php echo e(route('admin.messages.index')); ?>"
               class="rounded-2xl border border-slate-200 bg-white px-4 py-2.5 text-sm font-semibold text-slate-700 hover:bg-slate-50 transition">
                ← Retour
            </a>
        </div>

        <div class="grid grid-cols-1 gap-4">
            <?php $__empty_1 = true; $__currentLoopData = ($pending ?? collect()); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $m): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <div class="rounded-2xl border border-slate-200 bg-white p-5">
                    <div class="flex items-start justify-between gap-4">
                        <div class="min-w-0">
                            <div class="text-sm text-slate-500">Expéditeur</div>
                            <div class="text-lg font-semibold text-slate-900">
                                <?php echo e($m->sender?->name ?? ('Utilisateur #'.$m->sender_id)); ?>

                            </div>
                            <div class="mt-1 text-sm text-slate-700">
                                <?php echo e($m->subject ?: '(Sans sujet)'); ?>

                            </div>
                            <div class="mt-2 text-xs text-slate-500">
                                <?php echo e(\Illuminate\Support\Str::limit(strip_tags($m->body ?? ''), 140)); ?>

                            </div>
                        </div>
                        <div class="text-xs text-slate-500 whitespace-nowrap">
                            <?php echo e(optional($m->created_at)->format('d/m/Y H:i')); ?>

                        </div>
                    </div>

                    <div class="mt-4 flex items-center justify-end gap-2">
                        <a href="<?php echo e(route('admin.messages.show', $m)); ?>"
                           class="rounded-xl border border-slate-200 bg-white px-3 py-2 text-xs font-semibold text-slate-700 hover:bg-slate-50">
                            Voir
                        </a>

                        <form method="POST" action="<?php echo e(route('admin.messages.approve', $m)); ?>"
                              onsubmit="return confirm('✅ Êtes-vous sûr d\\'approuver ce message ?');">
                            <?php echo csrf_field(); ?>
                            <button type="submit"
                                    class="rounded-xl bg-emerald-600 px-3 py-2 text-xs font-semibold text-white hover:bg-emerald-700">
                                Approuver
                            </button>
                        </form>

                        <form method="POST" action="<?php echo e(route('admin.messages.reject', $m)); ?>"
                              onsubmit="return confirm('❌ Êtes-vous sûr de refuser ce message ?');">
                            <?php echo csrf_field(); ?>
                            <input type="hidden" name="reason" value="Refusé par l’administration">
                            <button type="submit"
                                    class="rounded-xl bg-rose-600 px-3 py-2 text-xs font-semibold text-white hover:bg-rose-700">
                                Refuser
                            </button>
                        </form>
                    </div>
                </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <div class="rounded-2xl border border-slate-200 bg-white p-6 text-sm text-slate-600">
                    Aucun message en attente.
                </div>
            <?php endif; ?>
        </div>

        <div class="mt-4">
            <?php echo e($pending->links()); ?>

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
<?php /**PATH C:\xampp\htdocs\schoolapp\resources\views\admin\messages\pending.blade.php ENDPATH**/ ?>