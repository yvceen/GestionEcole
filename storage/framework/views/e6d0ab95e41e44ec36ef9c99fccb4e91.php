<?php if (isset($component)) { $__componentOriginale0f1cdd055772eb1d4a99981c240763e = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginale0f1cdd055772eb1d4a99981c240763e = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.admin-layout','data' => ['title' => 'Affectation pédagogique']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('admin-layout'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => 'Affectation pédagogique']); ?>
    <div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
        <div>
            <h1 class="text-2xl font-semibold tracking-tight text-slate-900">Affectation pédagogique</h1>
            <p class="mt-1 text-sm text-slate-500">Affectez des classes et des matières à chaque enseignant.</p>
        </div>
    </div>

    <?php if(session('success')): ?>
        <div class="mt-6 rounded-3xl border border-emerald-200 bg-emerald-50 p-4 text-emerald-900">
            <?php echo e(session('success')); ?>

        </div>
    <?php endif; ?>

    <div class="mt-6 grid grid-cols-1 gap-4 lg:grid-cols-2">
        
        <div class="rounded-[28px] border border-black/10 bg-white/80 shadow-sm overflow-hidden">
            <div class="border-b border-black/10 bg-white/60 px-5 py-4 flex items-center justify-between">
                <div>
                    <div class="text-sm font-semibold text-slate-900">Enseignants</div>
                    <div class="text-xs text-slate-500">Cliquez sur un enseignant pour gérer son affectation.</div>
                </div>
                <div class="text-xs text-slate-500">
                    Total : <span class="font-semibold text-slate-900"><?php echo e(count($teachers ?? [])); ?></span>
                </div>
            </div>

            <div class="p-4 space-y-2">
                <?php $__empty_1 = true; $__currentLoopData = ($teachers ?? []); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $t): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <a href="<?php echo e(route('admin.teachers.pedagogy', ['teacher_id' => $t->id])); ?>"
                       class="flex items-center justify-between rounded-2xl border border-black/10 bg-white px-4 py-3 hover:bg-slate-50 transition
                              <?php echo e((string)request('teacher_id') === (string)$t->id ? 'ring-4 ring-black/10' : ''); ?>">
                        <div>
                            <div class="text-sm font-semibold text-slate-900"><?php echo e($t->name); ?></div>
                            <div class="text-xs text-slate-500"><?php echo e($t->email ?? '—'); ?></div>
                        </div>

                        <span class="inline-flex items-center rounded-full bg-slate-100 px-3 py-1 text-xs font-semibold text-slate-700">
                            ID: <?php echo e($t->id); ?>

                        </span>
                    </a>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <div class="p-8 text-center text-slate-500">Aucun enseignant trouvé.</div>
                <?php endif; ?>
            </div>
        </div>

        
        <div class="rounded-[28px] border border-black/10 bg-white/80 shadow-sm overflow-hidden">
            <div class="border-b border-black/10 bg-white/60 px-5 py-4">
                <div class="text-sm font-semibold text-slate-900">Affectation</div>
                <div class="text-xs text-slate-500">Classes et matières enseignées.</div>
            </div>

            <div class="p-6">
                <?php if(empty($selectedTeacher)): ?>
                    <div class="rounded-3xl border border-amber-200 bg-amber-50 p-4 text-amber-900">
                        Choisissez un enseignant à gauche pour gérer son affectation.
                    </div>
                <?php else: ?>
                    <div class="mb-5 flex items-start justify-between gap-3">
                        <div>
                            <div class="text-sm font-semibold text-slate-900"><?php echo e($selectedTeacher->name); ?></div>
                            <div class="text-xs text-slate-500"><?php echo e($selectedTeacher->email ?? '—'); ?></div>
                        </div>

                        <div class="flex gap-2">
                            <span class="inline-flex items-center rounded-full bg-slate-100 px-3 py-1 text-xs font-semibold text-slate-700">
                                ID: <?php echo e($selectedTeacher->id); ?>

                            </span>
                            <span class="inline-flex items-center rounded-full bg-black/5 px-3 py-1 text-xs font-semibold text-slate-700">
                                <?php echo e(count($assignedClassroomIds ?? [])); ?> classes
                            </span>
                            <span class="inline-flex items-center rounded-full bg-black/5 px-3 py-1 text-xs font-semibold text-slate-700">
                                <?php echo e(count($assignedSubjectIds ?? [])); ?> matières
                            </span>
                        </div>
                    </div>

                    <form method="POST" action="<?php echo e(route('admin.teachers.pedagogy.update', $selectedTeacher)); ?>" class="space-y-6">
                        <?php echo csrf_field(); ?>
                        <?php echo method_field('PUT'); ?>

                        
                        <div>
                            <div class="flex items-center justify-between mb-2">
                                <label class="block text-sm font-semibold">Classes affectées</label>
                                <button type="button"
                                        onclick="document.querySelectorAll('input[name=&quot;classrooms[]&quot;]').forEach(i=>i.checked=true)"
                                        class="text-xs font-semibold text-slate-600 hover:underline">
                                    Tout cocher
                                </button>
                            </div>

                            <div class="grid grid-cols-1 gap-2 sm:grid-cols-2">
                                <?php $__empty_1 = true; $__currentLoopData = ($classrooms ?? []); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $c): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                                    <?php
                                        $label = $c->name ?? $c->label ?? ('Classe #' . $c->id);
                                    ?>
                                    <label class="flex items-center gap-2 rounded-2xl border border-black/10 bg-white px-4 py-2.5 text-sm hover:bg-slate-50">
                                        <input type="checkbox" name="classrooms[]"
                                               value="<?php echo e($c->id); ?>"
                                               <?php if(in_array($c->id, $assignedClassroomIds ?? [], true)): echo 'checked'; endif; ?>
                                               class="rounded border-black/20">
                                        <span class="font-semibold text-slate-800"><?php echo e($label); ?></span>
                                    </label>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                                    <div class="text-sm text-slate-500">Aucune classe trouvée.</div>
                                <?php endif; ?>
                            </div>
                        </div>

                        
                        <div>
                            <div class="flex items-center justify-between mb-2">
                                <label class="block text-sm font-semibold">Matières enseignées</label>
                                <button type="button"
                                        onclick="document.querySelectorAll('input[name=&quot;subjects[]&quot;]').forEach(i=>i.checked=true)"
                                        class="text-xs font-semibold text-slate-600 hover:underline">
                                    Tout cocher
                                </button>
                            </div>

                            <div class="grid grid-cols-1 gap-2 sm:grid-cols-2">
                                <?php $__empty_1 = true; $__currentLoopData = ($subjects ?? []); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $s): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                                    <?php
                                        $label = $s->name ?? $s->title ?? $s->label ?? ('Matière #' . $s->id);
                                    ?>
                                    <label class="flex items-center gap-2 rounded-2xl border border-black/10 bg-white px-4 py-2.5 text-sm hover:bg-slate-50">
                                        <input type="checkbox" name="subjects[]"
                                               value="<?php echo e($s->id); ?>"
                                               <?php if(in_array($s->id, $assignedSubjectIds ?? [], true)): echo 'checked'; endif; ?>
                                               class="rounded border-black/20">
                                        <span class="font-semibold text-slate-800"><?php echo e($label); ?></span>
                                    </label>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                                    <div class="text-sm text-slate-500">Aucune matière trouvée.</div>
                                <?php endif; ?>
                            </div>
                        </div>

                        <div class="flex items-center justify-end gap-3 pt-2">
                            <button class="rounded-2xl bg-black px-6 py-2.5 text-sm font-semibold text-white hover:bg-slate-900">
                                Enregistrer
                            </button>
                        </div>

                        <div class="text-xs text-slate-500">
                            Remarque : cette affectation servira pour limiter la saisie des notes, évaluations et l’appel (selon vos règles).
                        </div>
                    </form>
                <?php endif; ?>
            </div>
        </div>
    </div>
 <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginale0f1cdd055772eb1d4a99981c240763e)): ?>
<?php $attributes = $__attributesOriginale0f1cdd055772eb1d4a99981c240763e; ?>
<?php unset($__attributesOriginale0f1cdd055772eb1d4a99981c240763e); ?>
<?php endif; ?>
<?php if (isset($__componentOriginale0f1cdd055772eb1d4a99981c240763e)): ?>
<?php $component = $__componentOriginale0f1cdd055772eb1d4a99981c240763e; ?>
<?php unset($__componentOriginale0f1cdd055772eb1d4a99981c240763e); ?>
<?php endif; ?>
<?php /**PATH C:\xampp\htdocs\schoolapp\resources\views/admin/teachers/pedagogy.blade.php ENDPATH**/ ?>