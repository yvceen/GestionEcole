<?php if (isset($component)) { $__componentOriginal92475441c40768bbc1a643da1d2da6b5 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal92475441c40768bbc1a643da1d2da6b5 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.director-layout','data' => ['title' => 'Tableau de bord — Direction']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('director-layout'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => 'Tableau de bord — Direction']); ?>
    <?php
        // UI helpers
        $panel = "rounded-[28px] border border-black/5 bg-white/70 backdrop-blur-2xl shadow-[0_18px_45px_-35px_rgba(0,0,0,.45)]";
        $soft  = "border border-black/5 bg-white/60";

        $badge = function(string $text, string $tone = 'slate') {
            $map = [
                'green'  => 'bg-emerald-50 text-emerald-800 border-emerald-200',
                'red'    => 'bg-red-50 text-red-800 border-red-200',
                'amber'  => 'bg-amber-50 text-amber-800 border-amber-200',
                'blue'   => 'bg-sky-50 text-sky-800 border-sky-200',
                'slate'  => 'bg-slate-100 text-slate-800 border-slate-200',
                'purple' => 'bg-violet-50 text-violet-800 border-violet-200',
            ];
            $cls = $map[$tone] ?? $map['slate'];
            return "<span class=\"inline-flex items-center rounded-full border px-3 py-1 text-xs font-semibold {$cls}\">{$text}</span>";
        };

        $fmtDate = fn($d) => \Carbon\Carbon::parse($d)->translatedFormat('d M Y');

        // Global status tone
        $statusTone = match($globalStatus ?? 'OK') {
            'CRITIQUE'  => 'red',
            'ATTENTION' => 'amber',
            default     => 'green',
        };

        $statusLabel = match($globalStatus ?? 'OK') {
            'CRITIQUE'  => 'État global : Critique',
            'ATTENTION' => 'État global : À surveiller',
            default     => 'État global : OK',
        };

        $coursesTone = ($coverageCoursesPct ?? 0) < 60 ? 'red' : (($coverageCoursesPct ?? 0) < 85 ? 'amber' : 'green');
        $hwTone      = ($coverageHomeworksPct ?? 0) < 60 ? 'red' : (($coverageHomeworksPct ?? 0) < 85 ? 'amber' : 'green');
    ?>

    
    <div class="flex flex-col gap-3 sm:flex-row sm:items-end sm:justify-between">
        <div>
            <div class="flex flex-wrap items-center gap-2">
                <h1 class="text-2xl sm:text-3xl font-semibold tracking-tight text-slate-900">
                    Tableau de bord
                </h1>
                <?php echo $badge($statusLabel, $statusTone); ?>

            </div>

            <p class="mt-1 text-sm text-slate-500">
                Semaine : <?php echo e($fmtDate($startOfWeek)); ?> → <?php echo e($fmtDate($endOfWeek)); ?>

                <span class="mx-2 text-slate-300">•</span>
                Vue direction (suivi pédagogique)
            </p>
        </div>

        <div class="flex items-center gap-2">
            <a href="<?php echo e(route('director.results.index')); ?>"
               class="rounded-2xl border border-black/10 bg-white px-5 py-2.5 text-sm font-semibold hover:bg-slate-50">
                Voir les résultats →
            </a>
            <a href="<?php echo e(route('director.monitoring')); ?>"
               class="rounded-2xl bg-slate-900 px-5 py-2.5 text-sm font-semibold text-white hover:bg-black">
                Ouvrir le monitoring →
            </a>
        </div>
    </div>

    
    <div class="mt-6 grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4">
        <div class="<?php echo e($panel); ?> p-5">
            <div class="text-xs uppercase tracking-wider text-slate-500">Élèves</div>
            <div class="mt-2 flex items-end justify-between">
                <div class="text-3xl font-semibold text-slate-900"><?php echo e($studentsCount); ?></div>
                <?php echo $badge('Total inscrits', 'blue'); ?>

            </div>
            <div class="mt-2 text-xs text-slate-500">Nombre total d’élèves rattachés à l’établissement.</div>
        </div>

        <div class="<?php echo e($panel); ?> p-5">
            <div class="text-xs uppercase tracking-wider text-slate-500">Classes</div>
            <div class="mt-2 flex items-end justify-between">
                <div class="text-3xl font-semibold text-slate-900"><?php echo e($classroomsCount); ?></div>
                <?php echo $badge('Actives', 'purple'); ?>

            </div>
            <div class="mt-2 text-xs text-slate-500">Classes disponibles pour le suivi hebdomadaire.</div>
        </div>

        <div class="<?php echo e($panel); ?> p-5">
            <div class="text-xs uppercase tracking-wider text-slate-500">Enseignants</div>
            <div class="mt-2 flex items-end justify-between">
                <div class="text-3xl font-semibold text-slate-900"><?php echo e($teachersCount); ?></div>
                <div class="flex gap-2">
                    <?php echo $badge("Actifs : " . ($activeTeachers ?? 0), 'green'); ?>

                    <?php if(($inactiveTeachers ?? 0) > 0): ?>
                        <?php echo $badge("Inactifs : " . $inactiveTeachers, 'amber'); ?>

                    <?php endif; ?>
                </div>
            </div>
            <div class="mt-2 text-xs text-slate-500">Effectif enseignant et statut d’activité.</div>
        </div>

        <div class="<?php echo e($panel); ?> p-5">
            <div class="text-xs uppercase tracking-wider text-slate-500">Parents</div>
            <div class="mt-2 flex items-end justify-between">
                <div class="text-3xl font-semibold text-slate-900"><?php echo e($parentsCount); ?></div>
                <?php echo $badge('Comptes liés', 'slate'); ?>

            </div>
            <div class="mt-2 text-xs text-slate-500">Parents ayant un compte connecté à un élève.</div>
        </div>
    </div>

    
    <div class="mt-4 grid grid-cols-1 xl:grid-cols-3 gap-4">
        
        <div class="<?php echo e($panel); ?> p-6">
            <div class="flex items-center justify-between">
                <div class="text-sm font-semibold text-slate-900">Activité de la semaine</div>
                <div class="text-xs text-slate-500">Cours & devoirs</div>
            </div>

            <div class="mt-4 grid grid-cols-2 gap-3">
                <div class="rounded-2xl <?php echo e($soft); ?> p-4">
                    <div class="text-xs font-semibold text-slate-500">Cours publiés</div>
                    <div class="mt-1 text-2xl font-semibold text-slate-900"><?php echo e($coursesThisWeek); ?></div>
                    <div class="mt-2"><?php echo $badge("Couverture classes : {$coverageCoursesPct}%", $coursesTone); ?></div>
                </div>

                <div class="rounded-2xl <?php echo e($soft); ?> p-4">
                    <div class="text-xs font-semibold text-slate-500">Devoirs publiés</div>
                    <div class="mt-1 text-2xl font-semibold text-slate-900"><?php echo e($homeworksThisWeek); ?></div>
                    <div class="mt-2"><?php echo $badge("Couverture enseignants : {$coverageHomeworksPct}%", $hwTone); ?></div>
                </div>
            </div>

            <div class="mt-4 rounded-2xl <?php echo e($soft); ?> p-4">
                <div class="text-xs font-semibold text-slate-500 mb-2">Lecture rapide</div>
                <ul class="space-y-2 text-sm text-slate-700">
                    <li class="flex items-start gap-2">
                        <span class="mt-1 inline-block h-2.5 w-2.5 rounded-full bg-slate-900"></span>
                        <span>
                            <?php echo $badge("{$coverageCoursesPct}%", $coursesTone); ?>

                            des classes ont au moins <span class="font-semibold">1 cours</span> cette semaine.
                        </span>
                    </li>
                    <li class="flex items-start gap-2">
                        <span class="mt-1 inline-block h-2.5 w-2.5 rounded-full bg-slate-900"></span>
                        <span>
                            <?php echo $badge("{$coverageHomeworksPct}%", $hwTone); ?>

                            des enseignants ont publié au moins <span class="font-semibold">1 devoir</span> cette semaine.
                        </span>
                    </li>
                </ul>
            </div>
        </div>

        
        <div class="<?php echo e($panel); ?> p-6">
            <div class="text-sm font-semibold text-slate-900">Alertes intelligentes</div>
            <div class="mt-1 text-xs text-slate-500">Écarts détectés automatiquement (hebdomadaire)</div>

            <div class="mt-4 space-y-3">
                <div class="rounded-2xl <?php echo e($soft); ?> p-4">
                    <div class="flex items-center justify-between">
                        <div class="text-xs font-semibold text-slate-500">Classes sans cours</div>
                        <?php echo $badge('Priorité', ($classroomsNoCourses->count() ?? 0) ? 'amber' : 'green'); ?>

                    </div>

                    <div class="mt-2 flex flex-wrap gap-2">
                        <?php $__empty_1 = true; $__currentLoopData = $classroomsNoCourses; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $c): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                            <?php echo $badge($c->name, 'amber'); ?>

                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                            <span class="text-sm text-slate-600">✅ Toutes les classes ont au moins un cours.</span>
                        <?php endif; ?>
                    </div>
                </div>

                <div class="rounded-2xl <?php echo e($soft); ?> p-4">
                    <div class="flex items-center justify-between">
                        <div class="text-xs font-semibold text-slate-500">Enseignants sans devoir</div>
                        <?php echo $badge('Suivi', ($teachersNoHomeworks->count() ?? 0) ? 'amber' : 'green'); ?>

                    </div>

                    <div class="mt-2 flex flex-wrap gap-2">
                        <?php $__empty_1 = true; $__currentLoopData = $teachersNoHomeworks; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $t): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                            <?php echo $badge($t->name, ((int)($t->is_active ?? 1) === 1) ? 'amber' : 'slate'); ?>

                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                            <span class="text-sm text-slate-600">✅ Tous les enseignants ont publié des devoirs.</span>
                        <?php endif; ?>
                    </div>

                    <div class="mt-3 text-xs text-slate-500">
                        Astuce : contactez les enseignants listés pour régulariser la planification.
                    </div>
                </div>
            </div>
        </div>

        
        <div class="<?php echo e($panel); ?> p-6">
            <div class="flex items-center justify-between">
                <div class="text-sm font-semibold text-slate-900">Classes à la traîne (Top 20)</div>
                <div class="text-xs text-slate-500">Activité la plus faible</div>
            </div>

            <div class="mt-4 space-y-2">
                <?php $__empty_1 = true; $__currentLoopData = $laggingClassrooms; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $c): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <?php
                        $activity = (int)($c->activity_week ?? 0);
                        $tone = $activity === 0 ? 'red' : ($activity <= 1 ? 'amber' : 'green');
                    ?>

                    <div class="flex items-center justify-between rounded-2xl <?php echo e($soft); ?> px-4 py-3">
                        <div class="min-w-0">
                            <div class="truncate text-sm font-semibold text-slate-900"><?php echo e($c->name); ?></div>
                            <div class="text-xs text-slate-500">
                                Enseignants : <?php echo e($c->teachers_count ?? 0); ?>

                                <span class="mx-2 text-slate-300">•</span>
                                <?php echo $badge("Activité : {$activity}", $tone); ?>

                            </div>
                        </div>

                        <div class="text-right text-xs text-slate-700">
                            <div class="font-semibold">Cours : <?php echo e($c->courses_week); ?></div>
                            <div class="text-slate-500">Devoirs : <?php echo e($c->homeworks_week); ?></div>
                        </div>
                    </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <div class="rounded-2xl <?php echo e($soft); ?> p-6 text-sm text-slate-600">
                        Aucune donnée pour le classement cette semaine.
                    </div>
                <?php endif; ?>
            </div>

            <div class="mt-4 text-xs text-slate-500">
                Conseil : utilisez ce classement pour prioriser le suivi des classes avec activité faible.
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
<?php /**PATH C:\xampp\htdocs\schoolapp\resources\views\director\dashboard.blade.php ENDPATH**/ ?>