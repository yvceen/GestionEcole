<?php
    $classroomsCollection = collect($classrooms ?? []);
    $parentsCollection = collect($parents ?? []);
    $teachersCollection = collect($teachers ?? []);

    $tabs = [
        [
            'key' => 'classes',
            'label' => 'Classes',
            'description' => 'Message à toute une classe, instantanément.',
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
            'description' => 'Choisissez un ou plusieurs parents.',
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
            'description' => 'Enseignants, admins et autres intervenants.',
            'items' => $teachersCollection->map(function ($teacher) {
                $label = $teacher->name ?? 'Personne #' . $teacher->id;
                $meta = $teacher->role ?? '';
                return [
                    'id' => $teacher->id,
                    'label' => $label,
                    'meta' => $meta,
                ];
            })->values()->all(),
            'multi' => true,
            'field' => 'teacher_ids[]',
            'initialSelected' => old('teacher_ids', []),
        ],
    ];
?>

<?php if (isset($component)) { $__componentOriginale0f1cdd055772eb1d4a99981c240763e = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginale0f1cdd055772eb1d4a99981c240763e = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.admin-layout','data' => ['title' => 'Nouveau message']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('admin-layout'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => 'Nouveau message']); ?>
    <?php if (isset($component)) { $__componentOriginalfa6cdf4787f0577e90eba0645fa7e740 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalfa6cdf4787f0577e90eba0645fa7e740 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.messaging-composer','data' => ['action' => ''.e(route('admin.messages.store')).'','backUrl' => ''.e(route('admin.messages.index')).'','title' => 'Nouveau message','subtitle' => 'Envoyez une information à une classe, plusieurs parents ou un membre du personnel.','tabs' => $tabs]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('messaging-composer'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['action' => ''.e(route('admin.messages.store')).'','back-url' => ''.e(route('admin.messages.index')).'','title' => 'Nouveau message','subtitle' => 'Envoyez une information à une classe, plusieurs parents ou un membre du personnel.','tabs' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($tabs)]); ?>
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
<?php if (isset($__attributesOriginale0f1cdd055772eb1d4a99981c240763e)): ?>
<?php $attributes = $__attributesOriginale0f1cdd055772eb1d4a99981c240763e; ?>
<?php unset($__attributesOriginale0f1cdd055772eb1d4a99981c240763e); ?>
<?php endif; ?>
<?php if (isset($__componentOriginale0f1cdd055772eb1d4a99981c240763e)): ?>
<?php $component = $__componentOriginale0f1cdd055772eb1d4a99981c240763e; ?>
<?php unset($__componentOriginale0f1cdd055772eb1d4a99981c240763e); ?>
<?php endif; ?>
<?php /**PATH C:\xampp\htdocs\schoolapp\resources\views\admin\messages\create.blade.php ENDPATH**/ ?>