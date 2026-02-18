<?php if (isset($component)) { $__componentOriginal7801cb3edc18a8c0615a581fd0d7adad = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal7801cb3edc18a8c0615a581fd0d7adad = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.parent-layout','data' => ['title' => 'Messagerie (Parents)']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('parent-layout'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => 'Messagerie (Parents)']); ?>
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

        <div class="mb-6">
            <h1 class="text-2xl font-semibold text-slate-900">Messagerie</h1>
            <p class="mt-1 text-sm text-slate-600">Messages reçus des enseignants et de l'établissement.</p>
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
                        ?>

                        <a href="<?php echo e(route('parent.messages.index', ['mid' => $m->id])); ?>"
                           class="block px-4 py-3 hover:bg-slate-50 transition <?php echo e($isActive ? 'bg-slate-100 border-l-4 border-emerald-600' : 'border-l-4 border-transparent'); ?>">
                            <div class="flex items-start justify-between gap-2 mb-1">
                                <div class="font-semibold text-slate-900 truncate text-sm"><?php echo e($from); ?></div>
                                <span class="text-xs font-semibold bg-emerald-100 text-emerald-700 px-2 py-0.5 rounded-full whitespace-nowrap">
                                    ✓ Approuvé
                                </span>
                            </div>
                            <div class="text-xs text-slate-600 line-clamp-1"><?php echo e($subject); ?></div>
                            <div class="text-xs text-slate-500 line-clamp-1 mt-1"><?php echo e($snippet); ?></div>
                            <div class="text-xs text-slate-400 mt-2"><?php echo e($m->created_at?->format('d/m/Y H:i') ?? '—'); ?></div>
                        </a>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <div class="p-6 text-sm text-slate-600 text-center">
                            📭 Aucun message pour le moment.
                        </div>
                    <?php endif; ?>
                </div>
            </div>

            
            <div class="rounded-2xl border border-slate-200 bg-white overflow-hidden flex flex-col">
                <?php if($selected): ?>
                    <?php $from = $selected->sender?->name ?? '—'; ?>
                    <div class="border-b border-slate-200 bg-slate-50 px-6 py-4">
                        <div class="flex items-start justify-between gap-4">
                            <div class="min-w-0 flex-1">
                                <h2 class="text-lg font-semibold text-slate-900"><?php echo e($selected->subject ?? '(Sans sujet)'); ?></h2>
                                <div class="mt-2 flex items-center gap-3">
                                    <div class="text-sm text-slate-600">
                                        De: <span class="font-semibold text-slate-900"><?php echo e($from); ?></span>
                                    </div>
                                    <span class="inline-block text-xs font-semibold bg-emerald-100 text-emerald-700 px-2 py-0.5 rounded-full">
                                        ✓ Approuvé
                                    </span>
                                    <div class="text-xs text-slate-500"><?php echo e($selected->created_at?->format('d/m/Y H:i') ?? '—'); ?></div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="p-6 overflow-auto flex-1">
                        <div class="max-w-[90%] rounded-2xl bg-slate-100 text-slate-900 px-4 py-3 text-sm leading-6">
                            <?php echo nl2br(htmlspecialchars($selected->body)); ?>

                        </div>
                    </div>

                    <div class="border-t border-slate-200 bg-slate-50 px-6 py-3 flex gap-2">
                        <a href="<?php echo e(route('parent.messages.index')); ?>"
                           class="rounded-xl border border-slate-200 bg-white px-4 py-2 text-sm font-semibold text-slate-700 hover:bg-slate-50 transition">
                            ← Retour
                        </a>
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
<?php if (isset($__attributesOriginal7801cb3edc18a8c0615a581fd0d7adad)): ?>
<?php $attributes = $__attributesOriginal7801cb3edc18a8c0615a581fd0d7adad; ?>
<?php unset($__attributesOriginal7801cb3edc18a8c0615a581fd0d7adad); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal7801cb3edc18a8c0615a581fd0d7adad)): ?>
<?php $component = $__componentOriginal7801cb3edc18a8c0615a581fd0d7adad; ?>
<?php unset($__componentOriginal7801cb3edc18a8c0615a581fd0d7adad); ?>
<?php endif; ?>
<?php /**PATH C:\xampp\htdocs\schoolapp\resources\views\parent\messages\index.blade.php ENDPATH**/ ?>