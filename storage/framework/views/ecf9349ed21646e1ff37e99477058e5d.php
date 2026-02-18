<?php if (isset($component)) { $__componentOriginal8223be57448bff561e5e3ef4cfcc63fb = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal8223be57448bff561e5e3ef4cfcc63fb = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.teacher-layout','data' => ['title' => 'Espace Enseignant']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('teacher-layout'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => 'Espace Enseignant']); ?>
     <?php $__env->slot('header', null, []); ?> Tableau de bord <?php $__env->endSlot(); ?>

    <?php
        // ✅ Defaults باش ما يطيحش view
        $startOfWeek = $startOfWeek ?? now()->startOfWeek();
        $endOfWeek   = $endOfWeek ?? now()->endOfWeek();

        $kpis = $kpis ?? [
            'courses_total' => 0,
            'courses_week' => 0,
            'grades_week' => 0,
            'attendance_week' => 0,
            'assessments_week' => 0,
        ];

        $alerts = $alerts ?? [
            'classrooms_no_courses' => collect(),
            'classrooms_no_grades'  => collect(),
            'hint' => "Publiez au moins 1 cours + 1 évaluation par classe chaque semaine.",
        ];

        $ranking = $ranking ?? [
            'top' => collect(),
            'low' => collect(),
        ];

        $latest = $latest ?? [
            'courses' => collect(),
            'grades' => collect(),
            'attendances' => collect(),
        ];

        $analysis = $analysis ?? [
            'avg' => null,
            'min' => null,
            'max' => null,
            'distribution' => [
                ['label'=>'0–5','value'=>0],
                ['label'=>'5–10','value'=>0],
                ['label'=>'10–15','value'=>0],
                ['label'=>'15–20','value'=>0],
            ],
        ];

        $card = "rounded-[28px] border border-black/5 bg-white/70 backdrop-blur-2xl shadow-[0_18px_45px_-35px_rgba(0,0,0,.45)]";
        $chip = "inline-flex items-center rounded-full border border-black/10 bg-white px-3 py-1 text-xs font-semibold text-slate-700";
        $mini = "rounded-2xl border border-black/5 bg-white/60 p-4";
    ?>

    
    <div class="<?php echo e($card); ?> p-6">
        <div class="flex flex-col gap-4 md:flex-row md:items-start md:justify-between">
            <div>
                <div class="text-2xl md:text-3xl font-semibold text-slate-900">Bienvenue 👋</div>
                <div class="mt-1 text-sm text-slate-500">
                    Vue rapide : cours, évaluations, notes, absences — tout est visible par la direction automatiquement.
                </div>

                <div class="mt-4 flex flex-wrap gap-2">
                    <span class="<?php echo e($chip); ?>">Semaine : <?php echo e($startOfWeek->format('d/m/Y')); ?> → <?php echo e($endOfWeek->format('d/m/Y')); ?></span>
                    <span class="<?php echo e($chip); ?>">Objectif : régularité + suivi clair</span>
                </div>
            </div>

            <div class="flex flex-wrap gap-2">
                <a href="<?php echo e(route('teacher.courses.create')); ?>"
                   class="rounded-2xl bg-slate-900 px-5 py-2.5 text-sm font-semibold text-white hover:bg-black">
                    + Nouveau cours
                </a>

                <a href="<?php echo e(route('teacher.assessments.create')); ?>"
                   class="rounded-2xl border border-black/10 bg-white px-5 py-2.5 text-sm font-semibold hover:bg-slate-50">
                    + Nouvelle évaluation
                </a>

                <a href="<?php echo e(route('teacher.grades.index')); ?>"
                   class="rounded-2xl border border-black/10 bg-white px-5 py-2.5 text-sm font-semibold hover:bg-slate-50">
                    Saisir des notes →
                </a>

                <a href="<?php echo e(route('teacher.attendance.index')); ?>"
                   class="rounded-2xl border border-black/10 bg-white px-5 py-2.5 text-sm font-semibold hover:bg-slate-50">
                    Absences →
                </a>
            </div>
        </div>
    </div>

    
    <div class="mt-6 grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-5 gap-4">
        <div class="<?php echo e($card); ?> p-5">
            <div class="text-xs uppercase tracking-wider text-slate-500">Cours (total)</div>
            <div class="mt-2 text-3xl font-semibold text-slate-900"><?php echo e($kpis['courses_total']); ?></div>
            <div class="mt-2 text-xs text-slate-500">Depuis le début</div>
        </div>

        <div class="<?php echo e($card); ?> p-5">
            <div class="text-xs uppercase tracking-wider text-slate-500">Cours (semaine)</div>
            <div class="mt-2 text-3xl font-semibold text-slate-900"><?php echo e($kpis['courses_week']); ?></div>
            <div class="mt-2 text-xs text-slate-500">Cette semaine</div>
        </div>

        <div class="<?php echo e($card); ?> p-5">
            <div class="text-xs uppercase tracking-wider text-slate-500">Évaluations (semaine)</div>
            <div class="mt-2 text-3xl font-semibold text-slate-900"><?php echo e($kpis['assessments_week']); ?></div>
            <div class="mt-2 text-xs text-slate-500">Contrôles / examens</div>
        </div>

        <div class="<?php echo e($card); ?> p-5">
            <div class="text-xs uppercase tracking-wider text-slate-500">Notes saisies (semaine)</div>
            <div class="mt-2 text-3xl font-semibold text-slate-900"><?php echo e($kpis['grades_week']); ?></div>
            <div class="mt-2 text-xs text-slate-500">Toutes matières</div>
        </div>

        <div class="<?php echo e($card); ?> p-5">
            <div class="text-xs uppercase tracking-wider text-slate-500">Absences (semaine)</div>
            <div class="mt-2 text-3xl font-semibold text-slate-900"><?php echo e($kpis['attendance_week']); ?></div>
            <div class="mt-2 text-xs text-slate-500">Présent / absent / retard</div>
        </div>
    </div>

    
    <div class="mt-4 grid grid-cols-1 xl:grid-cols-3 gap-4">

        
        <div class="<?php echo e($card); ?> p-6">
            <div class="text-sm font-semibold text-slate-900">Smart Alerts</div>
            <div class="mt-1 text-xs text-slate-500">Détection automatique (hebdo)</div>

            <div class="mt-4 space-y-3">
                <div class="<?php echo e($mini); ?>">
                    <div class="text-xs font-semibold text-slate-500">Classes sans cours (semaine)</div>
                    <div class="mt-2 flex flex-wrap gap-2">
                        <?php $__empty_1 = true; $__currentLoopData = $alerts['classrooms_no_courses']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $c): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                            <span class="rounded-full bg-amber-50 text-amber-700 border border-amber-200 px-3 py-1 text-xs font-semibold">
                                <?php echo e($c->name ?? 'Classe'); ?>

                            </span>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                            <div class="text-sm text-slate-600">✅ Toutes les classes ont au moins 1 cours</div>
                        <?php endif; ?>
                    </div>
                </div>

                <div class="<?php echo e($mini); ?>">
                    <div class="text-xs font-semibold text-slate-500">Classes sans notes (semaine)</div>
                    <div class="mt-2 flex flex-wrap gap-2">
                        <?php $__empty_1 = true; $__currentLoopData = $alerts['classrooms_no_grades']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $c): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                            <span class="rounded-full bg-red-50 text-red-700 border border-red-200 px-3 py-1 text-xs font-semibold">
                                <?php echo e($c->name ?? 'Classe'); ?>

                            </span>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                            <div class="text-sm text-slate-600">✅ Notes saisies pour toutes les classes</div>
                        <?php endif; ?>
                    </div>
                </div>

                <div class="<?php echo e($mini); ?>">
                    <div class="text-xs font-semibold text-slate-500">Conseil</div>
                    <div class="mt-2 text-sm text-slate-700">
                        <?php echo e($alerts['hint'] ?? "Publiez au moins 1 cours + 1 évaluation par classe chaque semaine."); ?>

                    </div>
                </div>
            </div>
        </div>

        
        <div class="<?php echo e($card); ?> p-6">
            <div class="flex items-center justify-between">
                <div class="text-sm font-semibold text-slate-900">Analyse des notes</div>
                <div class="text-xs text-slate-500">Semaine</div>
            </div>

            <div class="mt-4 grid grid-cols-3 gap-3">
                <div class="<?php echo e($mini); ?>">
                    <div class="text-xs font-semibold text-slate-500">Moyenne</div>
                    <div class="mt-1 text-2xl font-semibold text-slate-900">
                        <?php echo e($analysis['avg'] !== null ? number_format($analysis['avg'],2) : '—'); ?>

                    </div>
                </div>
                <div class="<?php echo e($mini); ?>">
                    <div class="text-xs font-semibold text-slate-500">Min</div>
                    <div class="mt-1 text-2xl font-semibold text-slate-900">
                        <?php echo e($analysis['min'] !== null ? number_format($analysis['min'],2) : '—'); ?>

                    </div>
                </div>
                <div class="<?php echo e($mini); ?>">
                    <div class="text-xs font-semibold text-slate-500">Max</div>
                    <div class="mt-1 text-2xl font-semibold text-slate-900">
                        <?php echo e($analysis['max'] !== null ? number_format($analysis['max'],2) : '—'); ?>

                    </div>
                </div>
            </div>

            <div class="mt-4 <?php echo e($mini); ?>">
                <div class="text-xs font-semibold text-slate-500">Distribution (sur 20)</div>
                <div class="mt-3 space-y-2">
                    <?php $__currentLoopData = $analysis['distribution']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $d): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <?php
                            $v = (int)($d['value'] ?? 0);
                            $pct = min(100, $v * 10); // simple bar (juste visuel)
                        ?>
                        <div>
                            <div class="flex items-center justify-between text-xs">
                                <div class="font-semibold text-slate-700"><?php echo e($d['label']); ?></div>
                                <div class="text-slate-500"><?php echo e($v); ?></div>
                            </div>
                            <div class="mt-1 h-2 w-full rounded-full bg-slate-100 overflow-hidden">
                                <div class="h-2 rounded-full bg-slate-900" style="width: <?php echo e($pct); ?>%"></div>
                            </div>
                        </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>
            </div>
        </div>

        
        <div class="<?php echo e($card); ?> p-6">
            <div class="flex items-center justify-between">
                <div class="text-sm font-semibold text-slate-900">Classes — activité</div>
                <div class="text-xs text-slate-500">Semaine</div>
            </div>

            <div class="mt-4">
                <div class="text-xs font-semibold text-slate-500">Top (les plus actives)</div>
                <div class="mt-2 space-y-2">
                    <?php $__empty_1 = true; $__currentLoopData = $ranking['top']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $c): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <div class="flex items-center justify-between rounded-2xl border border-black/5 bg-white/60 px-4 py-3">
                            <div class="min-w-0">
                                <div class="truncate text-sm font-semibold text-slate-900"><?php echo e($c['name'] ?? 'Classe'); ?></div>
                                <div class="text-xs text-slate-500">Cours: <?php echo e($c['courses'] ?? 0); ?> • Notes: <?php echo e($c['grades'] ?? 0); ?></div>
                            </div>
                            <span class="rounded-full bg-emerald-50 text-emerald-700 border border-emerald-200 px-3 py-1 text-xs font-semibold">
                                <?php echo e($c['score'] ?? 0); ?> pts
                            </span>
                        </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <div class="text-sm text-slate-600">Aucune donnée.</div>
                    <?php endif; ?>
                </div>
            </div>

            <div class="mt-4">
                <div class="text-xs font-semibold text-slate-500">Low (à booster)</div>
                <div class="mt-2 space-y-2">
                    <?php $__empty_1 = true; $__currentLoopData = $ranking['low']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $c): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <div class="flex items-center justify-between rounded-2xl border border-black/5 bg-white/60 px-4 py-3">
                            <div class="min-w-0">
                                <div class="truncate text-sm font-semibold text-slate-900"><?php echo e($c['name'] ?? 'Classe'); ?></div>
                                <div class="text-xs text-slate-500">Cours: <?php echo e($c['courses'] ?? 0); ?> • Notes: <?php echo e($c['grades'] ?? 0); ?></div>
                            </div>
                            <span class="rounded-full bg-amber-50 text-amber-700 border border-amber-200 px-3 py-1 text-xs font-semibold">
                                <?php echo e($c['score'] ?? 0); ?> pts
                            </span>
                        </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <div class="text-sm text-slate-600">Aucune donnée.</div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>

    
    <div class="mt-6 grid grid-cols-1 xl:grid-cols-2 gap-4">

        
        <div class="<?php echo e($card); ?> overflow-hidden">
            <div class="flex items-center justify-between border-b border-black/5 bg-white/60 px-6 py-4">
                <div class="text-sm font-semibold text-slate-900">Derniers cours</div>
                <a href="<?php echo e(route('teacher.courses.index')); ?>" class="text-xs font-semibold text-slate-700 hover:underline">
                    Voir tout →
                </a>
            </div>
            <div class="p-6 space-y-3">
                <?php $__empty_1 = true; $__currentLoopData = $latest['courses']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $it): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <div class="rounded-2xl border border-black/5 bg-white/60 p-4">
                        <div class="text-sm font-semibold text-slate-900"><?php echo e($it['title'] ?? 'Cours'); ?></div>
                        <div class="mt-1 text-xs text-slate-500">
                            <?php echo e($it['date'] ?? ''); ?>

                            <?php if(!empty($it['classroom'])): ?> • Classe : <?php echo e($it['classroom']); ?> <?php endif; ?>
                        </div>
                    </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <div class="text-sm text-slate-600">Aucun cours récent.</div>
                <?php endif; ?>
            </div>
        </div>

        
        <div class="<?php echo e($card); ?> overflow-hidden">
            <div class="flex items-center justify-between border-b border-black/5 bg-white/60 px-6 py-4">
                <div class="text-sm font-semibold text-slate-900">Dernières saisies</div>
                <div class="text-xs text-slate-500">Notes / absences</div>
            </div>

            <div class="p-6 space-y-4">
                <div class="rounded-2xl border border-black/5 bg-white/60 p-4">
                    <div class="text-xs font-semibold text-slate-500">Notes (récentes)</div>
                    <div class="mt-3 space-y-2">
                        <?php $__empty_1 = true; $__currentLoopData = $latest['grades']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $g): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                            <div class="flex items-center justify-between gap-3">
                                <div class="min-w-0">
                                    <div class="truncate text-sm font-semibold text-slate-900">
                                        <?php echo e($g['student'] ?? 'Élève'); ?>

                                        <?php if(!empty($g['subject'])): ?> • <?php echo e($g['subject']); ?> <?php endif; ?>
                                    </div>
                                    <div class="text-xs text-slate-500">
                                        <?php echo e($g['date'] ?? ''); ?>

                                        <?php if(!empty($g['classroom'])): ?> • <?php echo e($g['classroom']); ?> <?php endif; ?>
                                    </div>
                                </div>
                                <span class="rounded-full bg-slate-900 text-white px-3 py-1 text-xs font-semibold">
                                    <?php echo e($g['score'] ?? '—'); ?>

                                </span>
                            </div>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                            <div class="text-sm text-slate-600">Aucune note récente.</div>
                        <?php endif; ?>
                    </div>
                </div>

                <div class="rounded-2xl border border-black/5 bg-white/60 p-4">
                    <div class="text-xs font-semibold text-slate-500">Absences (récentes)</div>
                    <div class="mt-3 space-y-2">
                        <?php $__empty_1 = true; $__currentLoopData = $latest['attendances']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $a): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                            <div class="flex items-center justify-between gap-3">
                                <div class="min-w-0">
                                    <div class="truncate text-sm font-semibold text-slate-900"><?php echo e($a['student'] ?? 'Élève'); ?></div>
                                    <div class="text-xs text-slate-500">
                                        <?php echo e($a['date'] ?? ''); ?>

                                        <?php if(!empty($a['classroom'])): ?> • <?php echo e($a['classroom']); ?> <?php endif; ?>
                                    </div>
                                </div>

                                <?php $st = strtolower((string)($a['status'] ?? '')); ?>
                                <?php if($st === 'absent'): ?>
                                    <span class="rounded-full bg-red-50 text-red-700 border border-red-200 px-3 py-1 text-xs font-semibold">Absent</span>
                                <?php elseif($st === 'late' || $st === 'retard'): ?>
                                    <span class="rounded-full bg-amber-50 text-amber-700 border border-amber-200 px-3 py-1 text-xs font-semibold">En retard</span>
                                <?php else: ?>
                                    <span class="rounded-full bg-emerald-50 text-emerald-700 border border-emerald-200 px-3 py-1 text-xs font-semibold">Présent</span>
                                <?php endif; ?>
                            </div>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                            <div class="text-sm text-slate-600">Aucune absence récente.</div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>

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
<?php endif; ?><?php /**PATH C:\xampp\htdocs\schoolapp\resources\views\teacher\dashboard.blade.php ENDPATH**/ ?>