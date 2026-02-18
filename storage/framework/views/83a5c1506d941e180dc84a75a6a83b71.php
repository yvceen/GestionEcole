<?php if (isset($component)) { $__componentOriginal8223be57448bff561e5e3ef4cfcc63fb = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal8223be57448bff561e5e3ef4cfcc63fb = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.teacher-layout','data' => ['title' => 'Saisie des notes']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('teacher-layout'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => 'Saisie des notes']); ?>
    <div class="rounded-[28px] border border-black/5 bg-white/70 backdrop-blur-2xl p-6 shadow-[0_22px_60px_-40px_rgba(0,0,0,.50)]">
        <div class="mb-6">
            <h1 class="text-2xl font-bold text-slate-900">Saisie des notes</h1>
            <p class="text-sm text-slate-600 mt-1">Choisissez une évaluation, puis saisissez les notes des élèves.</p>
        </div>

        
        <form method="GET" class="grid grid-cols-1 md:grid-cols-4 gap-4 items-end">
            <div>
                <label class="text-xs font-semibold text-slate-600">Classe</label>
                <select name="classroom_id" class="mt-1 w-full rounded-2xl border border-black/10 bg-white px-3 py-2 text-sm">
                    <option value="">Toutes les classes</option>
                    <?php $__currentLoopData = $classrooms; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $c): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option value="<?php echo e($c->id); ?>" <?php if((string)$classroomId === (string)$c->id): echo 'selected'; endif; ?>><?php echo e($c->name); ?></option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </select>
            </div>

            <div>
                <label class="text-xs font-semibold text-slate-600">Matière</label>
                <select name="subject_id" class="mt-1 w-full rounded-2xl border border-black/10 bg-white px-3 py-2 text-sm">
                    <option value="">Toutes les matières</option>
                    <?php $__currentLoopData = $subjects; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $s): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option value="<?php echo e($s->id); ?>" <?php if((string)$subjectId === (string)$s->id): echo 'selected'; endif; ?>><?php echo e($s->name); ?></option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </select>
            </div>

            <div>
                <label class="text-xs font-semibold text-slate-600">Évaluation</label>
                <select name="assessment_id" class="mt-1 w-full rounded-2xl border border-black/10 bg-white px-3 py-2 text-sm">
                    <option value="">Choisir...</option>
                    <?php $__currentLoopData = $assessments; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $a): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option value="<?php echo e($a->id); ?>" <?php if((string)$assessmentId === (string)$a->id): echo 'selected'; endif; ?>>
                            <?php echo e($a->title ?? ('Évaluation #'.$a->id)); ?> — <?php echo e(optional($a->date)->format('d/m/Y') ?? ''); ?>

                        </option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </select>
            </div>

            <div class="flex gap-2">
                <button class="w-full rounded-2xl bg-slate-900 px-4 py-2 text-sm font-semibold text-white hover:bg-black">
                    Filtrer
                </button>
                <a href="<?php echo e(route('teacher.grades.index')); ?>"
                   class="rounded-2xl border border-black/10 bg-white px-4 py-2 text-sm font-semibold text-slate-900 hover:bg-white/80">
                    Reset
                </a>
            </div>
        </form>

        <div class="mt-4 text-xs text-slate-500">
            Astuce : sélectionnez une évaluation pour activer la saisie.
        </div>

        
        <div class="mt-6 rounded-3xl border border-black/5 bg-white p-5">
            <div class="flex items-center justify-between">
                <h2 class="text-sm font-bold text-slate-900">Liste des élèves</h2>

                <?php if($selectedAssessment): ?>
                    <div class="text-xs text-slate-500">
                        Évaluation: <span class="font-semibold text-slate-800"><?php echo e($selectedAssessment->title ?? ('#'.$selectedAssessment->id)); ?></span>
                        <?php if($selectedAssessment->date): ?>
                            • <span><?php echo e($selectedAssessment->date->format('d/m/Y')); ?></span>
                        <?php endif; ?>
                    </div>
                <?php endif; ?>
            </div>

            <?php if(!$selectedAssessment): ?>
                <div class="mt-4 rounded-2xl border border-amber-200 bg-amber-50 p-4 text-amber-900">
                    Veuillez choisir une <b>évaluation</b> pour saisir les notes.
                </div>
            <?php elseif($students->isEmpty()): ?>
                <div class="mt-4 rounded-2xl border border-amber-200 bg-amber-50 p-4 text-amber-900">
                    Aucun élève trouvé pour cette classe (ou classroom_id غير موجود فـ l’évaluation).
                </div>
            <?php else: ?>
                <form method="POST" action="<?php echo e(route('teacher.grades.store')); ?>" class="mt-4">
                    <?php echo csrf_field(); ?>
                    <input type="hidden" name="assessment_id" value="<?php echo e($selectedAssessment->id); ?>"/>

                    <div class="overflow-x-auto">
                        <table class="w-full text-sm">
                            <thead>
                                <tr class="text-left text-slate-600">
                                    <th class="py-2">Élève</th>
                                    <th class="py-2 w-40">Note / <?php echo e($selectedAssessment->max_score ?? 20); ?></th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-black/5">
                                <?php $__currentLoopData = $students; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $st): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <tr>
                                        <td class="py-3 font-semibold text-slate-900"><?php echo e($st->full_name); ?></td>
                                        <td class="py-3">
                                            <input
                                                type="number"
                                                step="0.25"
                                                min="0"
                                                max="<?php echo e($selectedAssessment->max_score ?? 20); ?>"
                                                name="scores[<?php echo e($st->id); ?>]"
                                                class="w-full rounded-2xl border border-black/10 bg-white px-3 py-2"
                                                placeholder="Ex: 15.5"
                                            />
                                        </td>
                                    </tr>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </tbody>
                        </table>
                    </div>

                    <div class="mt-4 flex justify-end">
                        <button class="rounded-2xl bg-emerald-600 px-5 py-2.5 text-sm font-bold text-white hover:bg-emerald-700">
                            Enregistrer les notes
                        </button>
                    </div>
                </form>
            <?php endif; ?>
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
<?php endif; ?>
<?php /**PATH C:\xampp\htdocs\schoolapp\resources\views\teacher\grades\index.blade.php ENDPATH**/ ?>