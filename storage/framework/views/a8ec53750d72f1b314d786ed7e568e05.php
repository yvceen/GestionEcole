
<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag;

$__newAttributes = [];
$__propNames = \Illuminate\View\ComponentAttributeBag::extractPropNames((['title' => 'Espace Enseignant']));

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

foreach (array_filter((['title' => 'Espace Enseignant']), 'is_string', ARRAY_FILTER_USE_KEY) as $__key => $__value) {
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
    $is    = fn($name) => str_starts_with($route, $name);

    $nav = [
        ['label' => 'Tableau de bord', 'route' => 'teacher.dashboard', 'active' => $route === 'teacher.dashboard'],

        // Existing
        ['label' => 'Cours', 'route' => 'teacher.courses.index', 'active' => $is('teacher.courses')],
    ];

    // ✅ New (only if routes exist)
    if (Route::has('teacher.grades.index')) {
        $nav[] = ['label' => 'Notes (saisie)', 'route' => 'teacher.grades.index', 'active' => $is('teacher.grades')];
    }
    if (Route::has('teacher.attendance.index')) {
        $nav[] = ['label' => 'Absences', 'route' => 'teacher.attendance.index', 'active' => $is('teacher.attendance')];
    }
    if (Route::has('teacher.assessments.index')) {
        $nav[] = ['label' => 'Évaluations / Examens', 'route' => 'teacher.assessments.index', 'active' => $is('teacher.assessments')];
    }

    // ✅ Messagerie (UI only, route optional)
    if (Route::has('teacher.messages.index')) {
        $nav[] = ['label' => 'Messagerie', 'route' => 'teacher.messages.index', 'active' => $is('teacher.messages')];
    } else {
        // fallback (doesn't break)
        // (we won't render a link if route missing, to avoid error)
    }

    $teacherAnnouncements = [
        [
            'title' => 'Maintenance messagerie',
            'text' => 'La messagerie sera mise à jour ce samedi à 20h. Planifiez vos envois avant 19h30 et vérifiez les accusés de lecture ensuite.',
            'timestamp' => 'Aujourd’hui 08h30',
            'tag' => 'Technique',
            'recipients' => ['Enseignants', 'Direction'],
            'notify' => true,
        ],
        [
            'title' => 'Réunion pédagogie',
            'text' => 'Une réunion sur les évaluations trimestrielles est prévue jeudi 20 février en salle polyvalente A.',
            'timestamp' => 'Demain 09h00',
            'tag' => 'Pédagogie',
            'recipients' => ['Enseignants'],
            'notify' => false,
        ],
    ];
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
        
        <header class="sticky top-0 z-40 border-b border-black/5 bg-white/70 backdrop-blur-xl">
            <div class="mx-auto max-w-[1500px] px-4 sm:px-6 lg:px-10">
                <div class="flex h-16 items-center justify-between">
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
                            <div class="text-sm font-semibold"><?php echo e($title); ?></div>
                            <div class="text-xs text-slate-500">
                                <span class="text-transparent bg-clip-text bg-gradient-to-r from-slate-900 via-indigo-600 to-emerald-600 shimmer">
                                    Cours • Notes • Absences
                                </span>
                            </div>
                        </div>
                    </div>

                    <div class="flex items-center gap-3">
                        <div class="hidden sm:block text-right">
                            <div class="text-sm font-semibold"><?php echo e($user?->name); ?></div>
                            <div class="text-xs text-slate-500 capitalize"><?php echo e($user?->role); ?></div>
                        </div>

                        <form method="POST" action="<?php echo e(route('logout')); ?>">
                            <?php echo csrf_field(); ?>
                            <button class="app-button-soft rounded-2xl bg-slate-900 px-4 py-2 text-sm font-semibold text-white hover:bg-black transition shadow-sm">
                                Déconnexion
                            </button>
                        </form>
                    </div>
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
                                    <span class="text-sm font-semibold"><?php echo e(strtoupper(substr($user?->name ?? 'T',0,1))); ?></span>
                                </div>
                                <div class="min-w-0">
                                    <div class="truncate text-sm font-semibold text-slate-900"><?php echo e($user?->name); ?></div>
                                    <div class="text-xs text-slate-500">Espace enseignant</div>
                                </div>
                            </div>

                            <div class="my-3 h-px bg-black/5"></div>

                            <?php
                                $item = "group flex items-center justify-between rounded-2xl px-3 py-2.5 text-sm font-semibold transition border";
                                $active = "bg-slate-900 text-white border-slate-900 shadow-[0_18px_45px_-30px_rgba(0,0,0,.55)]";
                                $idle   = "bg-white/70 text-slate-900 border-black/5 hover:bg-white hover:shadow-sm";
                            ?>

                            <nav class="space-y-2">
                                <?php $__currentLoopData = $nav; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $it): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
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
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

                            </nav>

                            <div class="mt-4 rounded-2xl border border-black/5 bg-white/60 p-4 text-xs text-slate-600">
                                Astuce : les notes/absences sont visibles par le directeur automatiquement.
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

                    <div class="mb-6">
                        <?php if (isset($component)) { $__componentOriginal86608fa5db498f2bb78deb1cf26d5563 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal86608fa5db498f2bb78deb1cf26d5563 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.announcements-panel','data' => ['title' => 'Actualités enseignants','lead' => 'Les annonces prioritaires de l’administration','badge' => 'Enseignants','accent' => 'from-indigo-500 to-cyan-500','announcements' => $teacherAnnouncements]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('announcements-panel'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => 'Actualités enseignants','lead' => 'Les annonces prioritaires de l’administration','badge' => 'Enseignants','accent' => 'from-indigo-500 to-cyan-500','announcements' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($teacherAnnouncements)]); ?>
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
<?php /**PATH C:\xampp\htdocs\schoolapp\resources\views/components/teacher-layout.blade.php ENDPATH**/ ?>