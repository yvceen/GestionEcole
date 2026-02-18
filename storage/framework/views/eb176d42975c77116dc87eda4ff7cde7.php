<?php if (isset($component)) { $__componentOriginal8223be57448bff561e5e3ef4cfcc63fb = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal8223be57448bff561e5e3ef4cfcc63fb = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.teacher-layout','data' => ['title' => 'Évaluations']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('teacher-layout'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => 'Évaluations']); ?>
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-semibold text-slate-900">Évaluations</h1>
            <p class="text-sm text-slate-500 mt-1">جدولة الفروض والامتحانات</p>
        </div>

        <a href="<?php echo e(route('teacher.assessments.create')); ?>"
           class="rounded-2xl bg-black text-white px-5 py-2.5 text-sm font-semibold hover:bg-slate-900">
            + Nouvelle évaluation
        </a>
    </div>

    <?php if(session('success')): ?>
        <div class="mt-5 rounded-3xl border border-emerald-200 bg-emerald-50 p-4 text-emerald-900">
            <?php echo e(session('success')); ?>

        </div>
    <?php endif; ?>

    <div class="mt-6 grid gap-4">
        <?php $__currentLoopData = $assessments; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $a): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <div class="rounded-[28px] border border-black/10 bg-white/80 p-5">
                <div class="font-semibold text-slate-900"><?php echo e($a->title); ?></div>
                <div class="text-sm text-slate-600 mt-1">
                    Date: <span class="font-semibold"><?php echo e($a->date->format('Y-m-d')); ?></span> • Note /<?php echo e($a->max_score); ?>

                </div>
            </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </div>

    <div class="mt-6">
        <?php echo e($assessments->links()); ?>

    </div>
 <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal8223be57448bff561e5e3ef4cfcc63fb)): ?>
<?php $attributes = $__attributesOriginal8223be57448bff561e5e3ef4cfcc63fb; ?>
<?php unset($__attributesOriginal8223be57448bff561e5e3ef4cfcc63fb); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal8223be57448bff561e5e3ef4cfcc63fb)): ?>
<?php $component = $__componentOriginal8223be57448bff561e5e3ef4cfcc63fb; ?>
<?php unset($__componentOriginal8223be57448bff561e5e3ef4cfcc63fb); ?>
<?php endif; ?>
<?php /**PATH C:\xampp\htdocs\schoolapp\resources\views\teacher\assessments\index.blade.php ENDPATH**/ ?>