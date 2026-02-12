<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag;

$__newAttributes = [];
$__propNames = \Illuminate\View\ComponentAttributeBag::extractPropNames((['size' => 40]));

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

foreach (array_filter((['size' => 40]), 'is_string', ARRAY_FILTER_USE_KEY) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
}

$__defined_vars = get_defined_vars();

foreach ($attributes->all() as $__key => $__value) {
    if (array_key_exists($__key, $__defined_vars)) unset($$__key);
}

unset($__defined_vars, $__key, $__value); ?>

<?php
    // يمكنك تبدّل الحروف حسب اسم المنصة
    $letters = config('app.name') ? strtoupper(substr(config('app.name'), 0, 2)) : 'ed';
?>

<div <?php echo e($attributes->merge(['class' => 'inline-flex items-center gap-3'])); ?>>
    
    <div class="grid place-items-center rounded-2xl bg-slate-900 text-white shadow-sm"
         style="width: <?php echo e((int)$size); ?>px; height: <?php echo e((int)$size); ?>px;">
        <span class="text-sm font-semibold tracking-wide"><?php echo e($letters); ?></span>
    </div>

    
    <div class="leading-tight">
        <div class="text-sm font-semibold text-slate-900">
            <?php echo e(config('app.name', 'My Edu')); ?>

        </div>
        <div class="text-xs text-slate-500">
            Plateforme scolaire
        </div>
    </div>
</div>
<?php /**PATH C:\xampp\htdocs\schoolapp\resources\views/components/application-logo.blade.php ENDPATH**/ ?>