<?php if (isset($component)) { $__componentOriginal92475441c40768bbc1a643da1d2da6b5 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal92475441c40768bbc1a643da1d2da6b5 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.director-layout','data' => ['title' => 'Résultats & Analyses']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('director-layout'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => 'Résultats & Analyses']); ?>
    <div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
        <div>
            <h1 class="text-2xl font-semibold tracking-tight text-slate-900">Résultats & Analyses</h1>
            <p class="mt-1 text-sm text-slate-500">
                Suivi des notes par classe, matière et enseignant + détection des élèves en difficulté.
            </p>
        </div>
    </div>

    
    <div class="mt-6 grid grid-cols-1 gap-4 md:grid-cols-3">
        <div class="rounded-[28px] border border-black/10 bg-white/80 p-5 shadow-sm">
            <div class="text-xs font-semibold text-slate-500">Total des notes (filtres inclus)</div>
            <div class="mt-2 text-3xl font-semibold text-slate-900"><?php echo e($totalNotes ?? 0); ?></div>
            <div class="mt-1 text-xs text-slate-500">Basé sur les notes saisies par les enseignants.</div>
        </div>

        <div class="rounded-[28px] border border-black/10 bg-white/80 p-5 shadow-sm">
            <div class="text-xs font-semibold text-slate-500">Moyenne globale</div>
            <div class="mt-2 text-3xl font-semibold text-slate-900">
                <?php echo e($globalAvg !== null ? number_format((float)$globalAvg, 2) : '—'); ?>

                <span class="text-sm font-semibold text-slate-500">/20</span>
            </div>
            <div class="mt-1 text-xs text-slate-500">Moyenne calculée sur les notes filtrées.</div>
        </div>

        <div class="rounded-[28px] border border-black/10 bg-white/80 p-5 shadow-sm">
            <div class="text-xs font-semibold text-slate-500">Élèves en difficulté</div>
            <div class="mt-2 text-3xl font-semibold text-slate-900"><?php echo e($studentsDifficultyCount ?? 0); ?></div>
            <div class="mt-1 text-xs text-slate-500">
                Seuil actuel : moyenne &lt; <?php echo e($difficultyThreshold ?? 10); ?> /20 (modifiable).
            </div>
        </div>
    </div>

    
    <form method="GET" class="mt-6 rounded-[28px] border border-black/10 bg-white/80 p-5 shadow-sm">
        <div class="grid grid-cols-1 gap-3 md:grid-cols-5">
            <div>
                <label class="block text-xs font-semibold text-slate-600 mb-1">Classe</label>
                <select name="classroom_id" class="w-full rounded-2xl border border-black/10 bg-white px-4 py-2.5 text-sm">
                    <option value="">Toutes</option>
                    <?php $__currentLoopData = ($classrooms ?? []); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $c): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option value="<?php echo e($c->id); ?>" <?php if((string)$classroomId === (string)$c->id): echo 'selected'; endif; ?>>
                            <?php echo e($c->name ?? ('Classe #' . $c->id)); ?>

                        </option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </select>
            </div>

            <div>
                <label class="block text-xs font-semibold text-slate-600 mb-1">Matière</label>
                <select name="subject_id" class="w-full rounded-2xl border border-black/10 bg-white px-4 py-2.5 text-sm">
                    <option value="">Toutes</option>
                    <?php $__currentLoopData = ($subjects ?? []); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $s): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option value="<?php echo e($s->id); ?>" <?php if((string)$subjectId === (string)$s->id): echo 'selected'; endif; ?>>
                            <?php echo e($s->name ?? ('Matière #' . $s->id)); ?>

                        </option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </select>
            </div>

            <div>
                <label class="block text-xs font-semibold text-slate-600 mb-1">Enseignant</label>
                <select name="teacher_id" class="w-full rounded-2xl border border-black/10 bg-white px-4 py-2.5 text-sm">
                    <option value="">Tous</option>
                    <?php $__currentLoopData = ($teachers ?? []); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $t): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option value="<?php echo e($t->id); ?>" <?php if((string)$teacherId === (string)$t->id): echo 'selected'; endif; ?>>
                            <?php echo e($t->name ?? ('Prof #' . $t->id)); ?>

                        </option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </select>
            </div>

            <div>
                <label class="block text-xs font-semibold text-slate-600 mb-1">Du</label>
                <input type="date" name="from" value="<?php echo e($from); ?>"
                       class="w-full rounded-2xl border border-black/10 bg-white px-4 py-2.5 text-sm" />
            </div>

            <div>
                <label class="block text-xs font-semibold text-slate-600 mb-1">Au</label>
                <input type="date" name="to" value="<?php echo e($to); ?>"
                       class="w-full rounded-2xl border border-black/10 bg-white px-4 py-2.5 text-sm" />
            </div>
        </div>

        <div class="mt-4 flex flex-col gap-2 sm:flex-row sm:items-center sm:justify-between">
            <div class="text-xs text-slate-500">
                Conseil : filtre par mois (Du/Au) باش تشوف الإحصائيات بوضوح.
            </div>

            <div class="flex gap-2">
                <button class="rounded-2xl bg-black px-6 py-2.5 text-sm font-semibold text-white hover:bg-slate-900">
                    Filtrer
                </button>
                <a href="<?php echo e(url()->current()); ?>" class="rounded-2xl border border-black/10 bg-white px-6 py-2.5 text-sm font-semibold hover:bg-slate-50">
                    Réinitialiser
                </a>
            </div>
        </div>
    </form>

    
    <div class="mt-6 overflow-hidden rounded-[28px] border border-black/10 bg-white/80 shadow-sm">
        <div class="flex items-center justify-between border-b border-black/10 bg-white/60 px-5 py-4">
            <div class="text-sm font-semibold text-slate-900">Synthèse (moyennes)</div>
            <div class="text-xs text-slate-500">
                Lignes : <span class="font-semibold text-slate-900"><?php echo e(count($rows ?? [])); ?></span>
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="min-w-full text-sm">
                <thead class="bg-slate-50/80">
                    <tr class="text-left border-b border-black/5">
                        <th class="p-4 text-xs font-semibold text-slate-500">Classe</th>
                        <th class="p-4 text-xs font-semibold text-slate-500">Matière</th>
                        <th class="p-4 text-xs font-semibold text-slate-500">Enseignant</th>
                        <th class="p-4 text-xs font-semibold text-slate-500">Moyenne</th>
                        <th class="p-4 text-xs font-semibold text-slate-500">Min</th>
                        <th class="p-4 text-xs font-semibold text-slate-500">Max</th>
                        <th class="p-4 text-xs font-semibold text-slate-500">Notes</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-black/5">
                    <?php $__empty_1 = true; $__currentLoopData = ($rows ?? []); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $r): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <tr class="hover:bg-slate-50/70 transition">
                            <td class="p-4 font-semibold text-slate-900"><?php echo e($r['classroom'] ?? '—'); ?></td>
                            <td class="p-4 text-slate-700"><?php echo e($r['subject'] ?? '—'); ?></td>
                            <td class="p-4 text-slate-700"><?php echo e($r['teacher'] ?? '—'); ?></td>
                            <td class="p-4">
                                <span class="inline-flex items-center rounded-full bg-slate-100 px-3 py-1 text-xs font-semibold text-slate-700">
                                    <?php echo e($r['avg'] ?? '—'); ?> /20
                                </span>
                            </td>
                            <td class="p-4 text-slate-700"><?php echo e($r['min'] ?? '—'); ?></td>
                            <td class="p-4 text-slate-700"><?php echo e($r['max'] ?? '—'); ?></td>
                            <td class="p-4 text-slate-700"><?php echo e($r['count'] ?? '—'); ?></td>
                        </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <tr>
                            <td colspan="7" class="p-10 text-center text-slate-500">
                                Aucune donnée pour les filtres choisis.
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

    
    <div class="mt-6 overflow-hidden rounded-[28px] border border-black/10 bg-white/80 shadow-sm">
        <div class="flex items-center justify-between border-b border-black/10 bg-white/60 px-5 py-4">
            <div class="text-sm font-semibold text-slate-900">Dernières notes</div>
            <div class="text-xs text-slate-500">
                Total : <span class="font-semibold text-slate-900"><?php echo e($grades?->total() ?? 0); ?></span>
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="min-w-full text-sm">
                <thead class="bg-slate-50/80">
                    <tr class="text-left border-b border-black/5">
                        <th class="p-4 text-xs font-semibold text-slate-500">Élève</th>
                        <th class="p-4 text-xs font-semibold text-slate-500">Classe</th>
                        <th class="p-4 text-xs font-semibold text-slate-500">Matière</th>
                        <th class="p-4 text-xs font-semibold text-slate-500">Enseignant</th>
                        <th class="p-4 text-xs font-semibold text-slate-500">Note</th>
                        <th class="p-4 text-xs font-semibold text-slate-500">Évaluation</th>
                        <th class="p-4 text-xs font-semibold text-slate-500">Date</th>
                        <th class="p-4 text-xs font-semibold text-slate-500"></th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-black/5">
                    <?php $__empty_1 = true; $__currentLoopData = ($grades ?? []); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $g): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <?php
                            $score = $g->score !== null ? (float)$g->score : null;
                            $max   = $g->max_score ?? 20;
                            $isLow = $score !== null && $score < ($difficultyThreshold ?? 10);
                        ?>

                        <tr class="hover:bg-slate-50/70 transition">
                            <td class="p-4 font-semibold text-slate-900">
                                <?php echo e($g->student?->full_name ?? ('Élève #' . $g->student_id)); ?>

                            </td>
                            <td class="p-4 text-slate-700"><?php echo e($g->classroom?->name ?? ('Classe #' . $g->classroom_id)); ?></td>
                            <td class="p-4 text-slate-700"><?php echo e($g->subject?->name ?? ('Matière #' . $g->subject_id)); ?></td>
                            <td class="p-4 text-slate-700"><?php echo e($g->teacher?->name ?? ('Prof #' . $g->teacher_id)); ?></td>

                            <td class="p-4">
                                <?php if($score !== null): ?>
                                    <span class="inline-flex items-center rounded-full px-3 py-1 text-xs font-semibold
                                        <?php echo e($isLow ? 'bg-rose-100 text-rose-700' : 'bg-emerald-100 text-emerald-700'); ?>">
                                        <?php echo e(number_format($score, 2)); ?> / <?php echo e((int)$max); ?>

                                    </span>
                                <?php else: ?>
                                    —
                                <?php endif; ?>
                            </td>

                            <td class="p-4 text-slate-700">
                                <?php echo e($g->assessment?->title ?? ('Éval #' . ($g->assessment_id ?? '—'))); ?>

                            </td>

                            <td class="p-4 text-slate-500">
                                <?php echo e(optional($g->created_at)->format('Y-m-d')); ?>

                            </td>

                            <td class="p-4 text-right">
                                <?php if(\Illuminate\Support\Facades\Route::has('director.students.fiche')): ?>
                                    <a href="<?php echo e(route('director.students.fiche', $g->student_id)); ?>"
                                       class="inline-flex items-center rounded-2xl border border-black/10 bg-white px-4 py-2 text-xs font-semibold hover:bg-slate-50">
                                        Voir fiche →
                                    </a>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <tr>
                            <td colspan="8" class="p-10 text-center text-slate-500">
                                Aucune note enregistrée pour le moment.
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

        <?php if($grades && $grades->hasPages()): ?>
            <div class="border-t border-black/10 bg-white/60 px-5 py-4">
                <?php echo e($grades->links()); ?>

            </div>
        <?php endif; ?>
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
<?php endif; ?><?php /**PATH C:\xampp\htdocs\schoolapp\resources\views\director\results\index.blade.php ENDPATH**/ ?>