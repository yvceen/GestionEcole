<?php if (isset($component)) { $__componentOriginale6bb6d51ea1728354169f27061d92679 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginale6bb6d51ea1728354169f27061d92679 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.student-layout','data' => ['title' => 'Mes devoirs']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('student-layout'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => 'Mes devoirs']); ?>
    <section class="app-card p-4 sm:p-5">
        <form method="GET" class="flex flex-col gap-3 sm:flex-row">
            <input
                name="q"
                value="<?php echo e($q); ?>"
                class="w-full rounded-xl border-slate-300 bg-white px-4 py-2.5 text-sm text-slate-900 focus:border-slate-500 focus:ring-slate-500"
                placeholder="Rechercher un devoir..." />
            <button class="app-button-soft rounded-xl bg-slate-900 px-4 py-2.5 text-sm font-semibold text-white hover:bg-black">
                Rechercher
            </button>
        </form>
    </section>

    <section class="mt-6 space-y-4">
        <?php $__empty_1 = true; $__currentLoopData = $homeworks; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $homework): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <article class="app-card p-5 sm:p-6">
                <div class="flex flex-col gap-3 sm:flex-row sm:items-start sm:justify-between">
                    <div>
                        <h2 class="text-lg font-semibold text-slate-900"><?php echo e($homework->title); ?></h2>
                        <p class="mt-1 text-xs text-slate-500"><?php echo e($homework->classroom?->name ?? '-'); ?></p>
                    </div>

                    <?php if($homework->due_at): ?>
                        <span class="rounded-full bg-amber-100 px-3 py-1 text-xs font-semibold text-amber-800">
                            Echeance: <?php echo e($homework->due_at->format('Y-m-d H:i')); ?>

                        </span>
                    <?php endif; ?>
                </div>

                <?php if($homework->description): ?>
                    <p class="mt-4 text-sm leading-6 text-slate-700"><?php echo e($homework->description); ?></p>
                <?php endif; ?>

                <?php if($homework->attachments && $homework->attachments->count()): ?>
                    <div class="mt-4 rounded-xl border border-slate-200 bg-slate-50 p-3 text-xs text-slate-600">
                        Fichiers joints: <?php echo e($homework->attachments->count()); ?>

                    </div>
                <?php endif; ?>
            </article>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <div class="app-card p-6 text-sm text-slate-600">
                Aucun devoir disponible pour votre classe.
            </div>
        <?php endif; ?>
    </section>

    <div class="mt-5">
        <?php echo e($homeworks->links()); ?>

    </div>
 <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginale6bb6d51ea1728354169f27061d92679)): ?>
<?php $attributes = $__attributesOriginale6bb6d51ea1728354169f27061d92679; ?>
<?php unset($__attributesOriginale6bb6d51ea1728354169f27061d92679); ?>
<?php endif; ?>
<?php if (isset($__componentOriginale6bb6d51ea1728354169f27061d92679)): ?>
<?php $component = $__componentOriginale6bb6d51ea1728354169f27061d92679; ?>
<?php unset($__componentOriginale6bb6d51ea1728354169f27061d92679); ?>
<?php endif; ?>
<?php /**PATH C:\xampp\htdocs\schoolapp\resources\views/student/homeworks/index.blade.php ENDPATH**/ ?>