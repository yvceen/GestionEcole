<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag;

$__newAttributes = [];
$__propNames = \Illuminate\View\ComponentAttributeBag::extractPropNames(([
    'title' => 'Actualités',
    'lead' => null,
    'announcements' => [],
    'badge' => null,
    'accent' => 'from-indigo-500 to-purple-500',
]));

foreach ($attributes->all() as $__key => $__value) {
    if (in_array($__key, $__propNames)) {
        $$__key = $$__key ?? $__value;
    } else {
        $__newAttributes[$__key] = $__value;
    }
}

$attributes = new \Illuminate\View\ComponentAttributeBag($__newAttributes);

unset($__propNames);
unset($__newAttributes);

foreach (array_filter(([
    'title' => 'Actualités',
    'lead' => null,
    'announcements' => [],
    'badge' => null,
    'accent' => 'from-indigo-500 to-purple-500',
]), 'is_string', ARRAY_FILTER_USE_KEY) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
}

$__defined_vars = get_defined_vars();

foreach ($attributes->all() as $__key => $__value) {
    if (array_key_exists($__key, $__defined_vars)) unset($$__key);
}

unset($__defined_vars, $__key, $__value); ?>

<div class="rounded-[28px] border border-black/5 bg-white/90 backdrop-blur-xl p-6 shadow-lg">
    <div class="flex flex-wrap items-center justify-between gap-2">
        <div>
            <div class="text-sm font-semibold text-slate-900"><?php echo e($title); ?></div>
            <?php if($lead): ?>
                <p class="text-xs text-slate-500"><?php echo e($lead); ?></p>
            <?php endif; ?>
        </div>
        <?php if($badge): ?>
            <span class="rounded-full bg-gradient-to-r <?php echo e($accent); ?> px-3 py-1 text-xs font-semibold text-white">
                <?php echo e($badge); ?>

            </span>
        <?php endif; ?>
    </div>

    <div class="mt-5 space-y-4">
        <?php $__empty_1 = true; $__currentLoopData = $announcements; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $news): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <div class="group flex flex-col gap-2 rounded-2xl border border-white/70 bg-slate-900/5 px-4 py-3 shadow-sm transition hover:border-white/80 hover:shadow-xl">
                <div class="flex items-center justify-between gap-3">
                    <div>
                        <div class="text-sm font-semibold text-slate-900 flex items-center gap-2">
                            <?php echo e($news['title'] ?? 'Annonce'); ?>

                            <?php if(!empty($news['notify'])): ?>
                                <span class="h-2 w-2 rounded-full bg-emerald-500 animate-pulse"></span>
                            <?php endif; ?>
                        </div>
                        <p class="text-xs font-semibold text-slate-500"><?php echo e($news['tag'] ?? 'Info'); ?></p>
                    </div>
                    <span class="text-[11px] text-slate-500"><?php echo e($news['timestamp'] ?? ''); ?></span>
                </div>
                <p class="text-sm text-slate-700 leading-relaxed"><?php echo e($news['text'] ?? 'Aucune description.'); ?></p>
                <?php if(!empty($news['recipients'])): ?>
                    <div class="flex flex-wrap gap-2 text-[11px] font-semibold text-slate-500">
                        <?php $__currentLoopData = $news['recipients']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $recipient): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <span class="rounded-full border border-white/50 bg-white/80 px-3 py-0.5"><?php echo e($recipient); ?></span>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </div>
                <?php endif; ?>
            </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <div class="rounded-2xl border border-dashed border-slate-200 bg-white px-4 py-3 text-sm text-slate-500">
                Aucune actualité disponible pour le moment.
            </div>
        <?php endif; ?>
    </div>
</div>
<?php /**PATH C:\xampp\htdocs\schoolapp\resources\views\components\announcements-panel.blade.php ENDPATH**/ ?>