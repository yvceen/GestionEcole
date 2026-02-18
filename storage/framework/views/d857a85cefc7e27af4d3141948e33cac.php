<?php if (isset($component)) { $__componentOriginal7801cb3edc18a8c0615a581fd0d7adad = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal7801cb3edc18a8c0615a581fd0d7adad = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.parent-layout','data' => ['title' => 'Devoirs']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('parent-layout'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => 'Devoirs']); ?>
    <div class="flex flex-col gap-2 sm:flex-row sm:items-end sm:justify-between">
        <div>
            <h1 class="text-2xl font-semibold tracking-tight text-slate-900">Devoirs</h1>
            <p class="mt-1 text-sm text-slate-500">الفروض + الملفات، وتقدر تدير submission لولدك.</p>
        </div>

        <a href="<?php echo e(route('parent.dashboard')); ?>"
           class="inline-flex items-center justify-center rounded-2xl border border-black/5 bg-white/70 px-4 py-2 text-sm font-semibold text-slate-800 hover:bg-white transition">
            ← رجوع للـDashboard
        </a>
    </div>

    <?php if($homeworks->isEmpty()): ?>
        <div class="mt-6 rounded-[30px] border border-black/5 bg-white/70 p-6 shadow-[0_22px_60px_-40px_rgba(0,0,0,.50)]">
            <div class="text-base font-semibold text-slate-900">Pas de devoirs pour le moment</div>
            <p class="mt-1 text-sm text-slate-600">ملي الأستاذ يضيف الفروض، غادي يبانُو هنا.</p>
        </div>
    <?php else: ?>
        <div class="mt-6 grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-4">
            <?php $__currentLoopData = $homeworks; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $hw): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <a href="<?php echo e(route('parent.homeworks.show', $hw)); ?>"
                   class="group rounded-[30px] border border-black/5 bg-white/70 p-6 shadow-[0_22px_60px_-40px_rgba(0,0,0,.50)] hover:bg-white transition">
                    <div class="flex items-start justify-between gap-3">
                        <div>
                            <div class="text-base font-semibold text-slate-900 group-hover:underline">
                                <?php echo e($hw->title); ?>

                            </div>
                            <div class="mt-1 text-xs text-slate-500">
                                <?php echo e($hw->classroom?->name ?? '—'); ?> • <?php echo e($hw->classroom?->level?->name ?? '—'); ?>

                            </div>
                        </div>
                        <div class="text-right">
                            <div class="text-[11px] uppercase tracking-wider text-slate-500">Deadline</div>
                            <div class="text-sm font-semibold text-slate-900">
                                <?php echo e($hw->due_at?->format('d/m/Y') ?? '—'); ?>

                            </div>
                        </div>
                    </div>

                    <p class="mt-3 text-sm text-slate-600 line-clamp-3">
                        <?php echo e($hw->description ?? '—'); ?>

                    </p>

                    <div class="mt-4 flex items-center justify-between text-xs text-slate-500">
                        <span><?php echo e($hw->files->count()); ?> fichier(s)</span>
                        <span class="font-semibold">Voir →</span>
                    </div>
                </a>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>

        <div class="mt-6">
            <?php echo e($homeworks->links()); ?>

        </div>
    <?php endif; ?>
 <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal7801cb3edc18a8c0615a581fd0d7adad)): ?>
<?php $attributes = $__attributesOriginal7801cb3edc18a8c0615a581fd0d7adad; ?>
<?php unset($__attributesOriginal7801cb3edc18a8c0615a581fd0d7adad); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal7801cb3edc18a8c0615a581fd0d7adad)): ?>
<?php $component = $__componentOriginal7801cb3edc18a8c0615a581fd0d7adad; ?>
<?php unset($__componentOriginal7801cb3edc18a8c0615a581fd0d7adad); ?>
<?php endif; ?>
<?php /**PATH C:\xampp\htdocs\schoolapp\resources\views\parent\index.blade.php ENDPATH**/ ?>