<?php if (isset($component)) { $__componentOriginal8223be57448bff561e5e3ef4cfcc63fb = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal8223be57448bff561e5e3ef4cfcc63fb = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.teacher-layout','data' => ['title' => 'Registre d’appel']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('teacher-layout'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => 'Registre d’appel']); ?>
    <div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
        <div>
            <h1 class="text-2xl font-semibold tracking-tight text-slate-900">Registre d’appel</h1>
            <p class="mt-1 text-sm text-slate-500">Marquez les présences/absences par classe et par date.</p>
        </div>
    </div>

    <form method="GET" class="mt-6 rounded-[28px] border border-black/10 bg-white/80 p-5 shadow-sm">
        <div class="grid grid-cols-1 gap-3 md:grid-cols-4">
            <div>
                <label class="block text-xs font-semibold text-slate-600 mb-1">Date</label>
                <input type="date" name="date" value="<?php echo e(request('date', now()->toDateString())); ?>"
                       class="w-full rounded-2xl border border-black/10 bg-white px-4 py-2.5 text-sm" />
            </div>

            <div>
                <label class="block text-xs font-semibold text-slate-600 mb-1">Classe</label>
                <select name="classroom_id" class="w-full rounded-2xl border border-black/10 bg-white px-4 py-2.5 text-sm">
                    <option value="">Choisir…</option>
                    <?php $__currentLoopData = ($classrooms ?? []); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $c): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option value="<?php echo e($c->id); ?>" <?php if((string)request('classroom_id') === (string)$c->id): echo 'selected'; endif; ?>>
                            <?php echo e($c->name ?? ('Classe #' . $c->id)); ?>

                        </option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </select>
            </div>

            <div class="md:col-span-2 flex items-end gap-2">
                <button class="w-full rounded-2xl bg-black px-5 py-2.5 text-sm font-semibold text-white hover:bg-slate-900">
                    Afficher
                </button>
                <a href="<?php echo e(url()->current()); ?>" class="rounded-2xl border border-black/10 bg-white px-5 py-2.5 text-sm font-semibold hover:bg-slate-50">
                    Réinitialiser
                </a>
            </div>
        </div>

        <div class="mt-4 text-xs text-slate-500">
            Astuce : après affichage, vous pouvez enregistrer en une seule fois.
        </div>
    </form>

    <div class="mt-6 overflow-hidden rounded-[28px] border border-black/10 bg-white/80 shadow-sm">
        <div class="flex items-center justify-between border-b border-black/10 bg-white/60 px-5 py-4">
            <div class="text-sm font-semibold text-slate-900">Élèves</div>
            <div class="text-xs text-slate-500">
                Total : <span class="font-semibold text-slate-900"><?php echo e(count($students ?? [])); ?></span>
            </div>
        </div>

        <?php if(empty(request('classroom_id'))): ?>
            <div class="p-6">
                <div class="rounded-3xl border border-amber-200 bg-amber-50 p-4 text-amber-900">
                    Veuillez choisir une <strong>classe</strong> pour gérer le registre d’appel.
                </div>
            </div>
        <?php else: ?>
            <form method="POST" action="<?php echo e(route('teacher.attendance.store')); ?>">
                <?php echo csrf_field(); ?>
                <input type="hidden" name="date" value="<?php echo e(request('date', now()->toDateString())); ?>">
                <input type="hidden" name="classroom_id" value="<?php echo e(request('classroom_id')); ?>">

                <div class="overflow-x-auto">
                    <table class="min-w-full text-sm">
                        <thead class="bg-slate-50/80">
                            <tr class="text-left border-b border-black/5">
                                <th class="p-4 text-xs font-semibold text-slate-500">Élève</th>
                                <th class="p-4 text-xs font-semibold text-slate-500">Statut</th>
                                <th class="p-4 text-xs font-semibold text-slate-500">Justification</th>
                            </tr>
                        </thead>

                        <tbody class="divide-y divide-black/5">
                            <?php $__empty_1 = true; $__currentLoopData = ($students ?? []); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $st): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                                <?php
                                    $row = $attendanceByStudentId[$st->id] ?? null;
                                    $status = old("attendance.$st->id.status", $row->status ?? 'present');
                                    $note = old("attendance.$st->id.note", $row->note ?? '');
                                ?>
                                <tr class="hover:bg-slate-50/70 transition">
                                    <td class="p-4">
                                        <div class="font-semibold text-slate-900"><?php echo e($st->full_name ?? ('Élève #' . $st->id)); ?></div>
                                        <div class="text-xs text-slate-500">ID: <?php echo e($st->id); ?></div>
                                    </td>

                                    <td class="p-4">
                                        <select name="attendance[<?php echo e($st->id); ?>][status]"
                                                class="rounded-2xl border border-black/10 bg-white px-4 py-2 text-sm">
                                            <option value="present" <?php if($status==='present'): echo 'selected'; endif; ?>>Présent</option>
                                            <option value="absent" <?php if($status==='absent'): echo 'selected'; endif; ?>>Absent</option>
                                            <option value="late" <?php if($status==='late'): echo 'selected'; endif; ?>>En retard</option>
                                        </select>
                                    </td>

                                    <td class="p-4">
                                        <input name="attendance[<?php echo e($st->id); ?>][note]"
                                               value="<?php echo e($note); ?>"
                                               class="w-full rounded-2xl border border-black/10 bg-white px-3 py-2 text-sm"
                                               placeholder="Ex: Certificat médical, transport, …" />
                                    </td>
                                </tr>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                                <tr><td colspan="3" class="p-10 text-center text-slate-500">Aucun élève.</td></tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>

                <div class="flex items-center justify-end gap-3 p-5 border-t border-black/10">
                    <button class="rounded-2xl bg-black px-6 py-2.5 text-sm font-semibold text-white hover:bg-slate-900">
                        Enregistrer le registre
                    </button>
                </div>
            </form>
        <?php endif; ?>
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
<?php /**PATH C:\xampp\htdocs\schoolapp\resources\views\teacher\attendance\index.blade.php ENDPATH**/ ?>