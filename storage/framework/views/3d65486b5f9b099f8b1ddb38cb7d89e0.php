<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag;

$__newAttributes = [];
$__propNames = \Illuminate\View\ComponentAttributeBag::extractPropNames((['title' => 'Espace Eleve']));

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

foreach (array_filter((['title' => 'Espace Eleve']), 'is_string', ARRAY_FILTER_USE_KEY) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
}

$__defined_vars = get_defined_vars();

foreach ($attributes->all() as $__key => $__value) {
    if (array_key_exists($__key, $__defined_vars)) unset($$__key);
}

unset($__defined_vars, $__key, $__value); ?>

<?php
    $user = auth()->user();
    $route = request()->route()?->getName() ?? '';
    $is = fn(string $name) => request()->routeIs($name);
?>

<!doctype html>
<html lang="<?php echo e(str_replace('_','-', app()->getLocale())); ?>">
<head>
    <meta charset="utf-8"/>
    <meta name="viewport" content="width=device-width, initial-scale=1"/>
    <title><?php echo e($title); ?></title>
    <?php echo app('Illuminate\Foundation\Vite')(['resources/css/app.css','resources/js/app.js']); ?>
</head>

<body class="app-shell-body text-slate-900">
<?php if (isset($component)) { $__componentOriginal641eff5d29dfa3b85a476bc9356887ed = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal641eff5d29dfa3b85a476bc9356887ed = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.theme-shell','data' => []] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('theme-shell'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
    <div class="min-h-screen">
        <header class="sticky top-0 z-40 border-b border-black/5 bg-white/70 backdrop-blur-xl">
            <div class="mx-auto max-w-[1400px] px-4 sm:px-6 lg:px-8">
                <div class="flex h-16 items-center justify-between">
                    <div class="flex items-center gap-3">
                        <?php if (isset($component)) { $__componentOriginal349a8403452f43bc1f5d5542ecff4786 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal349a8403452f43bc1f5d5542ecff4786 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.school-logo','data' => ['size' => 44,'class' => 'shadow-sm']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('school-logo'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['size' => 44,'class' => 'shadow-sm']); ?>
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
                        <div class="leading-tight">
                            <div class="text-sm font-semibold text-slate-900"><?php echo e($title); ?></div>
                            <div class="text-xs text-slate-600">Cours et devoirs de votre classe</div>
                        </div>
                    </div>

                    <div class="flex items-center gap-3">
                        <div class="hidden sm:block text-right">
                            <div class="text-sm font-semibold text-slate-900"><?php echo e($user?->name); ?></div>
                            <div class="text-xs text-slate-600 capitalize"><?php echo e($user?->role); ?></div>
                        </div>
                        <form method="POST" action="<?php echo e(route('logout')); ?>">
                            <?php echo csrf_field(); ?>
                            <button class="app-button-soft rounded-2xl bg-slate-900 px-4 py-2 text-sm font-semibold text-white hover:bg-black">
                                Deconnexion
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </header>

        <div class="mx-auto max-w-[1400px] px-4 sm:px-6 lg:px-8 py-8">
            <div class="grid grid-cols-1 lg:grid-cols-[270px_1fr] gap-6">
                <aside class="lg:sticky lg:top-24 h-fit app-animate-fade">
                    <div class="glass-panel p-4">
                        <div class="flex items-center gap-3 px-2 py-2">
                            <div class="h-10 w-10 rounded-2xl bg-slate-900 text-white grid place-items-center text-sm font-semibold">
                                <?php echo e(strtoupper(substr($user?->name ?? 'E', 0, 1))); ?>

                            </div>
                            <div class="min-w-0">
                                <p class="truncate text-sm font-semibold text-slate-900"><?php echo e($user?->name); ?></p>
                                <p class="text-xs text-slate-600">Portail eleve</p>
                            </div>
                        </div>

                        <?php
                            $item = "group flex items-center justify-between rounded-2xl border px-3 py-2.5 text-sm font-semibold transition";
                            $active = "bg-slate-900 text-white border-slate-900";
                            $idle = "bg-white/70 text-slate-900 border-black/10 hover:bg-white";
                        ?>

                        <nav class="mt-3 space-y-2">
                            <a href="<?php echo e(route('student.dashboard')); ?>" class="<?php echo e($item); ?> <?php echo e($is('student.dashboard') ? $active : $idle); ?>">
                                <span>Tableau de bord</span><span class="opacity-60">-></span>
                            </a>
                            <a href="<?php echo e(route('student.courses.index')); ?>" class="<?php echo e($item); ?> <?php echo e($is('student.courses.*') ? $active : $idle); ?>">
                                <span>Cours</span><span class="opacity-60">-></span>
                            </a>
                            <a href="<?php echo e(route('student.homeworks.index')); ?>" class="<?php echo e($item); ?> <?php echo e($is('student.homeworks.*') ? $active : $idle); ?>">
                                <span>Devoirs</span><span class="opacity-60">-></span>
                            </a>
                            <a href="<?php echo e(route('profile.edit')); ?>" class="<?php echo e($item); ?> <?php echo e($route === 'profile.edit' ? $active : $idle); ?>">
                                <span>Mon profil</span><span class="opacity-60">-></span>
                            </a>
                        </nav>
                    </div>
                </aside>

                <main class="min-w-0 app-animate-fade">
                    <?php if(session('success')): ?>
                        <div class="mb-4 rounded-2xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-emerald-900">
                            <?php echo e(session('success')); ?>

                        </div>
                    <?php endif; ?>

                    <?php echo e($slot); ?>

                </main>
            </div>
        </div>
    </div>
 <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal641eff5d29dfa3b85a476bc9356887ed)): ?>
<?php $attributes = $__attributesOriginal641eff5d29dfa3b85a476bc9356887ed; ?>
<?php unset($__attributesOriginal641eff5d29dfa3b85a476bc9356887ed); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal641eff5d29dfa3b85a476bc9356887ed)): ?>
<?php $component = $__componentOriginal641eff5d29dfa3b85a476bc9356887ed; ?>
<?php unset($__componentOriginal641eff5d29dfa3b85a476bc9356887ed); ?>
<?php endif; ?>
</body>
</html>
<?php /**PATH C:\xampp\htdocs\schoolapp\resources\views/components/student-layout.blade.php ENDPATH**/ ?>