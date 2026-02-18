<?php
    $recipientsCollection = collect($recipients ?? [])->values();

    $tabs = [
        [
            'key' => 'staff',
            'label' => 'Personnel',
            'description' => 'Choisissez un administrateur ou un enseignant.',
            'items' => $recipientsCollection->map(function ($recipient) {
                $label = $recipient->name ?? 'Personne #' . $recipient->id;
                $metaParts = [];
                if (!empty($recipient->role)) {
                    $metaParts[] = ucfirst($recipient->role);
                }
                if (!empty($recipient->email)) {
                    $metaParts[] = $recipient->email;
                }
                return [
                    'id' => $recipient->id,
                    'label' => $label,
                    'meta' => implode(' · ', $metaParts),
                ];
            })->values()->all(),
            'multi' => false,
            'field' => 'recipient_id',
            'initialSelected' => collect([old('recipient_id')])->filter(fn ($value) => !is_null($value) && $value !== '')->values()->all(),
        ],
    ];
?>

<?php if (isset($component)) { $__componentOriginal7801cb3edc18a8c0615a581fd0d7adad = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal7801cb3edc18a8c0615a581fd0d7adad = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.parent-layout','data' => ['title' => 'Nouveau message (Parent)']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('parent-layout'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => 'Nouveau message (Parent)']); ?>
    <?php if (isset($component)) { $__componentOriginalfa6cdf4787f0577e90eba0645fa7e740 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalfa6cdf4787f0577e90eba0645fa7e740 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.messaging-composer','data' => ['action' => ''.e(route('parent.messages.store')).'','backUrl' => ''.e(route('parent.messages.index')).'','title' => 'Nouveau message','subtitle' => 'Envoyez un message à un admin ou un enseignant.','tabs' => $tabs]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('messaging-composer'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['action' => ''.e(route('parent.messages.store')).'','back-url' => ''.e(route('parent.messages.index')).'','title' => 'Nouveau message','subtitle' => 'Envoyez un message à un admin ou un enseignant.','tabs' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($tabs)]); ?>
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
<?php if (isset($__attributesOriginal7801cb3edc18a8c0615a581fd0d7adad)): ?>
<?php $attributes = $__attributesOriginal7801cb3edc18a8c0615a581fd0d7adad; ?>
<?php unset($__attributesOriginal7801cb3edc18a8c0615a581fd0d7adad); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal7801cb3edc18a8c0615a581fd0d7adad)): ?>
<?php $component = $__componentOriginal7801cb3edc18a8c0615a581fd0d7adad; ?>
<?php unset($__componentOriginal7801cb3edc18a8c0615a581fd0d7adad); ?>
<?php endif; ?>
<?php /**PATH C:\xampp\htdocs\schoolapp\resources\views\parent\messages\create.blade.php ENDPATH**/ ?>