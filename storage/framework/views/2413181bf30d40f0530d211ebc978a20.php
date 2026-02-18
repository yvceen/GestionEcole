<?php if (isset($component)) { $__componentOriginal92475441c40768bbc1a643da1d2da6b5 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal92475441c40768bbc1a643da1d2da6b5 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.director-layout','data' => ['title' => 'Student Follow-up']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('director-layout'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => 'Student Follow-up']); ?>
    <div class="flex flex-col gap-2 sm:flex-row sm:items-end sm:justify-between">
        <div>
            <h1 class="text-2xl font-semibold tracking-tight"><?php echo e($student->full_name); ?></h1>
            <p class="mt-1 text-sm text-slate-500">
                <?php echo e($student->classroom?->name ?? '—'); ?> • <?php echo e($student->classroom?->level?->name ?? '—'); ?>

            </p>
        </div>

        <a href="<?php echo e(route('director.students.index')); ?>"
           class="rounded-2xl border border-black/10 bg-white px-4 py-2 text-sm font-semibold hover:bg-white/80">
            ← Back
        </a>
    </div>

    <div class="mt-6 grid grid-cols-1 xl:grid-cols-3 gap-4">
        
        <div class="xl:col-span-1 rounded-[28px] border border-black/5 bg-white/70 p-6 shadow-[0_18px_45px_-35px_rgba(0,0,0,.45)]">
            <div class="text-sm font-semibold text-slate-900">Pedagogic Notes</div>
            <p class="mt-1 text-xs text-slate-500">Only for pedagogic tracking (director).</p>

            <form method="POST" action="<?php echo e(route('director.students.notes.store', $student)); ?>" class="mt-4">
                <?php echo csrf_field(); ?>
                <textarea name="note" rows="4" class="w-full rounded-2xl border border-black/10 bg-white/70 px-4 py-3 text-sm"
                          placeholder="Write a note…"></textarea>
                <button class="mt-2 w-full rounded-2xl bg-slate-900 px-4 py-2 text-sm font-semibold text-white hover:bg-black">
                    Add note
                </button>
            </form>

            <div class="mt-4 space-y-3">
                <?php $__empty_1 = true; $__currentLoopData = $student->notes->sortByDesc('created_at'); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $n): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <div class="rounded-2xl border border-black/5 bg-white/60 p-4">
                        <div class="text-xs text-slate-500">
                            <?php echo e(optional($n->created_at)->format('Y-m-d H:i')); ?>

                            • <?php echo e($n->author?->name ?? '—'); ?>

                        </div>
                        <div class="mt-2 text-sm text-slate-800 whitespace-pre-line"><?php echo e($n->note); ?></div>
                    </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <div class="rounded-2xl border border-black/5 bg-white/60 p-4 text-sm text-slate-600">
                        No notes yet.
                    </div>
                <?php endif; ?>
            </div>
        </div>

        
        <div class="xl:col-span-1 rounded-[28px] border border-black/5 bg-white/70 p-6 shadow-[0_18px_45px_-35px_rgba(0,0,0,.45)]">
            <div class="flex items-center justify-between">
                <div class="text-sm font-semibold text-slate-900">Latest Courses</div>
                <div class="text-xs text-slate-500"><?php echo e($courses->count()); ?></div>
            </div>

            <div class="mt-4 space-y-3">
                <?php $__empty_1 = true; $__currentLoopData = $courses; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $c): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <div class="rounded-2xl border border-black/5 bg-white/60 p-4">
                        <div class="text-sm font-semibold text-slate-900"><?php echo e($c->title); ?></div>
                        <div class="mt-1 text-xs text-slate-500">
                            <?php echo e(optional($c->created_at)->format('Y-m-d H:i')); ?> <?php if($c->teacher): ?> • <?php echo e($c->teacher->name); ?> <?php endif; ?>
                        </div>
                        <?php if($c->description): ?>
                            <p class="mt-2 text-sm text-slate-700"><?php echo e($c->description); ?></p>
                        <?php endif; ?>

                        <?php if($c->attachments?->count()): ?>
                            <div class="mt-3 text-xs text-slate-500">Attachments: <?php echo e($c->attachments->count()); ?></div>
                        <?php endif; ?>
                    </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <div class="rounded-2xl border border-black/5 bg-white/60 p-4 text-sm text-slate-600">No courses yet.</div>
                <?php endif; ?>
            </div>
        </div>

        
        <div class="xl:col-span-1 rounded-[28px] border border-black/5 bg-white/70 p-6 shadow-[0_18px_45px_-35px_rgba(0,0,0,.45)]">
            <div class="flex items-center justify-between">
                <div class="text-sm font-semibold text-slate-900">Latest Homeworks</div>
                <div class="text-xs text-slate-500"><?php echo e($homeworks->count()); ?></div>
            </div>

            <div class="mt-4 space-y-3">
                <?php $__empty_1 = true; $__currentLoopData = $homeworks; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $h): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <div class="rounded-2xl border border-black/5 bg-white/60 p-4">
                        <div class="text-sm font-semibold text-slate-900"><?php echo e($h->title); ?></div>
                        <div class="mt-1 text-xs text-slate-500">
                            <?php echo e(optional($h->created_at)->format('Y-m-d H:i')); ?> <?php if($h->teacher): ?> • <?php echo e($h->teacher->name); ?> <?php endif; ?>
                            <?php if(!empty($h->due_at)): ?> • Due: <?php echo e($h->due_at); ?> <?php endif; ?>
                        </div>
                        <?php if($h->description): ?>
                            <p class="mt-2 text-sm text-slate-700"><?php echo e($h->description); ?></p>
                        <?php endif; ?>
                    </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <div class="rounded-2xl border border-black/5 bg-white/60 p-4 text-sm text-slate-600">No homeworks yet.</div>
                <?php endif; ?>
            </div>
        </div>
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
<?php /**PATH C:\xampp\htdocs\schoolapp\resources\views\director\students\show.blade.php ENDPATH**/ ?>