
<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag;

$__newAttributes = [];
$__propNames = \Illuminate\View\ComponentAttributeBag::extractPropNames((['title' => 'Administration']));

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

foreach (array_filter((['title' => 'Administration']), 'is_string', ARRAY_FILTER_USE_KEY) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
}

$__defined_vars = get_defined_vars();

foreach ($attributes->all() as $__key => $__value) {
    if (array_key_exists($__key, $__defined_vars)) unset($$__key);
}

unset($__defined_vars, $__key, $__value); ?>

<?php
    use Illuminate\Support\Facades\Route;

    $user  = auth()->user();
    $route = request()->route()?->getName() ?? '';

    $is = fn(string $name) => str_starts_with($route, $name);

    /**
     * Pick the first existing route name from a list.
     */
    $firstRoute = function (array $candidates) {
        foreach ($candidates as $r) {
            if (Route::has($r)) return $r;
        }
        return null;
    };

    // ✅ Messagerie (Admin)
    $adminMessagesRoute = $firstRoute([
        'admin.messages.index',
    ]);

    // ✅ Transport
    $transportRoute = $firstRoute([
        'admin.transport.index',
    ]);

    // Ordered nav for sidebar (only these entries, table still at top)
    $nav = [
        ['label' => 'Tableau de bord', 'route' => 'admin.dashboard',       'active' => $route === 'admin.dashboard'],
        ['label' => 'Structure',       'route' => 'admin.structure.index', 'active' => $is('admin.structure')],
        ['label' => 'Élèves',          'route' => 'admin.students.index',  'active' => $is('admin.students')],
        ['label' => 'Utilisateurs',    'route' => 'admin.users.index',     'active' => $is('admin.users')],
        ['label' => 'Finance',         'route' => 'admin.finance.index',   'active' => $is('admin.finance')],
    ];

    // ✅ Matières
    if (Route::has('admin.subjects.index')) {
        $nav[] = [
            'label'  => 'Matières',
            'route'  => 'admin.subjects.index',
            'active' => $is('admin.subjects'),
        ];
    }

    // ✅ Pédagogie enseignants
    if (Route::has('admin.teachers.pedagogy')) {
        $nav[] = [
            'label'  => 'Pédagogie enseignants',
            'route'  => 'admin.teachers.pedagogy',
            'active' => $is('admin.teachers'),
        ];
    }

    if (Route::has('admin.news.index')) {
        $nav[] = [
            'label'  => 'Actualites',
            'route'  => 'admin.news.index',
            'active' => $is('admin.news'),
        ];
    }

    if (Route::has('admin.appointments.index')) {
        $nav[] = [
            'label'  => 'Rendez-vous',
            'route'  => 'admin.appointments.index',
            'active' => $is('admin.appointments'),
        ];
    }

    if (Route::has('admin.school-life.index')) {
        $nav[] = [
            'label'  => 'Vie scolaire',
            'route'  => 'admin.school-life.index',
            'active' => $is('admin.school-life'),
        ];
    }

    // ✅ Messagerie
    if ($adminMessagesRoute) {
        $nav[] = [
            'label'  => 'Messagerie',
            'route'  => $adminMessagesRoute,
            'active' => $is('admin.messages'),
        ];
    }

    // ✅ Transport (كيبقى يبان غير إلا route موجودة)
    if ($transportRoute) {
        $nav[] = [
            'label'  => 'Transport scolaire',
            'route'  => $transportRoute,
            'active' => $is('admin.transport'),
        ];
    }

?>

<!doctype html>
<html lang="<?php echo e(str_replace('_','-', app()->getLocale())); ?>">
<head>
    <meta charset="utf-8"/>
    <meta name="viewport" content="width=device-width, initial-scale=1"/>
    <title><?php echo e($title); ?></title>
    <?php echo app('Illuminate\Foundation\Vite')(['resources/css/app.css','resources/js/app.js']); ?>

    <style>
        @keyframes floaty { 0%{transform:translate3d(0,0,0)} 50%{transform:translate3d(10px,-12px,0)} 100%{transform:translate3d(0,0,0)} }
        @keyframes shimmer { 0%{ background-position: 0% 50%; } 100%{ background-position: 100% 50%; } }
        @keyframes pulseGlow { 0%,100%{ opacity:.35 } 50%{ opacity:.65 } }
        .blob-anim{animation:floaty 12s ease-in-out infinite}
        .blob-anim2{animation:floaty 16s ease-in-out infinite}
        .blob-anim3{animation:floaty 20s ease-in-out infinite}
        .shimmer { background-size: 200% 200%; animation: shimmer 6s linear infinite; }
        .glowPulse { animation: pulseGlow 5.5s ease-in-out infinite; }
        html{scroll-behavior:smooth}
    </style>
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
        
        <header class="sticky top-0 z-40 border-b border-white/20 bg-white/10 backdrop-blur-xl shadow-lg">
            <div class="mx-auto flex h-16 items-center justify-between px-4 sm:px-6 lg:px-10">
                <div class="flex items-center gap-3">
                    <?php if (isset($component)) { $__componentOriginal349a8403452f43bc1f5d5542ecff4786 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal349a8403452f43bc1f5d5542ecff4786 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.school-logo','data' => ['size' => 48,'class' => 'shadow-lg ring-1 ring-white/20 rounded-2xl']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('school-logo'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['size' => 48,'class' => 'shadow-lg ring-1 ring-white/20 rounded-2xl']); ?>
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
                        <div class="text-xs text-slate-600">
                            <?php if(app()->bound('current_school') && app('current_school')): ?>
                                <?php echo e(app('current_school')->name); ?>

                            <?php elseif(app()->bound('current_school_id') && app('current_school_id')): ?>
                                Établissement #<?php echo e(app('current_school_id')); ?>

                            <?php else: ?>
                                Administration
                            <?php endif; ?>
                        </div>
                    </div>
                </div>

                <div class="flex items-center gap-3">
                    <div class="hidden sm:block text-right text-slate-700">
                        <div class="text-sm font-semibold text-slate-900"><?php echo e($user?->name); ?></div>
                        <div class="text-xs capitalize text-slate-600"><?php echo e($user?->role); ?></div>
                    </div>

                    <form method="POST" action="<?php echo e(route('logout')); ?>">
                        <?php echo csrf_field(); ?>
                        <button class="rounded-2xl bg-white/90 px-4 py-2 text-sm font-semibold text-slate-900 shadow-md hover:shadow-lg transition">
                            Déconnexion
                        </button>
                    </form>
                </div>
            </div>
        </header>

        
        <div class="mx-auto max-w-[1500px] px-4 sm:px-6 lg:px-10">
            <div class="grid grid-cols-1 lg:grid-cols-[290px_1fr] gap-6 py-8">
                
                <aside class="lg:sticky lg:top-24 h-fit app-animate-fade">
                    <div class="glass-panel relative overflow-hidden p-4">
                        <div class="pointer-events-none absolute inset-0">
                            <div class="absolute -top-24 -right-24 h-64 w-64 rounded-full bg-indigo-500/10 blur-3xl"></div>
                            <div class="absolute -bottom-24 -left-24 h-64 w-64 rounded-full bg-emerald-500/10 blur-3xl"></div>
                        </div>

                        <div class="relative">
                            <div class="flex items-center gap-3 px-2 py-3">
                                <div class="h-11 w-11 rounded-2xl bg-gradient-to-br from-slate-900 to-slate-700 text-white grid place-items-center shadow-sm">
                                    <span class="text-sm font-semibold"><?php echo e(strtoupper(substr($user?->name ?? 'A',0,1))); ?></span>
                                </div>
                                <div class="min-w-0">
                                    <div class="truncate text-sm font-semibold text-slate-900"><?php echo e($user?->name); ?></div>
                                    <div class="text-xs text-slate-500">Espace administration</div>
                                </div>
                            </div>

                            <div class="my-3 h-px bg-black/5"></div>

                            <?php
                                $item   = "group flex items-center justify-between rounded-2xl px-3 py-2.5 text-sm font-semibold transition border";
                                $active = "bg-slate-900 text-white border-slate-900 shadow-[0_18px_45px_-30px_rgba(0,0,0,.55)]";
                                $idle   = "bg-white/70 text-slate-900 border-black/5 hover:bg-white hover:shadow-sm";
                                $disabled = "rounded-2xl border border-dashed border-black/10 bg-white/50 px-3 py-2.5 text-sm font-semibold text-slate-400";
                            ?>

                            <nav class="space-y-2">
                                <?php $__currentLoopData = $nav; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $it): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <?php if(!empty($it['route']) && Route::has($it['route'])): ?>
                                        <a href="<?php echo e(route($it['route'])); ?>"
                                           class="<?php echo e($item); ?> <?php echo e($it['active'] ? $active : $idle); ?>">
                                            <span class="flex items-center gap-2">
                                                <span class="inline-flex h-8 w-8 items-center justify-center rounded-xl <?php echo e($it['active'] ? 'bg-white/10' : 'bg-slate-900/5'); ?>">
                                                    <svg class="h-4 w-4 <?php echo e($it['active'] ? 'text-white' : 'text-slate-700'); ?>" viewBox="0 0 24 24" fill="none">
                                                        <path d="M4 7h16M4 12h16M4 17h10" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
                                                    </svg>
                                                </span>
                                                <span><?php echo e($it['label']); ?></span>
                                            </span>
                                            <span class="opacity-70 group-hover:opacity-100">→</span>
                                        </a>
                                    <?php else: ?>
                                        
                                        <div class="<?php echo e($disabled); ?>">
                                            <div class="flex items-center justify-between">
                                                <span class="flex items-center gap-2">
                                                    <span class="inline-flex h-8 w-8 items-center justify-center rounded-xl bg-slate-900/5">
                                                        <svg class="h-4 w-4 text-slate-700" viewBox="0 0 24 24" fill="none">
                                                            <path d="M4 7h16M4 12h16M4 17h10" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
                                                        </svg>
                                                    </span>
                                                    <?php echo e($it['label']); ?>

                                                </span>
                                                <span class="text-xs">—</span>
                                            </div>
                                        </div>
                                    <?php endif; ?>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </nav>

                            <div class="mt-4 rounded-2xl border border-black/5 bg-white/60 p-4 text-xs text-slate-600">
                                Gestion : structure, élèves, utilisateurs, matières et finances.
                            </div>
                        </div>
                    </div>
                </aside>

                
                <main class="min-w-0 app-animate-fade">
                    <?php if(session('success')): ?>
                        <div class="mb-5 rounded-3xl border border-emerald-200 bg-emerald-50 p-4 text-emerald-900 shadow-sm">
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
<?php /**PATH C:\xampp\htdocs\schoolapp\resources\views\components\admin-layout.blade.php ENDPATH**/ ?>