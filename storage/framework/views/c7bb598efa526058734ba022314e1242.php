<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag;

$__newAttributes = [];
$__propNames = \Illuminate\View\ComponentAttributeBag::extractPropNames(([
    'nav' => [],
    'heading' => 'Navigation',
    'label' => 'Navigation',
    'tip' => null,
    'user' => null,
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
    'nav' => [],
    'heading' => 'Navigation',
    'label' => 'Navigation',
    'tip' => null,
    'user' => null,
]), 'is_string', ARRAY_FILTER_USE_KEY) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
}

$__defined_vars = get_defined_vars();

foreach ($attributes->all() as $__key => $__value) {
    if (array_key_exists($__key, $__defined_vars)) unset($$__key);
}

unset($__defined_vars, $__key, $__value); ?>

<?php
    use Illuminate\Support\Facades\Route;
?>

<div class="edu-sidebar-root" data-edu-sidebar-root data-edu-sidebar-open="false">
    <div class="edu-sidebar-overlay" data-edu-sidebar-overlay aria-hidden="true"></div>
    <div class="edu-sidebar-panel" data-edu-sidebar-panel role="navigation" aria-label="<?php echo e($heading); ?>">
        <div class="edu-sidebar-head">
            <div>
                <p class="text-xs font-semibold uppercase tracking-[0.3em] text-slate-500"><?php echo e($label); ?></p>
                <p class="text-lg font-semibold text-slate-900 leading-tight"><?php echo e($heading); ?></p>
            </div>
            <button type="button" class="edu-sidebar-close lg:hidden" data-edu-sidebar-close aria-label="Fermer la navigation">
                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none">
                    <path d="M6 6l12 12M18 6L6 18" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
                </svg>
            </button>
        </div>

        <div class="edu-sidebar-user">
            <?php if (isset($component)) { $__componentOriginal349a8403452f43bc1f5d5542ecff4786 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal349a8403452f43bc1f5d5542ecff4786 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.school-logo','data' => ['size' => 44]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('school-logo'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['size' => 44]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal349a8403452f43bc1f5d5542ecff4786)): ?>
<?php $attributes = $__attributesOriginal349a8403452f43bc1f5d5542ecff4786; ?>
<?php unset($__attributesOriginal349a8403452f43bc1f5d5542ecff4786); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal349a8403452f43bc1f5d5542ecff4786)): ?>
<?php $component = $__componentOriginal349a8403452f43bc1f5d5542ecff4786; ?>
<?php unset($__componentOriginal349a8403452f43bc1f5d5542ecff4786); ?>
<?php endif; ?>
            <div>
                <div class="text-sm font-semibold text-slate-900"><?php echo e($user?->name ?? 'Utilisateur'); ?></div>
                <span class="text-xs text-slate-500 capitalize"><?php echo e($user?->role ?? 'Équipe éducative'); ?></span>
            </div>
        </div>

        <nav class="edu-sidebar-nav" aria-label="<?php echo e($heading); ?> liens">
            <?php $__currentLoopData = $nav; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <?php
                    $routeName = $item['route'] ?? null;
                    $hasRoute = $routeName && Route::has($routeName);
                    $isActive = $item['active'] ?? false;
                    $classes = 'edu-sidebar-item' . ($isActive ? ' edu-sidebar-item-active' : '');
                ?>

                <?php if($hasRoute): ?>
                    <a href="<?php echo e(route($routeName)); ?>" class="<?php echo e($classes); ?>">
                        <span class="edu-sidebar-icon">
                            <svg viewBox="0 0 24 24" fill="none">
                                <path d="M4 7h16M4 12h16M4 17h10" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
                            </svg>
                        </span>
                        <span class="flex-1 text-sm font-semibold"><?php echo e($item['label']); ?></span>
                        <span class="text-xs text-slate-500 opacity-70">→</span>
                    </a>
                <?php else: ?>
                    <div class="<?php echo e($classes); ?> edu-sidebar-item-disabled">
                        <span class="edu-sidebar-icon">
                            <svg viewBox="0 0 24 24" fill="none">
                                <path d="M4 7h16M4 12h16M4 17h10" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
                            </svg>
                        </span>
                        <span class="flex-1 text-sm font-semibold"><?php echo e($item['label']); ?></span>
                        <span class="text-xs text-slate-400 opacity-50">—</span>
                    </div>
                <?php endif; ?>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </nav>

        <?php if($tip): ?>
            <div class="edu-sidebar-tip">
                <?php echo e($tip); ?>

            </div>
        <?php endif; ?>
    </div>
</div>

<?php if (! $__env->hasRenderedOnce('4041a008-8e63-46ca-8205-121355eef2a8')): $__env->markAsRenderedOnce('4041a008-8e63-46ca-8205-121355eef2a8'); ?>
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const root = document.querySelector('[data-edu-sidebar-root]');
            if (!root) return;

            const overlay = root.querySelector('[data-edu-sidebar-overlay]');
            const closeBtn = root.querySelector('[data-edu-sidebar-close]');
            const openBtns = document.querySelectorAll('[data-edu-sidebar-toggle-target="eduNav"]');

            const setOpen = (value) => root.setAttribute('data-edu-sidebar-open', value ? 'true' : 'false');
            const close = () => setOpen(false);

            openBtns.forEach((btn) => btn.addEventListener('click', () => setOpen(true)));
            overlay?.addEventListener('click', close);
            closeBtn?.addEventListener('click', close);

            document.addEventListener('keydown', (event) => {
                if (event.key === 'Escape') close();
            });
        });
    </script>
<?php endif; ?>
<?php /**PATH C:\xampp\htdocs\schoolapp\resources\views\components\edu-sidebar.blade.php ENDPATH**/ ?>