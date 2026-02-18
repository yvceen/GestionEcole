<?php
    $classroomsCollection = collect($classrooms ?? []);
    $parentsCollection = collect($parents ?? []);

    $tabs = [
        [
            'key' => 'classes',
            'label' => 'Classes',
            'description' => 'Partagez un message à un groupe entier.',
            'items' => $classroomsCollection->map(function ($class) {
                $label = $class->name ?? $class->label ?? 'Classe #' . $class->id;
                $meta = $class->level ?? $class->grade ?? '';
                return [
                    'id' => $class->id,
                    'label' => $label,
                    'meta' => $meta,
                ];
            })->values()->all(),
            'multi' => false,
            'field' => 'classroom_id',
            'initialSelected' => collect([old('classroom_id')])->filter(fn ($value) => !is_null($value) && $value !== '')->values()->all(),
        ],
        [
            'key' => 'parents',
            'label' => 'Parents',
            'description' => 'Sélectionnez des parents ou plusieurs.',
            'items' => $parentsCollection->map(function ($parent) {
                $label = $parent->name ?? 'Parent #' . $parent->id;
                $meta = $parent->email ?? ($parent->phone ?? '');
                return [
                    'id' => $parent->id,
                    'label' => $label,
                    'meta' => $meta,
                ];
            })->values()->all(),
            'multi' => true,
            'field' => 'parent_ids[]',
            'initialSelected' => old('parent_ids', []),
        ],
        [
            'key' => 'staff',
            'label' => 'Personnel',
            'description' => 'Admins et direction (lecture uniquement).',
            'items' => [],
            'multi' => true,
            'field' => null,
            'initialSelected' => [],
        ],
    ];
?>

<?php if (isset($component)) { $__componentOriginal8223be57448bff561e5e3ef4cfcc63fb = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal8223be57448bff561e5e3ef4cfcc63fb = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.teacher-layout','data' => ['title' => 'Nouveau message (Enseignant)']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('teacher-layout'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => 'Nouveau message (Enseignant)']); ?>
    <?php if (isset($component)) { $__componentOriginalfa6cdf4787f0577e90eba0645fa7e740 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalfa6cdf4787f0577e90eba0645fa7e740 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.messaging-composer','data' => ['action' => ''.e(route('teacher.messages.store')).'','backUrl' => ''.e(route('teacher.messages.index')).'','title' => 'Nouveau message','subtitle' => 'Les messages aux parents passent par validation admin.','tabs' => $tabs]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('messaging-composer'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['action' => ''.e(route('teacher.messages.store')).'','back-url' => ''.e(route('teacher.messages.index')).'','title' => 'Nouveau message','subtitle' => 'Les messages aux parents passent par validation admin.','tabs' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($tabs)]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalfa6cdf4787f0577e90eba0645fa7e740)): ?>
<?php $attributes = $__attributesOriginalfa6cdf4787f0577e90eba0645fa7e740; ?>
<?php unset($__attributesOriginalfa6cdf4787f0577e90eba0645fa7e740); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalfa6cdf4787f0577e90eba0645fa7e740)): ?>
<?php $component = $__componentOriginalfa6cdf4787f0577e90eba0645fa7e740; ?>
<?php unset($__componentOriginalfa6cdf4787f0577e90eba0645fa7e740); ?>
<?php endif; ?>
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
<?php /**PATH C:\xampp\htdocs\schoolapp\resources\views\teacher\messages\create.blade.php ENDPATH**/ ?>