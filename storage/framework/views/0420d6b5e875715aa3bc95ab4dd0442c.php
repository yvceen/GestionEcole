<?php if (isset($component)) { $__componentOriginal8223be57448bff561e5e3ef4cfcc63fb = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal8223be57448bff561e5e3ef4cfcc63fb = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.teacher-layout','data' => ['title' => 'Messagerie (Enseignant)']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('teacher-layout'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => 'Messagerie (Enseignant)']); ?>
    <?php
        $mid = request('mid');
        $selected = null;
        if(isset($messages) && $mid){
            $selected = $messages->firstWhere('id', (int)$mid);
        }
    ?>

    <div class="max-w-6xl mx-auto">
        <?php if(session('success')): ?>
            <div class="mb-5 rounded-2xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-900">
                ✅ <?php echo e(session('success')); ?>

            </div>
        <?php endif; ?>

        <div class="mb-6 flex items-center justify-between">
            <div>
                <h1 class="text-2xl font-semibold text-slate-900">Messagerie</h1>
                <p class="mt-1 text-sm text-slate-600">Vos messages reçus des parents et admins.</p>
            </div>
            <a href="<?php echo e(route('teacher.messages.create')); ?>"
               class="rounded-2xl bg-slate-900 px-6 py-2.5 text-sm font-semibold text-white hover:bg-black transition shadow-sm">
                Nouveau
            </a>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-[380px_1fr] gap-6">
            <div class="rounded-2xl border border-slate-200 bg-white overflow-hidden">
                <div class="border-b border-slate-200 bg-slate-50 px-4 py-3">
                    <div class="text-sm font-semibold text-slate-900">Boîte de réception</div>
                    <div class="text-xs text-slate-500"><?php echo e(count($messages ?? [])); ?> message(s)</div>
                </div>

                <div class="max-h-[70vh] overflow-auto divide-y divide-slate-200">
                    <?php $__empty_1 = true; $__currentLoopData = ($messages ?? collect()); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $m): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <?php
                            $isActive = ((string)$m->id === (string)$mid);
                            $from = $m->sender?->name ?? '—';
                            $subject = $m->subject ?? '(Sans sujet)';
                            $snippet = \Illuminate\Support\Str::limit(strip_tags($m->body ?? ''), 60);
                            $badgeClass = match($m->status ?? 'approved') {
                                'pending' => 'bg-amber-100 text-amber-700',
                                'approved' => 'bg-emerald-100 text-emerald-700',
                                'rejected' => 'bg-rose-100 text-rose-700',
                                default => 'bg-slate-100 text-slate-700'
                            };
                        ?>

                        <a href="<?php echo e(route('teacher.messages.index', ['mid' => $m->id])); ?>"
                           class="block px-4 py-3 hover:bg-slate-50 transition <?php echo e($isActive ? 'bg-slate-100 border-l-4 border-slate-900' : 'border-l-4 border-transparent'); ?>">
                            <div class="flex items-start justify-between gap-2 mb-1">
                                <div class="font-semibold text-slate-900 truncate text-sm"><?php echo e($from); ?></div>
                                <span class="text-xs font-semibold <?php echo e($badgeClass); ?> px-2 py-0.5 rounded-full whitespace-nowrap">
                                    <?php echo e(strtoupper($m->status ?? 'approved')); ?>

                                </span>
                            </div>
                            <div class="text-xs text-slate-600 line-clamp-1"><?php echo e($subject); ?></div>
                            <div class="text-xs text-slate-500 line-clamp-1 mt-1"><?php echo e($snippet); ?></div>
                            <div class="text-xs text-slate-400 mt-2"><?php echo e($m->created_at?->format('d/m/Y H:i') ?? '—'); ?></div>
                        </a>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <div class="p-6 text-sm text-slate-600 text-center">
                            Aucun message pour le moment.
                        </div>
                    <?php endif; ?>
                </div>
            </div>

            <div class="rounded-2xl border border-slate-200 bg-white overflow-hidden flex flex-col">
                <?php if($selected): ?>
                    <?php $from = $selected->sender?->name ?? '—'; ?>
                    <div class="border-b border-slate-200 bg-slate-50 px-6 py-4">
                        <div class="min-w-0">
                            <h2 class="text-lg font-semibold text-slate-900"><?php echo e($selected->subject ?? '(Sans sujet)'); ?></h2>
                            <div class="mt-2 flex items-center gap-3">
                                <div class="text-sm text-slate-600">
                                    De: <span class="font-semibold text-slate-900"><?php echo e($from); ?></span>
                                </div>
                                <div class="text-xs text-slate-500"><?php echo e($selected->created_at?->format('d/m/Y H:i') ?? '—'); ?></div>
                            </div>
                        </div>
                    </div>

                    <div class="p-6 overflow-auto flex-1">
                        <div class="max-w-[90%] rounded-2xl bg-slate-100 text-slate-900 px-4 py-3 text-sm leading-6">
                            <?php echo nl2br(htmlspecialchars($selected->body)); ?>

                        </div>
                    </div>
                <?php else: ?>
                    <div class="flex flex-col items-center justify-center h-full min-h-[50vh] text-slate-500 p-6">
                        <div class="text-5xl mb-3">💬</div>
                        <p class="text-center">Sélectionnez un message pour le lire.</p>
                    </div>
                <?php endif; ?>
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
<?php endif; ?>
<?php /**PATH C:\xampp\htdocs\schoolapp\resources\views\teacher\messages\index.blade.php ENDPATH**/ ?>