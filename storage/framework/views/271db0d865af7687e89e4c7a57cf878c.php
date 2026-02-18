<?php if (isset($component)) { $__componentOriginale0f1cdd055772eb1d4a99981c240763e = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginale0f1cdd055772eb1d4a99981c240763e = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.admin-layout','data' => ['title' => 'Détails Affectation']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('admin-layout'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => 'Détails Affectation']); ?>
    <div class="max-w-4xl mx-auto">
        <div class="flex items-center justify-between mb-6">
            <div>
                <h1 class="text-3xl font-semibold text-slate-900"><?php echo e($transportAssignment->student?->full_name); ?></h1>
                <p class="mt-1 text-sm text-slate-600">Route: <?php echo e($transportAssignment->route?->route_name); ?></p>
            </div>
            <div class="flex items-center gap-2">
                <a href="<?php echo e(route('admin.transport.assignments.edit', $transportAssignment)); ?>"
                   class="rounded-lg border border-slate-200 bg-white px-4 py-2 text-sm font-semibold text-slate-700 hover:bg-slate-50">
                    ✏️ Éditer
                </a>
                <a href="<?php echo e(route('admin.transport.assignments.index')); ?>"
                   class="rounded-lg border border-slate-200 bg-white px-4 py-2 text-sm font-semibold text-slate-700 hover:bg-slate-50">
                    ← Retour
                </a>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <div class="lg:col-span-2 space-y-6">
                <div class="rounded-2xl border border-slate-200 bg-white p-6">
                    <h2 class="text-lg font-semibold text-slate-900 mb-4">Informations de l'Étudiant</h2>
                    <?php if($transportAssignment->student): ?>
                        <div class="space-y-3">
                            <div class="flex justify-between items-start">
                                <span class="text-slate-600">Nom:</span>
                                <span class="font-semibold text-slate-900"><?php echo e($transportAssignment->student->full_name); ?></span>
                            </div>
                            <div class="flex justify-between items-start">
                                <span class="text-slate-600">Classe:</span>
                                <span class="text-slate-900"><?php echo e($transportAssignment->student->classroom?->name ?? '—'); ?></span>
                            </div>
                            <div class="flex justify-between items-start">
                                <span class="text-slate-600">Parent:</span>
                                <span class="text-slate-900"><?php echo e($transportAssignment->student->parentUser?->name ?? '—'); ?></span>
                            </div>
                            <div class="flex justify-between items-start">
                                <span class="text-slate-600">Téléphone:</span>
                                <span class="text-slate-900"><?php echo e($transportAssignment->student->parentUser?->phone ?? '—'); ?></span>
                            </div>
                        </div>
                    <?php else: ?>
                        <p class="text-slate-600">Informations non disponibles</p>
                    <?php endif; ?>
                </div>

                <div class="rounded-2xl border border-slate-200 bg-white p-6">
                    <h2 class="text-lg font-semibold text-slate-900 mb-4">Détails du Transport</h2>
                    <div class="space-y-3">
                        <div class="flex justify-between items-start">
                            <span class="text-slate-600">Route:</span>
                            <span class="text-slate-900">
                                <?php if($transportAssignment->route): ?>
                                    <a href="<?php echo e(route('admin.transport.routes.show', $transportAssignment->route)); ?>" class="font-semibold text-slate-900 hover:text-black">
                                        <?php echo e($transportAssignment->route->route_name); ?>

                                    </a>
                                <?php else: ?>
                                    —
                                <?php endif; ?>
                            </span>
                        </div>
                        <div class="flex justify-between items-start">
                            <span class="text-slate-600">Point de Ramassage:</span>
                            <span class="font-semibold text-slate-900"><?php echo e($transportAssignment->pickup_point ?? '—'); ?></span>
                        </div>
                        <div class="flex justify-between items-start">
                            <span class="text-slate-600">Tarif Mensuel:</span>
                            <span class="font-bold text-lg text-slate-900"><?php echo e(number_format($transportAssignment->route?->monthly_fee ?? 0, 2, ',', ' ')); ?> DH</span>
                        </div>
                    </div>
                </div>

                <div class="rounded-2xl border border-slate-200 bg-white p-6">
                    <h2 class="text-lg font-semibold text-slate-900 mb-4">Dates d'Affectation</h2>
                    <div class="space-y-3">
                        <div class="flex justify-between items-start">
                            <span class="text-slate-600">Date de Début:</span>
                            <span class="font-semibold text-slate-900"><?php echo e(optional($transportAssignment->assigned_date)->format('d/m/Y')); ?></span>
                        </div>
                        <div class="flex justify-between items-start">
                            <span class="text-slate-600">Date de Fin:</span>
                            <?php if($transportAssignment->ended_date): ?>
                                <span class="font-semibold text-slate-900"><?php echo e($transportAssignment->ended_date->format('d/m/Y')); ?></span>
                            <?php else: ?>
                                <span class="text-slate-600">En cours</span>
                            <?php endif; ?>
                        </div>
                        <div class="flex justify-between items-start border-t border-slate-200 pt-3 mt-3">
                            <span class="text-slate-600">Durée:</span>
                            <?php
                                $startDate = $transportAssignment->assigned_date;
                                $endDate = $transportAssignment->ended_date ?? now();
                                $days = $endDate->diffInDays($startDate);
                                $months = $endDate->diffInMonths($startDate);
                            ?>
                            <span class="font-semibold text-slate-900"><?php echo e($months > 0 ? "$months mois" : "$days jours"); ?></span>
                        </div>
                    </div>
                </div>
            </div>

            <div class="space-y-6">
                <div class="rounded-2xl border border-slate-200 bg-white p-6">
                    <h2 class="text-lg font-semibold text-slate-900 mb-4">Statut</h2>
                    <?php if($transportAssignment->is_active && !$transportAssignment->ended_date): ?>
                        <div class="inline-flex items-center gap-2 px-3 py-1.5 rounded-full text-sm font-semibold bg-emerald-100 text-emerald-700">
                            <span class="w-2 h-2 bg-emerald-600 rounded-full"></span>
                            Actif
                        </div>
                    <?php else: ?>
                        <div class="inline-flex items-center gap-2 px-3 py-1.5 rounded-full text-sm font-semibold bg-slate-100 text-slate-700">
                            <span class="w-2 h-2 bg-slate-400 rounded-full"></span>
                            Terminé
                        </div>
                    <?php endif; ?>
                </div>

                <div class="rounded-2xl border border-slate-200 bg-white p-6">
                    <h2 class="text-lg font-semibold text-slate-900 mb-4">Véhicule</h2>
                    <?php if($transportAssignment->route?->vehicle): ?>
                        <div class="flex items-center justify-between">
                            <div>
                                <div class="font-semibold text-slate-900"><?php echo e($transportAssignment->route->vehicle->registration_number); ?></div>
                                <div class="text-sm text-slate-600"><?php echo e($transportAssignment->route->vehicle->vehicle_type); ?></div>
                            </div>
                            <a href="<?php echo e(route('admin.transport.vehicles.show', $transportAssignment->route->vehicle)); ?>"
                               class="rounded-lg border border-slate-200 bg-white px-3 py-2 text-xs font-semibold text-slate-700 hover:bg-slate-50">
                                Voir
                            </a>
                        </div>
                    <?php else: ?>
                        <p class="text-slate-600">Véhicule non disponible</p>
                    <?php endif; ?>
                </div>

                <div class="rounded-2xl border border-slate-200 bg-white p-6">
                    <h2 class="text-lg font-semibold text-slate-900 mb-4">Dates</h2>
                    <div class="space-y-3 text-sm">
                        <div>
                            <span class="text-slate-600">Créé:</span>
                            <div class="text-slate-900"><?php echo e(optional($transportAssignment->created_at)->format('d/m/Y H:i')); ?></div>
                        </div>
                        <div>
                            <span class="text-slate-600">Modifié:</span>
                            <div class="text-slate-900"><?php echo e(optional($transportAssignment->updated_at)->format('d/m/Y H:i')); ?></div>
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
<?php /**PATH C:\xampp\htdocs\schoolapp\resources\views\admin\transport\assignments\show.blade.php ENDPATH**/ ?>