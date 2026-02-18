<?php if (isset($component)) { $__componentOriginal92475441c40768bbc1a643da1d2da6b5 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal92475441c40768bbc1a643da1d2da6b5 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.director-layout','data' => ['title' => 'Students']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('director-layout'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => 'Students']); ?>
    <div class="flex flex-col gap-3 sm:flex-row sm:items-end sm:justify-between">
        <div>
            <h1 class="text-2xl font-semibold tracking-tight">Students</h1>
            <p class="mt-1 text-sm text-slate-500">Filter by level/classroom and open follow-up.</p>
        </div>
    </div>

    <form method="GET" class="mt-5 rounded-[28px] border border-black/5 bg-white/70 p-5 shadow-[0_18px_45px_-35px_rgba(0,0,0,.45)]">
        <div class="grid grid-cols-1 md:grid-cols-4 gap-3">
            <select name="level_id" class="rounded-2xl border border-black/10 bg-white/70 px-3 py-2 text-sm">
                <option value="">All levels</option>
                <?php $__currentLoopData = $levels; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $l): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <option value="<?php echo e($l->id); ?>" <?php if((string)$levelId === (string)$l->id): echo 'selected'; endif; ?>><?php echo e($l->name); ?></option>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </select>

            <select name="classroom_id" class="rounded-2xl border border-black/10 bg-white/70 px-3 py-2 text-sm">
                <option value="">All classrooms</option>
                <?php $__currentLoopData = $classrooms; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $c): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <option value="<?php echo e($c->id); ?>" <?php if((string)$classroomId === (string)$c->id): echo 'selected'; endif; ?>><?php echo e($c->name); ?></option>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </select>

            <input name="q" value="<?php echo e($q); ?>" placeholder="Search by name, email, or phone..."
                   class="rounded-2xl border border-black/10 bg-white/70 px-4 py-2 text-sm"/>

            <button class="rounded-2xl bg-slate-900 px-4 py-2 text-sm font-semibold text-white hover:bg-black">
                Filter
            </button>
        </div>
    </form>

    <div class="mt-5 rounded-[28px] border border-black/5 bg-white/70 p-2 shadow-[0_18px_45px_-35px_rgba(0,0,0,.45)]">
        <div class="overflow-x-auto">
            <table class="min-w-full text-sm">
                <thead class="text-xs text-slate-500">
                    <tr>
                        <th class="px-4 py-3 text-left">Student</th>
                        <th class="px-4 py-3 text-left">Classroom</th>
                        <th class="px-4 py-3 text-left">Level</th>
                        <th class="px-4 py-3 text-right">Action</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-black/5">
                    <?php $__empty_1 = true; $__currentLoopData = $students; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $s): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <tr>
                            <td class="px-4 py-3 font-semibold text-slate-900"><?php echo e($s->full_name); ?></td>
                            <td class="px-4 py-3"><?php echo e($s->classroom?->name ?? '—'); ?></td>
                            <td class="px-4 py-3"><?php echo e($s->classroom?->level?->name ?? '—'); ?></td>
                            <td class="px-4 py-3 text-right">
                                <a href="<?php echo e(route('director.students.show', $s)); ?>"
                                   class="rounded-2xl bg-slate-900 px-4 py-2 text-xs font-semibold text-white hover:bg-black">
                                    Open follow-up →
                                </a>
                            </td>
                        </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <tr>
                            <td colspan="4" class="px-4 py-6 text-center text-slate-500">No results found.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

        <div class="p-4">
            <?php echo e($students->links()); ?>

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
<?php /**PATH C:\xampp\htdocs\schoolapp\resources\views\director\students\index.blade.php ENDPATH**/ ?>