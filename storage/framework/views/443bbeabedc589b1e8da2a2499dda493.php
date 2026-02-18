
<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag;

$__newAttributes = [];
$__propNames = \Illuminate\View\ComponentAttributeBag::extractPropNames(([
    'title' => 'Espace Parent',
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
    'title' => 'Espace Parent',
]), 'is_string', ARRAY_FILTER_USE_KEY) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
}

$__defined_vars = get_defined_vars();

foreach ($attributes->all() as $__key => $__value) {
    if (array_key_exists($__key, $__defined_vars)) unset($$__key);
}

unset($__defined_vars, $__key, $__value); ?>

<?php
    $user = auth()->user();

    // routes exist in your app
    $rDashboard = route('parent.dashboard');
    $rChildren  = route('parent.children.index');
    $rCourses   = route('parent.courses.index');
    $rHomeworks = route('parent.homeworks.index');

    // ✅ NEW: Rendez-vous routes (safe)
    $hasAppointments = \Illuminate\Support\Facades\Route::has('parent.appointments.create');
    $rAppointmentsCreate = $hasAppointments ? route('parent.appointments.create') : null;

    $isActive = function (string $name) {
        return request()->routeIs($name);
    };

    $parentAnnouncements = [
        [
            'title' => 'Cahier de texte numérique',
            'text' => 'Tous les devoirs partagés depuis la classe de vos enfants sont disponibles dans l’onglet “Devoirs” avec les dates d’échéance.',
            'timestamp' => 'Aujourd’hui 15h45',
            'tag' => 'Devoirs',
            'recipients' => ['Parents'],
            'notify' => true,
        ],
        [
            'title' => 'Rencontre parents/professeurs',
            'text' => 'Lundi 24 février, les bilans trimestriels seront présentés entre 17h et 19h. Inscrivez-vous via le lien envoyé.',
            'timestamp' => '18/02/2026',
            'tag' => 'Événement',
            'recipients' => ['Parents', 'Direction'],
            'notify' => false,
        ],
    ];
?>

<!DOCTYPE html>
<html lang="<?php echo e(str_replace('_','-', app()->getLocale())); ?>">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?php echo e($title); ?></title>

    <?php echo app('Illuminate\Foundation\Vite')(['resources/css/app.css', 'resources/js/app.js']); ?>

    <style>
        @keyframes floaty { 0%{transform:translate3d(0,0,0) scale(1)} 50%{transform:translate3d(10px,-12px,0) scale(1.03)} 100%{transform:translate3d(0,0,0) scale(1)} }
        @keyframes pulseGlow { 0%,100%{ opacity:.35 } 50%{ opacity:.65 } }
        .blob-anim{animation:floaty 10s ease-in-out infinite}
        .blob-anim2{animation:floaty 13s ease-in-out infinite}
        .blob-anim3{animation:floaty 16s ease-in-out infinite}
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
    
    <div id="sidebarOverlay" class="fixed inset-0 z-40 hidden bg-black/30 backdrop-blur-sm"></div>

    
    <div class="min-h-screen">

        
        <header class="sticky top-0 z-50">
            <div class="border-b border-black/5 bg-white/70 backdrop-blur-xl">
                <div class="mx-auto max-w-[1600px] px-4 sm:px-6 lg:px-8">
                    <div class="flex h-16 items-center justify-between gap-3">

                        <div class="flex items-center gap-3">
                            
                            <button id="openSidebar"
                                    class="app-button-soft lg:hidden inline-flex h-10 w-10 items-center justify-center rounded-2xl border border-black/10 bg-white/80 hover:bg-white transition shadow-sm"
                                    aria-label="Open menu">
                                <svg class="h-5 w-5 text-slate-700" viewBox="0 0 24 24" fill="none">
                                    <path d="M4 7h16M4 12h16M4 17h16" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
                                </svg>
                            </button>

                            
                            <div class="flex items-center gap-3">
                                <div class="relative">
                                    <?php if (isset($component)) { $__componentOriginal349a8403452f43bc1f5d5542ecff4786 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal349a8403452f43bc1f5d5542ecff4786 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.school-logo','data' => ['size' => 48,'class' => 'shadow-lg']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('school-logo'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['size' => 48,'class' => 'shadow-lg']); ?>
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
                                    <div class="glowPulse absolute -bottom-1 -right-1 h-3 w-3 rounded-full bg-emerald-500 ring-2 ring-white"></div>
                                </div>
                                <div class="leading-tight">
                                    <div class="text-sm font-semibold text-slate-900"><?php echo e($title); ?></div>
                                    
                                    <div class="text-xs text-slate-700">Suivi • Cours • Devoirs</div>
                                </div>
                            </div>
                        </div>

                        
                        <div class="hidden md:flex items-center gap-2">
                            <a href="<?php echo e($rCourses); ?>"
                               class="relative overflow-hidden rounded-2xl border border-black/10 bg-white/70 px-4 py-2 text-sm font-semibold text-slate-900 hover:bg-white transition shadow-sm">
                                Mes cours
                            </a>
                            <a href="<?php echo e($rChildren); ?>"
                               class="relative overflow-hidden rounded-2xl border border-black/10 bg-white/70 px-4 py-2 text-sm font-semibold text-slate-900 hover:bg-white transition shadow-sm">
                                Mes enfants
                            </a>
                            <a href="<?php echo e($rHomeworks); ?>"
                               class="relative overflow-hidden rounded-2xl border border-black/10 bg-white/70 px-4 py-2 text-sm font-semibold text-slate-900 hover:bg-white transition shadow-sm">
                                Devoirs
                            </a>

                            
                            <?php if($hasAppointments): ?>
                                <a href="<?php echo e($rAppointmentsCreate); ?>"
                                   class="relative overflow-hidden rounded-2xl border border-black/10 bg-white/70 px-4 py-2 text-sm font-semibold text-slate-900 hover:bg-white transition shadow-sm">
                                    Rendez-vous
                                </a>
                            <?php endif; ?>

                            
                            <?php if(\Illuminate\Support\Facades\Route::has('parent.messages.index')): ?>
                                <a href="<?php echo e(route('parent.messages.index')); ?>"
                                   class="relative overflow-hidden rounded-2xl border border-black/10 bg-white/70 px-4 py-2 text-sm font-semibold text-slate-900 hover:bg-white transition shadow-sm">
                                    Messagerie
                                </a>
                            <?php endif; ?>
                        </div>

                        
                        <div class="flex items-center gap-2">
                            <div class="hidden sm:block text-right">
                                <div class="text-sm font-semibold text-slate-900"><?php echo e($user?->name); ?></div>
                                
                                <div class="text-xs text-slate-700 capitalize"><?php echo e($user?->role); ?></div>
                            </div>

                            <div class="flex items-center gap-2 rounded-2xl border border-black/5 bg-white px-3 py-2 shadow-[0_10px_25px_-18px_rgba(0,0,0,.35)]">
                                <span class="h-9 w-9 rounded-2xl bg-slate-900 text-white grid place-items-center text-xs font-semibold">
                                    <?php echo e(strtoupper(substr($user?->name ?? 'P', 0, 1))); ?>

                                </span>

                                <form method="POST" action="<?php echo e(route('logout')); ?>">
                                    <?php echo csrf_field(); ?>
                                    <button type="submit" class="text-sm font-semibold text-slate-800 hover:underline">
                                        Déconnexion
                                    </button>
                                </form>
                            </div>
                        </div>

                    </div>
                </div>
            </div>
        </header>

        
        <div class="w-full">
            <div class="lg:mx-auto lg:max-w-7xl px-4 sm:px-6 lg:px-8 w-full">
                <div class="grid grid-cols-1 lg:grid-cols-[320px_1fr] gap-6 py-8 w-full">

                    
                    <aside id="sidebar"
                           class="fixed lg:static z-50 lg:z-auto top-16 left-0 h-[calc(100vh-4rem)] lg:h-auto w-[86vw] max-w-[320px] lg:w-auto
                           -translate-x-full lg:translate-x-0 transition-transform duration-200 ease-out
                           lg:rounded-[28px] rounded-r-[28px]
                           border border-black/5 bg-white/70 backdrop-blur-2xl shadow-[0_22px_70px_-55px_rgba(0,0,0,.60)] lg:shadow-[0_18px_55px_-45px_rgba(0,0,0,.50)]
                           overflow-hidden app-animate-fade">

                        <div class="glass-panel relative p-5">
                            <div class="absolute inset-0 pointer-events-none">
                                <div class="absolute -top-16 -right-20 h-56 w-56 rounded-full bg-gradient-to-br from-indigo-200/55 to-white/10 blur-3xl"></div>
                                <div class="absolute -bottom-20 -left-20 h-56 w-56 rounded-full bg-gradient-to-tr from-emerald-200/45 to-white/10 blur-3xl"></div>
                            </div>

                            <div class="relative">
                                <div class="flex items-center justify-between">
                                    <div>
                                        <div class="text-xs font-semibold uppercase tracking-wider text-slate-700">Navigation</div>
                                        <div class="mt-1 text-sm font-semibold text-slate-900">Espace Parent</div>
                                    </div>

                                    <button id="closeSidebar"
                                            class="app-button-soft lg:hidden inline-flex h-10 w-10 items-center justify-center rounded-2xl border border-black/10 bg-white/80 hover:bg-white transition shadow-sm"
                                            aria-label="Close menu">
                                        <svg class="h-5 w-5 text-slate-700" viewBox="0 0 24 24" fill="none">
                                            <path d="M6 6l12 12M18 6L6 18" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
                                        </svg>
                                    </button>
                                </div>

                                <div class="mt-4 space-y-2">
                                    <?php
                                        $item = "group flex items-center justify-between rounded-2xl px-4 py-3 text-sm font-semibold transition border";
                                        $active = "bg-slate-900 text-white border-slate-900 shadow-[0_18px_45px_-30px_rgba(0,0,0,.55)]";
                                        $idle   = "bg-white/70 text-slate-900 border-black/5 hover:bg-white";
                                    ?>

                                    <a href="<?php echo e($rDashboard); ?>"
                                       class="<?php echo e($item); ?> <?php echo e($isActive('parent.dashboard') ? $active : $idle); ?>">
                                        <span class="flex items-center gap-2">
                                            <svg class="h-5 w-5 opacity-90" viewBox="0 0 24 24" fill="none">
                                                <path d="M4 10.5l8-7 8 7V20a1.5 1.5 0 01-1.5 1.5H5.5A1.5 1.5 0 014 20v-9.5z" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
                                            </svg>
                                            Dashboard
                                        </span>
                                        <span class="opacity-70">→</span>
                                    </a>

                                    <a href="<?php echo e($rCourses); ?>"
                                       class="<?php echo e($item); ?> <?php echo e($isActive('parent.courses.index') ? $active : $idle); ?>">
                                        <span class="flex items-center gap-2">
                                            <svg class="h-5 w-5 opacity-90" viewBox="0 0 24 24" fill="none">
                                                <path d="M4 19V6a2 2 0 012-2h12a2 2 0 012 2v13" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
                                                <path d="M7 8h10M7 12h10M7 16h6" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
                                            </svg>
                                            Cours
                                        </span>
                                        <span class="opacity-70">→</span>
                                    </a>

                                    <a href="<?php echo e($rChildren); ?>"
                                       class="<?php echo e($item); ?> <?php echo e(request()->routeIs('parent.children*') ? $active : $idle); ?>">
                                        <span class="flex items-center gap-2">
                                            <svg class="h-5 w-5 opacity-90" viewBox="0 0 24 24" fill="none">
                                                <path d="M16 11a4 4 0 10-4-4 4 4 0 004 4zM8 13a3 3 0 10-3-3 3 3 0 003 3z" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
                                                <path d="M8 21v-1a4 4 0 014-4h4a4 4 0 014 4v1M2 21v-1a4 4 0 014-4h1" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
                                            </svg>
                                            Mes enfants
                                        </span>
                                        <span class="opacity-70">→</span>
                                    </a>

                                    <a href="<?php echo e($rHomeworks); ?>"
                                       class="<?php echo e($item); ?> <?php echo e($isActive('parent.homeworks.index') ? $active : $idle); ?>">
                                        <span class="flex items-center gap-2">
                                            <svg class="h-5 w-5 opacity-90" viewBox="0 0 24 24" fill="none">
                                                <path d="M8 7V5a2 2 0 012-2h4a2 2 0 012 2v2" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
                                                <path d="M6 7h12v14H6V7z" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
                                                <path d="M9 11h6M9 15h6" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
                                            </svg>
                                            Devoirs
                                        </span>
                                        <span class="opacity-70">→</span>
                                    </a>

                                    
                                    <?php if($hasAppointments): ?>
                                        <a href="<?php echo e($rAppointmentsCreate); ?>"
                                           class="<?php echo e($item); ?> <?php echo e(request()->routeIs('parent.appointments*') ? $active : $idle); ?>">
                                            <span class="flex items-center gap-2">
                                                <svg class="h-5 w-5 opacity-90" viewBox="0 0 24 24" fill="none">
                                                    <path d="M7 3v2M17 3v2" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
                                                    <path d="M4 8h16" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
                                                    <path d="M6 6h12a2 2 0 012 2v12a2 2 0 01-2 2H6a2 2 0 01-2-2V8a2 2 0 012-2z" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
                                                    <path d="M8 12h4M8 16h7" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
                                                </svg>
                                                Rendez-vous
                                            </span>
                                            <span class="opacity-70">→</span>
                                        </a>
                                    <?php endif; ?>

                                    
                                    <?php if(\Illuminate\Support\Facades\Route::has('parent.messages.index')): ?>
                                        <a href="<?php echo e(route('parent.messages.index')); ?>"
                                           class="<?php echo e($item); ?> <?php echo e(request()->routeIs('parent.messages*') ? $active : $idle); ?>">
                                            <span class="flex items-center gap-2">
                                                <svg class="h-5 w-5 opacity-90" viewBox="0 0 24 24" fill="none">
                                                    <path d="M4 6h16v10H7l-3 3V6z" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                                </svg>
                                                Messagerie
                                            </span>
                                            <span class="opacity-70">→</span>
                                        </a>
                                    <?php endif; ?>
                                </div>

                                
                                <div class="mt-5 rounded-[22px] border border-black/5 bg-white/80 p-4">
                                    <div class="text-xs font-semibold uppercase tracking-wider text-slate-700">Astuce</div>
                                    <div class="mt-1 text-sm font-semibold text-slate-900">Téléchargements sécurisés</div>
                                    <p class="mt-1 text-xs text-slate-700 leading-relaxed">
                                        Vous voyez uniquement les cours/devoirs liés aux classes de vos enfants.
                                    </p>
                                </div>

                            </div>
                        </div>
                    </aside>

                    
                    <main class="w-full min-w-0 app-animate-fade">
                        <div class="mb-6">
                            <?php if (isset($component)) { $__componentOriginal86608fa5db498f2bb78deb1cf26d5563 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal86608fa5db498f2bb78deb1cf26d5563 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.announcements-panel','data' => ['title' => 'Actualités parents','lead' => 'Les alertes qui concernent directement vos enfants','badge' => 'Parents','accent' => 'from-amber-500 to-pink-500','announcements' => $parentAnnouncements]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('announcements-panel'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => 'Actualités parents','lead' => 'Les alertes qui concernent directement vos enfants','badge' => 'Parents','accent' => 'from-amber-500 to-pink-500','announcements' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($parentAnnouncements)]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal86608fa5db498f2bb78deb1cf26d5563)): ?>
<?php $attributes = $__attributesOriginal86608fa5db498f2bb78deb1cf26d5563; ?>
<?php unset($__attributesOriginal86608fa5db498f2bb78deb1cf26d5563); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal86608fa5db498f2bb78deb1cf26d5563)): ?>
<?php $component = $__componentOriginal86608fa5db498f2bb78deb1cf26d5563; ?>
<?php unset($__componentOriginal86608fa5db498f2bb78deb1cf26d5563); ?>
<?php endif; ?>
                        </div>

                        <?php echo e($slot); ?>

                    </main>

                </div>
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

<script>
    (function () {
        const sidebar = document.getElementById('sidebar');
        const overlay = document.getElementById('sidebarOverlay');
        const openBtn = document.getElementById('openSidebar');
        const closeBtn = document.getElementById('closeSidebar');

        const open = () => {
            sidebar.classList.remove('-translate-x-full');
            overlay.classList.remove('hidden');
        };
        const close = () => {
            sidebar.classList.add('-translate-x-full');
            overlay.classList.add('hidden');
        };

        openBtn?.addEventListener('click', open);
        closeBtn?.addEventListener('click', close);
        overlay?.addEventListener('click', close);

        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape') close();
        });
    })();
</script>
</body>
</html>
<?php /**PATH C:\xampp\htdocs\schoolapp\resources\views\components\parent-layout.blade.php ENDPATH**/ ?>