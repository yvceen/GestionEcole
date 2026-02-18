<?php if (isset($component)) { $__componentOriginale0f1cdd055772eb1d4a99981c240763e = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginale0f1cdd055772eb1d4a99981c240763e = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.admin-layout','data' => ['title' => 'Frais de l\'élève']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('admin-layout'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => 'Frais de l\'élève']); ?>
    <div class="flex items-start justify-between gap-4">
        <div>
            <h1 class="text-xl font-semibold text-slate-900">Modifier les frais</h1>
            <p class="text-sm text-slate-500 mt-1">
                <?php echo e($student->full_name); ?>

                • <?php echo e($student->classroom?->name ?? '-'); ?>

                • Parent : <?php echo e($student->parentUser?->name ?? '-'); ?>

            </p>
        </div>

        <a href="<?php echo e(route('admin.students.index')); ?>"
           class="rounded-2xl border border-slate-200 bg-white/70 px-4 py-2 text-sm font-semibold text-slate-800 hover:bg-white">
            Retour
        </a>
    </div>

    <?php if($errors->any()): ?>
        <div class="mt-6 rounded-2xl border border-red-200 bg-red-50 p-4 text-sm text-red-700">
            <ul class="list-disc ml-5">
                <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $e): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <li><?php echo e($e); ?></li>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </ul>
        </div>
    <?php endif; ?>

    <form class="mt-6 space-y-5" method="POST" action="<?php echo e(route('admin.students.fees.update', $student)); ?>">
        <?php echo csrf_field(); ?>
        <?php echo method_field('PUT'); ?>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label class="block text-sm font-semibold mb-1">Scolarité (mensuel)</label>
                <input name="tuition_monthly" type="number" step="0.01"
                       value="<?php echo e(old('tuition_monthly', $student->feePlan->tuition_monthly)); ?>"
                       class="w-full rounded-2xl border border-slate-200 bg-white/70 p-3 focus:ring-0" required>
            </div>

            <div>
                <label class="block text-sm font-semibold mb-1">Transport (mensuel)</label>
                <input name="transport_monthly" type="number" step="0.01"
                       value="<?php echo e(old('transport_monthly', $student->feePlan->transport_monthly)); ?>"
                       class="w-full rounded-2xl border border-slate-200 bg-white/70 p-3 focus:ring-0">
            </div>

            <div>
                <label class="block text-sm font-semibold mb-1">Cantine (mensuel)</label>
                <input name="canteen_monthly" type="number" step="0.01"
                       value="<?php echo e(old('canteen_monthly', $student->feePlan->canteen_monthly)); ?>"
                       class="w-full rounded-2xl border border-slate-200 bg-white/70 p-3 focus:ring-0">
            </div>

            <div>
                <label class="block text-sm font-semibold mb-1">Assurance (annuel)</label>
                <input name="insurance_yearly" type="number" step="0.01"
                       value="<?php echo e(old('insurance_yearly', $student->feePlan->insurance_yearly)); ?>"
                       class="w-full rounded-2xl border border-slate-200 bg-white/70 p-3 focus:ring-0">
            </div>

            <div class="flex items-center gap-2">
                <input type="hidden" name="insurance_paid" value="0">
                <input id="insurance_paid" name="insurance_paid" type="checkbox" value="1"
                       class="rounded border-slate-300"
                       <?php echo e(old('insurance_paid', $student->feePlan->insurance_paid ?? false) ? 'checked' : ''); ?>>
                <label for="insurance_paid" class="text-sm font-semibold">Assurance annuelle payée</label>
            </div>

            <div>
                <label class="block text-sm font-semibold mb-1">Mois de début</label>
                <input name="starts_month" type="number" min="1" max="12"
                       value="<?php echo e(old('starts_month', $student->feePlan->starts_month)); ?>"
                       class="w-full rounded-2xl border border-slate-200 bg-white/70 p-3 focus:ring-0" required>
            </div>
        </div>

        <div>
            <label class="block text-sm font-semibold mb-1">Remarques</label>
            <textarea name="notes" rows="3"
                      class="w-full rounded-2xl border border-slate-200 bg-white/70 p-3 focus:ring-0"><?php echo e(old('notes', $student->feePlan->notes)); ?></textarea>
        </div>

        <div class="rounded-2xl border border-slate-200 bg-white/70 p-4">
            <div class="flex items-center justify-between">
                <div class="text-sm font-semibold text-slate-900">Transport scolaire</div>
            </div>

            <div class="mt-3 flex items-center gap-2">
                <input type="hidden" name="transport_enabled" value="0">
                <input id="transport_enabled" name="transport_enabled" type="checkbox" value="1"
                       class="rounded border-slate-300"
                       <?php echo e(old('transport_enabled', ($transportAssignment?->is_active ?? false)) ? 'checked' : ''); ?>>
                <label for="transport_enabled" class="text-sm font-semibold">Transport ON</label>
            </div>

            <div class="mt-4 grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-semibold mb-1">Route</label>
                    <select name="transport_route_id"
                            class="w-full rounded-2xl border border-slate-200 bg-white/70 p-3 focus:ring-0">
                        <option value="">— Choisir —</option>
                        <?php $__currentLoopData = ($routes ?? collect()); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $r): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <option value="<?php echo e($r->id); ?>"
                                <?php if((string)old('transport_route_id', $transportAssignment?->route_id) === (string)$r->id): echo 'selected'; endif; ?>>
                                <?php echo e($r->route_name); ?>

                            </option>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </select>
                </div>

                <div>
                    <label class="block text-sm font-semibold mb-1">Chauffeur / Bus</label>
                    <select name="transport_vehicle_id"
                            class="w-full rounded-2xl border border-slate-200 bg-white/70 p-3 focus:ring-0">
                        <option value="">— Auto depuis route —</option>
                        <?php $__currentLoopData = ($vehicles ?? collect()); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $v): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <option value="<?php echo e($v->id); ?>"
                                <?php if((string)old('transport_vehicle_id', $transportAssignment?->vehicle_id) === (string)$v->id): echo 'selected'; endif; ?>>
                                <?php echo e($v->registration_number ?? $v->plate_number ?? ('Véhicule #'.$v->id)); ?>

                                <?php if($v->driver): ?> — <?php echo e($v->driver->name); ?> <?php endif; ?>
                            </option>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </select>
                </div>

                <div>
                    <label class="block text-sm font-semibold mb-1">Période</label>
                    <select name="transport_period"
                            class="w-full rounded-2xl border border-slate-200 bg-white/70 p-3 focus:ring-0">
                        <option value="both" <?php if(old('transport_period', $transportAssignment?->period ?? 'both') === 'both'): echo 'selected'; endif; ?>>Matin & Soir</option>
                        <option value="morning" <?php if(old('transport_period', $transportAssignment?->period) === 'morning'): echo 'selected'; endif; ?>>Matin</option>
                        <option value="evening" <?php if(old('transport_period', $transportAssignment?->period) === 'evening'): echo 'selected'; endif; ?>>Soir</option>
                    </select>
                </div>

                <div>
                    <label class="block text-sm font-semibold mb-1">Point de ramassage</label>
                    <input name="transport_pickup_point" type="text"
                           value="<?php echo e(old('transport_pickup_point', $transportAssignment?->pickup_point)); ?>"
                           class="w-full rounded-2xl border border-slate-200 bg-white/70 p-3 focus:ring-0">
                </div>
            </div>
        </div>

        <button class="rounded-2xl bg-black px-5 py-3 text-sm font-semibold text-white shadow-sm hover:bg-slate-900">
            Enregistrer les frais
        </button>
    </form>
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
<?php /**PATH C:\xampp\htdocs\schoolapp\resources\views\admin\students\fees\edit.blade.php ENDPATH**/ ?>