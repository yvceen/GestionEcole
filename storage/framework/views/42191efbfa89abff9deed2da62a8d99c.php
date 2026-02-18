<?php if (isset($component)) { $__componentOriginal7801cb3edc18a8c0615a581fd0d7adad = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal7801cb3edc18a8c0615a581fd0d7adad = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.parent-layout','data' => ['title' => 'Mes enfants']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('parent-layout'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => 'Mes enfants']); ?>
    <div class="space-y-6">
        <div>
            <h1 class="text-2xl font-semibold text-slate-900">Mes enfants</h1>
            <p class="mt-1 text-sm text-slate-500">Accedez aux cours et devoirs de chaque enfant.</p>
        </div>

        <?php if($children->isEmpty()): ?>
            <div class="rounded-2xl border border-black/10 bg-white p-6 text-sm text-slate-600">
                Aucun eleve lie a ce compte parent.
            </div>
        <?php else: ?>
            <div class="grid gap-4 md:grid-cols-2">
                <?php $__currentLoopData = $children; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $child): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <div class="rounded-2xl border border-black/10 bg-white p-5 shadow-sm">
                        <div class="text-lg font-semibold text-slate-900"><?php echo e($child->full_name); ?></div>
                        <div class="mt-1 text-sm text-slate-600">
                            Classe: <?php echo e($child->classroom?->name ?? '-'); ?>

                            <?php if($child->classroom?->level): ?>
                                (<?php echo e($child->classroom->level->name); ?>)
                            <?php endif; ?>
                        </div>

                        <div class="mt-4 flex gap-2">
                            <a href="<?php echo e(route('parent.children.courses', $child)); ?>"
                               class="rounded-xl bg-slate-900 px-3 py-2 text-xs font-semibold text-white hover:bg-black">
                                Voir cours
                            </a>
                            <a href="<?php echo e(route('parent.children.homeworks', $child)); ?>"
                               class="rounded-xl border border-black/10 px-3 py-2 text-xs font-semibold text-slate-800 hover:bg-slate-50">
                                Voir devoirs
                            </a>
                        </div>
                    </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
        <?php endif; ?>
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
<?php /**PATH C:\xampp\htdocs\schoolapp\resources\views\parent\children.blade.php ENDPATH**/ ?>