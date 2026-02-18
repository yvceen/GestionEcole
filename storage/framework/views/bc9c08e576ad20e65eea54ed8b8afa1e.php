<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag;

$__newAttributes = [];
$__propNames = \Illuminate\View\ComponentAttributeBag::extractPropNames((['title' => 'Super Admin']));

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

foreach (array_filter((['title' => 'Super Admin']), 'is_string', ARRAY_FILTER_USE_KEY) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
}

$__defined_vars = get_defined_vars();

foreach ($attributes->all() as $__key => $__value) {
    if (array_key_exists($__key, $__defined_vars)) unset($$__key);
}

unset($__defined_vars, $__key, $__value); ?>

<?php
    $user = auth()->user();
?>

<?php if (isset($component)) { $__componentOriginal9ac128a9029c0e4701924bd2d73d7f54 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal9ac128a9029c0e4701924bd2d73d7f54 = $attributes; } ?>
<?php $component = App\View\Components\AppLayout::resolve([] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('app-layout'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\App\View\Components\AppLayout::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
    <div class="min-h-screen bg-[#F5F5F7] text-slate-900">
        
        <div class="pointer-events-none fixed inset-0 -z-10">
            <div class="absolute -top-24 -left-24 h-96 w-96 rounded-full bg-white/60 blur-3xl"></div>
            <div class="absolute top-40 -right-24 h-[28rem] w-[28rem] rounded-full bg-white/60 blur-3xl"></div>
            <div class="absolute bottom-0 left-1/3 h-[30rem] w-[30rem] rounded-full bg-white/40 blur-3xl"></div>
        </div>

        
        <header class="sticky top-0 z-40">
            <div class="border-b border-black/5 bg-white/75 backdrop-blur-xl">
                <div class="mx-auto max-w-[1200px] px-4 sm:px-6 lg:px-8">
                    <div class="flex h-16 items-center justify-between">
                        <div class="flex items-center gap-3">
                            <div class="h-10 w-10 rounded-2xl bg-black text-white grid place-items-center shadow-sm shadow-black/10">
                                <span class="text-sm font-semibold">SA</span>
                            </div>
                            <div class="leading-tight">
                                <div class="text-sm font-semibold text-slate-900">SaaS Super Admin</div>
                                <div class="text-xs text-slate-500">Gestion des écoles</div>
                            </div>
                        </div>

                        <div class="flex items-center gap-3">
                            <div class="hidden sm:block text-right">
                                <div class="text-sm font-semibold text-slate-900"><?php echo e($user?->name); ?></div>
                                <div class="text-xs text-slate-500 capitalize"><?php echo e($user?->role); ?></div>
                            </div>

                            <?php if (isset($component)) { $__componentOriginaldf8083d4a852c446488d8d384bbc7cbe = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginaldf8083d4a852c446488d8d384bbc7cbe = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.dropdown','data' => ['align' => 'right','width' => '48']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('dropdown'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['align' => 'right','width' => '48']); ?>
                                 <?php $__env->slot('trigger', null, []); ?> 
                                    <button type="button"
                                        class="inline-flex items-center gap-2 rounded-2xl border border-black/5 bg-white px-3 py-2 text-sm shadow-[0_10px_25px_-18px_rgba(0,0,0,.35)] hover:shadow-[0_14px_32px_-20px_rgba(0,0,0,.45)] transition">
                                        <span class="h-9 w-9 rounded-2xl bg-slate-900 text-white grid place-items-center text-xs font-semibold">
                                            <?php echo e(strtoupper(substr($user?->name ?? 'S', 0, 1))); ?>

                                        </span>
                                        <span class="hidden sm:inline font-medium text-slate-800">Compte</span>
                                        <svg class="h-4 w-4 text-slate-600" viewBox="0 0 20 20" fill="currentColor">
                                            <path fill-rule="evenodd" d="M5.23 7.21a.75.75 0 011.06.02L10 10.94l3.71-3.71a.75.75 0 111.06 1.06l-4.24 4.25a.75.75 0 01-1.06 0L5.21 8.29a.75.75 0 01.02-1.08z" clip-rule="evenodd" />
                                        </svg>
                                    </button>
                                 <?php $__env->endSlot(); ?>

                                 <?php $__env->slot('content', null, []); ?> 
                                    <form method="POST" action="<?php echo e(route('logout')); ?>">
                                        <?php echo csrf_field(); ?>
                                        <?php if (isset($component)) { $__componentOriginal68cb1971a2b92c9735f83359058f7108 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal68cb1971a2b92c9735f83359058f7108 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.dropdown-link','data' => ['href' => route('logout'),'onclick' => 'event.preventDefault(); this.closest(\'form\').submit();']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('dropdown-link'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['href' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(route('logout')),'onclick' => 'event.preventDefault(); this.closest(\'form\').submit();']); ?>
                                            Déconnexion
                                         <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal68cb1971a2b92c9735f83359058f7108)): ?>
<?php $attributes = $__attributesOriginal68cb1971a2b92c9735f83359058f7108; ?>
<?php unset($__attributesOriginal68cb1971a2b92c9735f83359058f7108); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal68cb1971a2b92c9735f83359058f7108)): ?>
<?php $component = $__componentOriginal68cb1971a2b92c9735f83359058f7108; ?>
<?php unset($__componentOriginal68cb1971a2b92c9735f83359058f7108); ?>
<?php endif; ?>
                                    </form>
                                 <?php $__env->endSlot(); ?>
                             <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginaldf8083d4a852c446488d8d384bbc7cbe)): ?>
<?php $attributes = $__attributesOriginaldf8083d4a852c446488d8d384bbc7cbe; ?>
<?php unset($__attributesOriginaldf8083d4a852c446488d8d384bbc7cbe); ?>
<?php endif; ?>
<?php if (isset($__componentOriginaldf8083d4a852c446488d8d384bbc7cbe)): ?>
<?php $component = $__componentOriginaldf8083d4a852c446488d8d384bbc7cbe; ?>
<?php unset($__componentOriginaldf8083d4a852c446488d8d384bbc7cbe); ?>
<?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
        </header>

        <div class="mx-auto max-w-[1200px] px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-12 gap-6 py-8">
                <aside class="col-span-12 lg:col-span-3">
                    <div class="lg:sticky lg:top-24 space-y-4">
                        <div class="rounded-[28px] border border-black/5 bg-white p-5 shadow-[0_18px_45px_-30px_rgba(0,0,0,.45)]">
                            <div class="text-sm font-semibold text-slate-900"><?php echo e($title); ?></div>
                            <div class="mt-1 text-xs text-slate-500">Outils SaaS</div>

                            <?php
                                $linkBase = "mt-4 flex items-center justify-between rounded-2xl px-3 py-2.5 text-sm font-semibold transition";
                                $inactive = "text-slate-700 hover:bg-slate-900/5";
                                $active = "bg-black text-white shadow-sm";
                            ?>

                            <a href="<?php echo e(route('super.dashboard')); ?>"
                               class="<?php echo e($linkBase); ?> <?php echo e(request()->is('super/dashboard') ? $active : $inactive); ?>">
                                <span>Dashboard</span><span class="opacity-70">→</span>
                            </a>

                            <a href="<?php echo e(route('super.schools.create')); ?>"
                               class="<?php echo e($linkBase); ?> <?php echo e(request()->is('super/schools/create') ? $active : $inactive); ?>">
                                <span>Créer école</span><span class="opacity-70">→</span>
                            </a>
                        </div>
                    </div>
                </aside>

                <main class="col-span-12 lg:col-span-9">
                    <div class="rounded-[32px] border border-black/5 bg-white shadow-[0_22px_60px_-40px_rgba(0,0,0,.50)] overflow-hidden">
                        <div class="px-6 py-5 sm:px-8 sm:py-6 border-b border-black/5">
                            <div class="text-sm font-semibold text-slate-900"><?php echo e($header ?? ''); ?></div>
                        </div>
                        <div class="p-6 sm:p-8">
                            <?php echo e($slot); ?>

                        </div>
                    </div>
                </main>
            </div>
        </div>
    </div>
 <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal9ac128a9029c0e4701924bd2d73d7f54)): ?>
<?php $attributes = $__attributesOriginal9ac128a9029c0e4701924bd2d73d7f54; ?>
<?php unset($__attributesOriginal9ac128a9029c0e4701924bd2d73d7f54); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal9ac128a9029c0e4701924bd2d73d7f54)): ?>
<?php $component = $__componentOriginal9ac128a9029c0e4701924bd2d73d7f54; ?>
<?php unset($__componentOriginal9ac128a9029c0e4701924bd2d73d7f54); ?>
<?php endif; ?>
<?php /**PATH C:\xampp\htdocs\schoolapp\resources\views\components\super-layout.blade.php ENDPATH**/ ?>