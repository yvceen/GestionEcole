<?php if (isset($component)) { $__componentOriginald78af2337813c4282340f200bfe4135c = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginald78af2337813c4282340f200bfe4135c = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.super-layout','data' => ['title' => 'Schools']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('super-layout'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => 'Schools']); ?>
    <div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
        <div>
            <h1 class="text-2xl font-semibold tracking-tight text-slate-900">Schools</h1>
            <p class="mt-1 text-sm text-slate-500">Gérez les écoles : modifier, activer/désactiver, supprimer (hard delete).</p>
        </div>

        <div class="flex flex-col gap-2 sm:flex-row sm:items-center">
            <form method="GET" class="flex items-center gap-2">
                <input name="q" value="<?php echo e($q ?? ''); ?>"
                       class="w-64 rounded-2xl border border-black/10 bg-white/70 px-4 py-2 text-sm shadow-sm focus:outline-none focus:ring-2 focus:ring-black/10"
                       placeholder="Rechercher (nom/slug)..." />
                <button class="rounded-2xl bg-slate-900 px-4 py-2 text-sm font-semibold text-white shadow hover:bg-black">
                    Chercher
                </button>
            </form>

            <a href="<?php echo e(route('super.schools.create')); ?>"
               class="rounded-2xl bg-slate-900 px-4 py-2 text-sm font-semibold text-white shadow hover:bg-black">
                + Nouvelle école
            </a>
        </div>
    </div>

    <?php if(session('success')): ?>
        <div class="mt-6 rounded-3xl border border-emerald-200 bg-emerald-50 px-5 py-4 text-emerald-800">
            <?php echo e(session('success')); ?>

        </div>
    <?php endif; ?>

    <div class="mt-6 grid grid-cols-1 gap-4 md:grid-cols-2 xl:grid-cols-3">
        <?php $__empty_1 = true; $__currentLoopData = $schools; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $school): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <div class="rounded-[28px] border border-black/5 bg-white/70 p-6 shadow-[0_18px_45px_-35px_rgba(0,0,0,.45)]">
                <div class="flex items-start justify-between gap-3">
                    <div class="min-w-0">
                        <div class="truncate text-lg font-semibold text-slate-900"><?php echo e($school->name); ?></div>
                        <div class="mt-1 text-sm text-slate-500">Slug: <span class="font-semibold text-slate-700"><?php echo e($school->slug); ?></span></div>

                        <div class="mt-3 inline-flex items-center gap-2 rounded-full border border-black/10 bg-white px-3 py-1 text-xs font-semibold">
                            <span class="h-2 w-2 rounded-full <?php echo e($school->is_active ? 'bg-emerald-500' : 'bg-slate-400'); ?>"></span>
                            <?php echo e($school->is_active ? 'Active' : 'Inactive'); ?>

                        </div>
                    </div>

                    <div class="text-right">
                        <div class="text-[11px] text-slate-500">ID</div>
                        <div class="text-sm font-semibold text-slate-900">#<?php echo e($school->id); ?></div>
                    </div>
                </div>

                <div class="my-5 h-px bg-black/5"></div>

                <div class="flex items-center justify-between gap-2">
                    <a href="<?php echo e(route('super.schools.edit', $school)); ?>"
                       class="inline-flex items-center gap-2 rounded-2xl border border-black/10 bg-white px-4 py-2 text-sm font-semibold text-slate-800 hover:bg-white/80">
                        Modifier
                        <span>→</span>
                    </a>

                    <form method="POST" action="<?php echo e(route('super.schools.destroy', $school)); ?>"
                          onsubmit="return confirm('⚠️ Supprimer المدرسة نهائياً؟ (Hard delete + cascade)');">
                        <?php echo csrf_field(); ?>
                        <?php echo method_field('DELETE'); ?>
                        <button class="inline-flex items-center gap-2 rounded-2xl bg-red-600 px-4 py-2 text-sm font-semibold text-white shadow hover:bg-red-700">
                            Supprimer
                        </button>
                    </form>
                </div>
            </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <div class="col-span-full rounded-3xl border border-black/5 bg-white/70 p-6 text-slate-600">
                Aucune école.
            </div>
        <?php endif; ?>
    </div>

    <div class="mt-6">
        <?php echo e($schools->links()); ?>

    </div>
 <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginald78af2337813c4282340f200bfe4135c)): ?>
<?php $attributes = $__attributesOriginald78af2337813c4282340f200bfe4135c; ?>
<?php unset($__attributesOriginald78af2337813c4282340f200bfe4135c); ?>
<?php endif; ?>
<?php if (isset($__componentOriginald78af2337813c4282340f200bfe4135c)): ?>
<?php $component = $__componentOriginald78af2337813c4282340f200bfe4135c; ?>
<?php unset($__componentOriginald78af2337813c4282340f200bfe4135c); ?>
<?php endif; ?>
<?php /**PATH C:\xampp\htdocs\schoolapp\resources\views\super\schools\index.blade.php ENDPATH**/ ?>