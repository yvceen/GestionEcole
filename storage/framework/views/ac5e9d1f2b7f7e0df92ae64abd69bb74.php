<?php if (isset($component)) { $__componentOriginal92475441c40768bbc1a643da1d2da6b5 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal92475441c40768bbc1a643da1d2da6b5 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.director-layout','data' => ['title' => 'Messagerie']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('director-layout'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => 'Messagerie']); ?>
    <?php
        $isSent = (($folder ?? 'inbox') === 'sent');
    ?>

    <div class="max-w-5xl mx-auto">
        <?php if(session('success')): ?>
            <div class="mb-5 rounded-2xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-900">
                <?php echo e(session('success')); ?>

            </div>
        <?php endif; ?>

        <div class="flex flex-col md:flex-row gap-6">
            
            <aside class="md:w-64 rounded-2xl border border-slate-200 bg-white p-4 h-fit">
                <div class="space-y-2">
                    <a href="<?php echo e(route('director.messages.index')); ?>"
                       class="flex items-center justify-between rounded-xl border border-slate-200 px-4 py-3 text-sm font-semibold hover:bg-slate-50 transition <?php echo e(!$isSent ? 'bg-slate-50 border-slate-900/20' : 'bg-white'); ?>">
                        <span>Boîte de réception</span>
                        <span class="text-xs text-slate-600"><?php echo e($counts['inbox'] ?? 0); ?></span>
                    </a>

                    <a href="<?php echo e(route('director.messages.index', ['folder' => 'sent'])); ?>"
                       class="flex items-center justify-between rounded-xl border border-slate-200 px-4 py-3 text-sm font-semibold hover:bg-slate-50 transition <?php echo e($isSent ? 'bg-slate-50 border-slate-900/20' : 'bg-white'); ?>">
                        <span>Envoyés</span>
                        <span class="text-xs text-slate-600"><?php echo e($counts['sent'] ?? 0); ?></span>
                    </a>
                </div>

                <div class="mt-5 rounded-xl border border-slate-200 bg-slate-50 p-4 text-xs text-slate-600">
                    Consultez vos messages reçus des enseignants, parents et administrateurs.
                </div>
            </aside>

            
            <section class="flex-1 rounded-2xl border border-slate-200 bg-white overflow-hidden">
                <div class="p-4 border-b border-slate-200 flex items-center justify-between gap-3">
                    <div>
                        <div class="text-sm font-semibold text-slate-900">
                            <?php echo e($isSent ? 'Messages envoyés' : 'Boîte de réception'); ?>

                        </div>
                        <div class="text-xs text-slate-500"><?php echo e(count($messages ?? [])); ?> message(s)</div>
                    </div>

                    <form method="GET" class="flex items-center gap-2">
                        <?php if($isSent): ?>
                            <input type="hidden" name="folder" value="sent">
                        <?php endif; ?>
                        <input name="q" value="<?php echo e($q ?? ''); ?>"
                               class="w-40 rounded-xl border border-slate-200 bg-white px-3 py-2 text-sm outline-none focus:ring-2 focus:ring-slate-900/10"
                               placeholder="Rechercher...">
                        <button class="rounded-xl border border-slate-200 bg-white px-3 py-2 text-sm font-semibold hover:bg-slate-50 transition">
                            OK
                        </button>
                    </form>
                </div>

                <div class="max-h-[60vh] overflow-auto divide-y divide-slate-200">
                    <?php $__empty_1 = true; $__currentLoopData = ($messages ?? collect()); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $m): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <a href="<?php echo e(route('director.messages.show', $m)); ?>"
                           class="block p-4 hover:bg-slate-50 transition border-l-4 border-transparent hover:border-slate-900">
                            <div class="flex items-start justify-between gap-3">
                                <div class="min-w-0 flex-1">
                                    <div class="font-semibold text-slate-900 truncate">
                                        <?php echo e($m->subject ?: '(Sans sujet)'); ?>

                                    </div>
                                    <div class="text-sm text-slate-600 truncate">
                                        <?php echo e($m->sender?->name ?? 'Utilisateur inconnu'); ?>

                                    </div>
                                    <div class="mt-1 text-xs text-slate-500 line-clamp-2">
                                        <?php echo e(strip_tags($m->body)); ?>

                                    </div>
                                </div>
                                <div class="text-xs text-slate-500 whitespace-nowrap">
                                    <?php echo e($m->created_at?->format('d/m/Y H:i') ?? '—'); ?>

                                </div>
                            </div>
                        </a>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <div class="p-8 text-center text-slate-500">
                            Aucun message pour le moment.
                        </div>
                    <?php endif; ?>
                </div>

                <?php if($messages?->hasPages()): ?>
                    <div class="p-4 border-t border-slate-200">
                        <?php echo e($messages->links()); ?>

                    </div>
                <?php endif; ?>
            </section>
        </div>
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
<?php endif; ?>
<?php /**PATH C:\xampp\htdocs\schoolapp\resources\views\director\messages\index.blade.php ENDPATH**/ ?>