<?php if (isset($component)) { $__componentOriginal92475441c40768bbc1a643da1d2da6b5 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal92475441c40768bbc1a643da1d2da6b5 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.director-layout','data' => ['title' => 'Parents']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('director-layout'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => 'Parents']); ?>
    <div class="flex flex-col gap-3 sm:flex-row sm:items-end sm:justify-between">
        <div>
            <h1 class="text-2xl font-semibold tracking-tight">Parents</h1>
            <p class="mt-1 text-sm text-slate-500">List of parents with their children.</p>
        </div>

        <form method="GET" class="flex gap-2">
            <input name="q" value="<?php echo e($q); ?>" placeholder="Search by name, email, or phone..."
                   class="rounded-2xl border border-black/10 bg-white/70 px-4 py-2 text-sm"/>
            <button class="rounded-2xl bg-slate-900 px-4 py-2 text-sm font-semibold text-white hover:bg-black">Search</button>
        </form>
    </div>

    <div class="mt-6 space-y-4">
        <?php if($parents->count() === 0): ?>
            <div class="rounded-2xl border border-black/5 bg-white/70 p-6 text-center text-slate-500">
                No results found.
            </div>
        <?php endif; ?>
        <?php $__currentLoopData = $parents; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $p): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <?php $kids = $childrenByParent[$p->id] ?? collect(); ?>

            <div class="rounded-[28px] border border-black/5 bg-white/70 p-6 shadow-[0_18px_45px_-35px_rgba(0,0,0,.45)]">
                <div class="flex items-start justify-between gap-3">
                    <div>
                        <div class="text-lg font-semibold text-slate-900"><?php echo e($p->name); ?></div>
                        <div class="mt-1 text-xs text-slate-500">Children: <?php echo e($kids->count()); ?></div>
                    </div>
                    <span class="rounded-full border border-black/10 bg-white px-3 py-1 text-xs font-semibold">#<?php echo e($p->id); ?></span>
                </div>

                <div class="mt-4 grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-3">
                    <?php $__empty_1 = true; $__currentLoopData = $kids; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $c): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <div class="rounded-2xl border border-black/5 bg-white/60 p-4">
                            <div class="text-sm font-semibold text-slate-900"><?php echo e($c->full_name); ?></div>
                            <div class="mt-1 text-xs text-slate-500">
                                <?php echo e($c->classroom?->name ?? '—'); ?> • <?php echo e($c->classroom?->level?->name ?? '—'); ?>

                            </div>
                        </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <div class="rounded-2xl border border-black/5 bg-white/60 p-4 text-sm text-slate-600">
                            No children linked.
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

        <?php echo e($parents->links()); ?>

    </div>
 <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal92475441c40768bbc1a643da1d2da6b5)): ?>
<?php $attributes = $__attributesOriginal92475441c40768bbc1a643da1d2da6b5; ?>
<?php unset($__attributesOriginal92475441c40768bbc1a643da1d2da6b5); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal92475441c40768bbc1a643da1d2da6b5)): ?>
<?php $component = $__componentOriginal92475441c40768bbc1a643da1d2da6b5; ?>
<?php unset($__componentOriginal92475441c40768bbc1a643da1d2da6b5); ?>
<?php endif; ?>
<?php /**PATH C:\xampp\htdocs\schoolapp\resources\views\director\parents\index.blade.php ENDPATH**/ ?>