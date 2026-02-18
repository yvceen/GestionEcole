<?php if (isset($component)) { $__componentOriginale0f1cdd055772eb1d4a99981c240763e = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginale0f1cdd055772eb1d4a99981c240763e = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.admin-layout','data' => ['title' => 'Détails du Véhicule']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('admin-layout'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => 'Détails du Véhicule']); ?>
    <div class="max-w-4xl mx-auto">
        <div class="flex items-center justify-between mb-6">
            <div>
                <h1 class="text-3xl font-semibold text-slate-900"><?php echo e($vehicle->vehicle_type); ?></h1>
                <p class="mt-1 text-sm text-slate-600"><?php echo e($vehicle->registration_number); ?></p>
            </div>
            <div class="flex items-center gap-2">
                <a href="<?php echo e(route('admin.transport.vehicles.edit', $vehicle)); ?>"
                   class="rounded-lg border border-slate-200 bg-white px-4 py-2 text-sm font-semibold text-slate-700 hover:bg-slate-50">
                    ✏️ Éditer
                </a>
                <a href="<?php echo e(route('admin.transport.vehicles.index')); ?>"
                   class="rounded-lg border border-slate-200 bg-white px-4 py-2 text-sm font-semibold text-slate-700 hover:bg-slate-50">
                    ← Retour
                </a>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <div class="lg:col-span-2 space-y-6">
                <div class="rounded-2xl border border-slate-200 bg-white p-6">
                    <h2 class="text-lg font-semibold text-slate-900 mb-4">Informations Générales</h2>
                    <div class="space-y-3">
                        <div class="flex justify-between items-start">
                            <span class="text-slate-600">Type:</span>
                            <span class="font-semibold text-slate-900"><?php echo e(ucfirst($vehicle->vehicle_type)); ?></span>
                        </div>
                        <div class="flex justify-between items-start">
                            <span class="text-slate-600">Immatriculation:</span>
                            <span class="font-mono font-semibold text-slate-900"><?php echo e($vehicle->registration_number); ?></span>
                        </div>
                        <div class="flex justify-between items-start">
                            <span class="text-slate-600">Plaque minéralogique:</span>
                            <span class="font-mono text-slate-900"><?php echo e($vehicle->plate_number ?? '—'); ?></span>
                        </div>
                        <div class="flex justify-between items-start">
                            <span class="text-slate-600">Capacité:</span>
                            <span class="font-semibold text-slate-900"><?php echo e($vehicle->capacity); ?> places</span>
                        </div>
                        <div class="flex justify-between items-start">
                            <span class="text-slate-600">Couleur:</span>
                            <span class="text-slate-900"><?php echo e($vehicle->color ?? '—'); ?></span>
                        </div>
                        <div class="flex justify-between items-start">
                            <span class="text-slate-600">Année:</span>
                            <span class="text-slate-900"><?php echo e($vehicle->model_year ?? '—'); ?></span>
                        </div>
                    </div>
                </div>

                <div class="rounded-2xl border border-slate-200 bg-white p-6">
                    <h2 class="text-lg font-semibold text-slate-900 mb-4">Conducteur</h2>
                    <?php if($vehicle->driver): ?>
                        <div class="flex items-center justify-between">
                            <div>
                                <div class="font-semibold text-slate-900"><?php echo e($vehicle->driver->name); ?></div>
                                <div class="text-sm text-slate-600"><?php echo e($vehicle->driver->email); ?></div>
                            </div>
                            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold bg-emerald-100 text-emerald-700">
                                ✓ Assigné
                            </span>
                        </div>
                    <?php else: ?>
                        <div class="text-slate-600">Aucun conducteur assigné</div>
                    <?php endif; ?>
                </div>

                <?php if($vehicle->notes): ?>
                    <div class="rounded-2xl border border-slate-200 bg-white p-6">
                        <h2 class="text-lg font-semibold text-slate-900 mb-4">Notes</h2>
                        <p class="text-slate-700 whitespace-pre-wrap"><?php echo e($vehicle->notes); ?></p>
                    </div>
                <?php endif; ?>
            </div>

            <div class="space-y-6">
                <div class="rounded-2xl border border-slate-200 bg-white p-6">
                    <h2 class="text-lg font-semibold text-slate-900 mb-4">Statut</h2>
                    <?php if($vehicle->is_active): ?>
                        <div class="inline-flex items-center gap-2 px-3 py-1.5 rounded-full text-sm font-semibold bg-emerald-100 text-emerald-700">
                            <span class="w-2 h-2 bg-emerald-600 rounded-full"></span>
                            Actif
                        </div>
                    <?php else: ?>
                        <div class="inline-flex items-center gap-2 px-3 py-1.5 rounded-full text-sm font-semibold bg-slate-100 text-slate-700">
                            <span class="w-2 h-2 bg-slate-400 rounded-full"></span>
                            Inactif
                        </div>
                    <?php endif; ?>
                </div>

                <div class="rounded-2xl border border-slate-200 bg-white p-6">
                    <h2 class="text-lg font-semibold text-slate-900 mb-4">Routes Assignées</h2>
                    <?php if($vehicle->routes->count() > 0): ?>
                        <div class="space-y-2">
                            <?php $__currentLoopData = $vehicle->routes; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $route): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <a href="<?php echo e(route('admin.transport.routes.show', $route)); ?>"
                                   class="block p-3 rounded-lg border border-slate-200 hover:bg-slate-50 transition">
                                    <div class="font-semibold text-slate-900"><?php echo e($route->route_name); ?></div>
                                    <div class="text-xs text-slate-500">
                                        <?php echo e($route->start_point); ?> → <?php echo e($route->end_point); ?>

                                    </div>
                                </a>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </div>
                    <?php else: ?>
                        <p class="text-slate-600">Aucune route assignée</p>
                    <?php endif; ?>
                </div>

                <div class="rounded-2xl border border-slate-200 bg-white p-6">
                    <h2 class="text-lg font-semibold text-slate-900 mb-4">Dates</h2>
                    <div class="space-y-3 text-sm">
                        <div>
                            <span class="text-slate-600">Créé:</span>
                            <div class="text-slate-900"><?php echo e(optional($vehicle->created_at)->format('d/m/Y H:i')); ?></div>
                        </div>
                        <div>
                            <span class="text-slate-600">Modifié:</span>
                            <div class="text-slate-900"><?php echo e(optional($vehicle->updated_at)->format('d/m/Y H:i')); ?></div>
                        </div>
                    </div>
                </div>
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
<?php /**PATH C:\xampp\htdocs\schoolapp\resources\views\admin\transport\vehicles\show.blade.php ENDPATH**/ ?>