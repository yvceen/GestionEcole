<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag;

$__newAttributes = [];
$__propNames = \Illuminate\View\ComponentAttributeBag::extractPropNames(([
    'size' => 48,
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
    'size' => 48,
]), 'is_string', ARRAY_FILTER_USE_KEY) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
}

$__defined_vars = get_defined_vars();

foreach ($attributes->all() as $__key => $__value) {
    if (array_key_exists($__key, $__defined_vars)) unset($$__key);
}

unset($__defined_vars, $__key, $__value); ?>

<?php
    $school = auth()->user()?->school;
    if (!$school && app()->bound('current_school')) {
        $school = app('current_school');
    }
    $logoPath = $school?->logo_path;
    $logoUrl = $logoPath
        ? \Illuminate\Support\Facades\Storage::url($logoPath)
        : asset('images/edulogo.jpg');
?>

<div <?php echo e($attributes->merge(['class' => 'edu-logo-circle'])); ?> style="width: <?php echo e((int) $size); ?>px; height: <?php echo e((int) $size); ?>px;">
    <img src="<?php echo e($logoUrl); ?>" alt="My Edu logo">
</div>
<?php /**PATH C:\xampp\htdocs\schoolapp\resources\views\components\school-logo.blade.php ENDPATH**/ ?>