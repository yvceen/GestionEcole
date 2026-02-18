<?php if (isset($component)) { $__componentOriginal92475441c40768bbc1a643da1d2da6b5 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal92475441c40768bbc1a643da1d2da6b5 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.director-layout','data' => ['title' => 'Monitoring']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('director-layout'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => 'Monitoring']); ?>
    <div class="flex flex-col gap-2 sm:flex-row sm:items-end sm:justify-between">
        <div>
            <h1 class="text-2xl font-semibold tracking-tight">Monitoring</h1>
            <p class="mt-1 text-sm text-slate-500">Filter by Level / Classroom / Teacher / Date.</p>
        </div>
    </div>

    <form method="GET" class="mt-5 rounded-[28px] border border-black/5 bg-white/70 p-5 shadow-[0_18px_45px_-35px_rgba(0,0,0,.45)]">
        <div class="grid grid-cols-1 md:grid-cols-6 gap-3">
            <select name="type" class="rounded-2xl border border-black/10 bg-white/70 px-3 py-2 text-sm">
                <option value="courses" <?php if($type==='courses'): echo 'selected'; endif; ?>>Courses</option>
                <option value="homeworks" <?php if($type==='homeworks'): echo 'selected'; endif; ?>>Homeworks</option>
            </select>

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

            <select name="teacher_id" class="rounded-2xl border border-black/10 bg-white/70 px-3 py-2 text-sm">
                <option value="">All teachers</option>
                <?php $__currentLoopData = $teachers; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $t): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <option value="<?php echo e($t->id); ?>" <?php if((string)$teacherId === (string)$t->id): echo 'selected'; endif; ?>><?php echo e($t->name); ?></option>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </select>

            <input type="date" name="from" value="<?php echo e(request('from')); ?>" class="rounded-2xl border border-black/10 bg-white/70 px-3 py-2 text-sm"/>
            <input type="date" name="to" value="<?php echo e(request('to')); ?>" class="rounded-2xl border border-black/10 bg-white/70 px-3 py-2 text-sm"/>

            <div class="md:col-span-4">
                <input name="q" value="<?php echo e($q); ?>" placeholder="Search title/description…"
                       class="w-full rounded-2xl border border-black/10 bg-white/70 px-4 py-2 text-sm"/>
            </div>

            <div class="md:col-span-2 flex gap-2">
                <button class="w-full rounded-2xl bg-slate-900 px-4 py-2 text-sm font-semibold text-white hover:bg-black">
                    Apply
                </button>
                <a href="<?php echo e(route('director.monitoring')); ?>"
                   class="w-full text-center rounded-2xl border border-black/10 bg-white px-4 py-2 text-sm font-semibold text-slate-900 hover:bg-white/80">
                    Reset
                </a>
            </div>
        </div>
    </form>

    <div class="mt-5 space-y-3">
        <?php $__currentLoopData = $items; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $it): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <div class="rounded-[28px] border border-black/5 bg-white/70 p-6 shadow-[0_18px_45px_-35px_rgba(0,0,0,.45)]">
                <div class="flex flex-col gap-2 sm:flex-row sm:items-start sm:justify-between">
                    <div class="min-w-0">
                        <div class="flex flex-wrap gap-2 items-center">
                            <div class="text-lg font-semibold truncate"><?php echo e($it->title); ?></div>
                            <span class="rounded-full border border-black/10 bg-white px-3 py-1 text-xs font-semibold">
                                <?php echo e($it->classroom?->name ?? 'Classroom'); ?>

                            </span>
                            <span class="rounded-full border border-black/10 bg-white px-3 py-1 text-xs font-semibold">
                                <?php echo e($it->classroom?->level?->name ?? 'Level'); ?>

                            </span>
                        </div>
                        <div class="mt-1 text-xs text-slate-500">
                            <?php echo e(optional($it->created_at)->format('Y-m-d H:i')); ?>

                            <?php if($it->teacher): ?> • <?php echo e($it->teacher->name); ?> <?php endif; ?>
                        </div>

                        <?php if($it->description): ?>
                            <p class="mt-3 text-sm text-slate-700 leading-relaxed"><?php echo e($it->description); ?></p>
                        <?php endif; ?>
                    </div>

                    <div class="shrink-0">
                        <?php if($type==='courses'): ?>
                            <div class="rounded-2xl border border-black/5 bg-white/60 px-4 py-3 text-xs text-slate-700">
                                <div class="font-semibold text-slate-900">Attachments</div>
                                <div class="mt-1"><?php echo e($it->attachments?->count() ?? 0); ?></div>
                            </div>
                        <?php else: ?>
                            <?php if(!empty($it->due_at)): ?>
                                <div class="rounded-2xl border border-black/5 bg-white/60 px-4 py-3 text-xs text-slate-700">
                                    <div class="font-semibold text-slate-900">Due</div>
                                    <div class="mt-1"><?php echo e($it->due_at); ?></div>
                                </div>
                            <?php endif; ?>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

        <div class="mt-6">
            <?php echo e($items->links()); ?>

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
<?php /**PATH C:\xampp\htdocs\schoolapp\resources\views\director\monitoring.blade.php ENDPATH**/ ?>