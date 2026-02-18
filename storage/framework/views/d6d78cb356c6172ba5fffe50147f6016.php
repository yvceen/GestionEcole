<?php if (isset($component)) { $__componentOriginale6bb6d51ea1728354169f27061d92679 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginale6bb6d51ea1728354169f27061d92679 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.student-layout','data' => ['title' => 'Espace Eleve']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('student-layout'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => 'Espace Eleve']); ?>
    <section class="app-card p-6 sm:p-8">
        <div class="flex flex-col gap-6 md:flex-row md:items-start md:justify-between">
            <div>
                <p class="text-xs font-semibold uppercase tracking-[0.2em] text-slate-500">Bienvenue</p>
                <h1 class="mt-2 text-2xl font-bold text-slate-900"><?php echo e($student->full_name); ?></h1>
                <p class="mt-2 text-sm text-slate-600">
                    Classe: <span class="font-semibold text-slate-900"><?php echo e($student->classroom?->name ?? '-'); ?></span>
                    <?php if($student->classroom?->level?->name): ?>
                        | Niveau: <span class="font-semibold text-slate-900"><?php echo e($student->classroom->level->name); ?></span>
                    <?php endif; ?>
                </p>
            </div>
            <a href="<?php echo e(route('student.courses.index')); ?>" class="app-button-soft inline-flex items-center justify-center rounded-2xl bg-slate-900 px-5 py-3 text-sm font-semibold text-white hover:bg-black">
                Voir mes cours
            </a>
        </div>
    </section>

    <section class="mt-6 grid grid-cols-1 gap-4 sm:grid-cols-2">
        <a href="<?php echo e(route('student.courses.index')); ?>" class="app-card group p-6 transition hover:-translate-y-0.5">
            <p class="text-xs font-semibold uppercase tracking-[0.2em] text-slate-500">Cours</p>
            <p class="mt-3 text-3xl font-bold text-slate-900"><?php echo e($coursesCount); ?></p>
            <p class="mt-2 text-sm text-slate-600">Documents et contenus publies par vos enseignants.</p>
            <p class="mt-4 text-sm font-semibold text-slate-900">Ouvrir -></p>
        </a>

        <a href="<?php echo e(route('student.homeworks.index')); ?>" class="app-card group p-6 transition hover:-translate-y-0.5">
            <p class="text-xs font-semibold uppercase tracking-[0.2em] text-slate-500">Devoirs</p>
            <p class="mt-3 text-3xl font-bold text-slate-900"><?php echo e($homeworksCount); ?></p>
            <p class="mt-2 text-sm text-slate-600">Travaux a faire et echeances de votre classe.</p>
            <p class="mt-4 text-sm font-semibold text-slate-900">Ouvrir -></p>
        </a>
    </section>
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
<?php /**PATH C:\xampp\htdocs\schoolapp\resources\views/student/dashboard.blade.php ENDPATH**/ ?>