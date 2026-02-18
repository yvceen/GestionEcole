<?php if (isset($component)) { $__componentOriginal92475441c40768bbc1a643da1d2da6b5 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal92475441c40768bbc1a643da1d2da6b5 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.director-layout','data' => ['title' => 'Teachers']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('director-layout'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => 'Teachers']); ?>
    <div class="flex flex-col gap-3 sm:flex-row sm:items-end sm:justify-between">
        <div>
            <h1 class="text-2xl font-semibold tracking-tight">Teacher Management</h1>
            <p class="mt-1 text-sm text-slate-500">Activate/Deactivate + Assign classrooms.</p>
        </div>

        <form method="GET" class="flex gap-2">
            <input name="q" value="<?php echo e($q); ?>" placeholder="Search by name, email, or phone..."
                   class="rounded-2xl border border-black/10 bg-white/70 px-4 py-2 text-sm"/>
            <button class="rounded-2xl bg-slate-900 px-4 py-2 text-sm font-semibold text-white hover:bg-black">Search</button>
        </form>
    </div>

    <div class="mt-6 grid grid-cols-1 xl:grid-cols-2 gap-4">
        <?php if($teachers->count() === 0): ?>
            <div class="rounded-2xl border border-black/5 bg-white/70 p-6 text-center text-slate-500">
                No results found.
            </div>
        <?php endif; ?>
        <?php $__currentLoopData = $teachers; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $t): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <div class="rounded-[28px] border border-black/5 bg-white/70 p-6 shadow-[0_18px_45px_-35px_rgba(0,0,0,.45)]">
                <div class="flex items-start justify-between gap-3">
                    <div class="min-w-0">
                        <div class="text-lg font-semibold truncate"><?php echo e($t->name); ?></div>
                        <div class="mt-1 text-xs text-slate-500">
                            Status:
                            <span class="font-semibold <?php echo e($t->is_active ? 'text-emerald-700' : 'text-rose-700'); ?>">
                                <?php echo e($t->is_active ? 'Active' : 'Inactive'); ?>

                            </span>
                        </div>

                        <div class="mt-3 grid grid-cols-3 gap-2">
                            <div class="rounded-2xl border border-black/5 bg-white/60 p-3">
                                <div class="text-[11px] uppercase tracking-wider text-slate-500">Courses</div>
                                <div class="mt-1 text-lg font-semibold"><?php echo e($t->courses_count); ?></div>
                            </div>
                            <div class="rounded-2xl border border-black/5 bg-white/60 p-3">
                                <div class="text-[11px] uppercase tracking-wider text-slate-500">Homeworks</div>
                                <div class="mt-1 text-lg font-semibold"><?php echo e($t->homeworks_count); ?></div>
                            </div>
                            <div class="rounded-2xl border border-black/5 bg-white/60 p-3">
                                <div class="text-[11px] uppercase tracking-wider text-slate-500">Last</div>
                                <div class="mt-1 text-xs font-semibold text-slate-900">
                                    <?php echo e($t->last_activity ? \Carbon\Carbon::parse($t->last_activity)->format('Y-m-d') : '—'); ?>

                                </div>
                            </div>
                        </div>
                    </div>

                    <form method="POST" action="<?php echo e(route('director.teachers.toggle', $t)); ?>">
                        <?php echo csrf_field(); ?>
                        <button class="rounded-2xl px-4 py-2 text-sm font-semibold text-white <?php echo e($t->is_active ? 'bg-rose-600 hover:bg-rose-700' : 'bg-emerald-600 hover:bg-emerald-700'); ?>">
                            <?php echo e($t->is_active ? 'Deactivate' : 'Activate'); ?>

                        </button>
                    </form>
                </div>

                <div class="my-4 h-px bg-black/5"></div>

                <form method="POST" action="<?php echo e(route('director.teachers.assign', $t)); ?>">
                    <?php echo csrf_field(); ?>
                    <div class="text-sm font-semibold text-slate-900">Assign classrooms</div>
                    <div class="mt-3 grid grid-cols-1 sm:grid-cols-2 gap-2 max-h-56 overflow-auto pr-1">
                        <?php $__currentLoopData = $classrooms; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $c): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <label class="flex items-center gap-2 rounded-2xl border border-black/5 bg-white/60 px-3 py-2 text-sm">
                                <input type="checkbox" name="classrooms[]" value="<?php echo e($c->id); ?>"
                                       <?php if($t->teacherClassrooms->contains('id',$c->id)): echo 'checked'; endif; ?>
                                       class="rounded border-black/20" />
                                <span class="min-w-0 truncate">
                                    <?php echo e($c->name); ?> <span class="text-xs text-slate-500">— <?php echo e($c->level?->name); ?></span>
                                </span>
                            </label>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </div>

                    <button class="mt-3 w-full rounded-2xl bg-slate-900 px-4 py-2 text-sm font-semibold text-white hover:bg-black">
                        Save assignments
                    </button>
                </form>
            </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </div>

    <div class="mt-6">
        <?php echo e($teachers->links()); ?>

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
<?php /**PATH C:\xampp\htdocs\schoolapp\resources\views\director\teachers\index.blade.php ENDPATH**/ ?>