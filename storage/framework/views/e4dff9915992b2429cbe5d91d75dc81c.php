<?php if (isset($component)) { $__componentOriginal7801cb3edc18a8c0615a581fd0d7adad = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal7801cb3edc18a8c0615a581fd0d7adad = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.parent-layout','data' => ['title' => 'Espace Parent']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('parent-layout'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => 'Espace Parent']); ?>
<?php
    // expected: $courses, $children, $q, $childId
?>

<div class="space-y-6">

    
    <div class="flex flex-col gap-4 md:flex-row md:items-end md:justify-between">
        <div>
            <h1 class="text-3xl font-semibold tracking-tight text-slate-900">Cours</h1>
            <p class="mt-1 text-sm text-slate-500">
                Cours partagés pour les classes de vos enfants (fichiers, images, PDF).
            </p>
        </div>

        
        <form method="GET" class="flex flex-col gap-2 sm:flex-row sm:items-center">
            <div class="relative">
                <input name="q" value="<?php echo e($q); ?>"
                    class="w-full sm:w-64 rounded-2xl border border-black/10 bg-white/70 px-4 py-2 text-sm shadow-sm focus:outline-none focus:ring-2 focus:ring-black/10"
                    placeholder="Rechercher un cours…" />
            </div>

            <select name="child_id"
                class="w-full sm:w-64 rounded-2xl border border-black/10 bg-white/70 px-4 py-2 text-sm shadow-sm focus:outline-none focus:ring-2 focus:ring-black/10">
                <option value="">Tous mes enfants</option>
                <?php $__currentLoopData = $children; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $c): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <option value="<?php echo e($c->id); ?>" <?php if((string)$childId === (string)$c->id): echo 'selected'; endif; ?>>
                        <?php echo e($c->full_name); ?> — <?php echo e($c->classroom?->name ?? '—'); ?>

                    </option>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </select>

            <button class="rounded-2xl bg-slate-900 px-4 py-2 text-sm font-semibold text-white shadow hover:bg-black transition">
                Filtrer
            </button>
        </form>
    </div>

    
    <div class="rounded-[26px] border border-black/5 bg-white/70 backdrop-blur-2xl p-5 shadow-[0_18px_55px_-45px_rgba(0,0,0,.45)]">
        <div class="flex flex-col gap-2 sm:flex-row sm:items-center sm:justify-between">
            <div class="flex items-center gap-2 text-sm font-semibold text-slate-900">
                <span class="h-2 w-2 rounded-full bg-emerald-500"></span>
                Téléchargement sécurisé
            </div>
            <div class="text-xs text-slate-600">
                Vous voyez uniquement les cours des classes associées à vos enfants.
            </div>
        </div>
    </div>

    
    <div class="space-y-4">
        <?php if($courses instanceof \Illuminate\Support\Collection): ?>
            <div class="rounded-[26px] border border-black/5 bg-white/70 p-6 text-slate-700">
                Aucun cours (pas de classe associée).
            </div>
        <?php elseif($courses->isEmpty()): ?>
            <div class="rounded-[26px] border border-black/5 bg-white/70 p-6">
                <div class="text-base font-semibold text-slate-900">Aucun cours pour le moment</div>
                <div class="mt-1 text-sm text-slate-600">
                    Quand les enseignants publieront des cours, ils apparaîtront ici avec les fichiers.
                </div>
            </div>
        <?php else: ?>
            <?php $__currentLoopData = $courses; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $course): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <article class="relative overflow-hidden rounded-[30px] border border-black/5 bg-white/70 backdrop-blur-2xl p-6 shadow-[0_22px_70px_-55px_rgba(0,0,0,.55)]">
                    <div class="pointer-events-none absolute -top-24 -right-24 h-64 w-64 rounded-full bg-gradient-to-br from-indigo-200/35 to-white/10 blur-3xl"></div>

                    <div class="relative flex flex-col gap-4 lg:flex-row lg:items-start lg:justify-between">
                        <div class="min-w-0">
                            <div class="flex flex-wrap items-center gap-2">
                                <h3 class="text-xl font-semibold text-slate-900"><?php echo e($course->title); ?></h3>

                                <span class="rounded-full border border-black/10 bg-white/80 px-3 py-1 text-xs font-semibold text-slate-700">
                                    <?php echo e($course->classroom?->name ?? 'Classe'); ?>

                                </span>

                                <span class="rounded-full border border-black/10 bg-white/80 px-3 py-1 text-xs font-semibold text-slate-700">
                                    <?php echo e($course->classroom?->level?->name ?? 'Niveau'); ?>

                                </span>
                            </div>

                            <div class="mt-1 text-xs text-slate-500">
                                Publié le <?php echo e(optional($course->created_at)->format('Y-m-d H:i')); ?>

                                <?php if($course->teacher): ?> • Par <?php echo e($course->teacher->name); ?> <?php endif; ?>
                            </div>

                            <?php if($course->description): ?>
                                <p class="mt-3 text-sm leading-relaxed text-slate-700">
                                    <?php echo e($course->description); ?>

                                </p>
                            <?php endif; ?>
                        </div>

                        <div class="shrink-0">
                            <div class="relative overflow-hidden rounded-2xl border border-black/5 bg-white/70 px-4 py-3 text-sm">
                                <div class="text-xs uppercase tracking-wider text-slate-500">Pièces jointes</div>
                                <div class="mt-1 text-2xl font-semibold text-slate-900">
                                    <?php echo e($course->attachments->count()); ?>

                                </div>
                                <div class="mt-1 text-xs text-slate-500">Fichier(s)</div>
                            </div>
                        </div>
                    </div>

                    
                    <?php if($course->attachments->isNotEmpty()): ?>
                        <div class="mt-5 grid grid-cols-1 gap-3 sm:grid-cols-2 xl:grid-cols-3">
                            <?php $__currentLoopData = $course->attachments; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $att): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <div class="group flex items-center justify-between gap-3 rounded-2xl border border-black/10 bg-white/70 px-4 py-3 shadow-sm hover:shadow transition">
                                    <div class="min-w-0">
                                        <div class="truncate font-semibold text-slate-900">
                                            <?php echo e($att->original_name); ?>

                                        </div>
                                        <div class="text-xs text-slate-500">
                                            <?php echo e($att->mime ?? 'file'); ?>

                                            <?php if($att->size): ?> • <?php echo e(number_format($att->size / 1024, 0)); ?> KB <?php endif; ?>
                                        </div>
                                    </div>

                                    <a href="<?php echo e(route('parent.courses.attachments.download', $att)); ?>"
                                       class="inline-flex items-center gap-2 rounded-2xl bg-slate-900 px-3 py-2 text-xs font-semibold text-white hover:bg-black transition">
                                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none">
                                            <path d="M12 3v10m0 0l4-4m-4 4l-4-4" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
                                            <path d="M4 17v3a1 1 0 001 1h14a1 1 0 001-1v-3" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
                                        </svg>
                                        Télécharger
                                    </a>
                                </div>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </div>
                    <?php else: ?>
                        <div class="mt-5 rounded-2xl border border-black/5 bg-white/60 p-4 text-sm text-slate-600">
                            Aucun fichier joint pour ce cours.
                        </div>
                    <?php endif; ?>
                </article>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

            <div class="pt-2">
                <?php echo e($courses->links()); ?>

            </div>
        <?php endif; ?>
    </div>

</div>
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
<?php /**PATH C:\xampp\htdocs\schoolapp\resources\views/parent/courses.blade.php ENDPATH**/ ?>