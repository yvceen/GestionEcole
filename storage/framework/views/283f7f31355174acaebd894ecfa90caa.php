<?php if (isset($component)) { $__componentOriginal69dc84650370d1d4dc1b42d016d7226b = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal69dc84650370d1d4dc1b42d016d7226b = $attributes; } ?>
<?php $component = App\View\Components\GuestLayout::resolve([] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('guest-layout'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\App\View\Components\GuestLayout::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
    <div>
        <h1 class="text-2xl font-semibold tracking-tight text-slate-900">Login</h1>
        <p class="mt-1 text-sm text-slate-600">
            Connectez-vous pour accéder à votre espace.
        </p>
    </div>

    <?php if(session('status')): ?>
        <div class="mt-5 rounded-2xl border border-emerald-200 bg-emerald-50 p-3 text-sm text-emerald-900">
            <?php echo e(session('status')); ?>

        </div>
    <?php endif; ?>

    <?php if($errors->any()): ?>
        <div class="mt-5 rounded-2xl border border-red-200 bg-red-50 p-3 text-sm text-red-900">
            <ul class="list-disc ml-5">
                <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $e): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><li><?php echo e($e); ?></li><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </ul>
        </div>
    <?php endif; ?>

    <form method="POST" action="<?php echo e(route('login')); ?>" class="mt-6 space-y-4">
        <?php echo csrf_field(); ?>

        <div>
            <label class="block text-sm font-semibold text-slate-900 mb-2">Email</label>
            <input type="email" name="email" value="<?php echo e(old('email')); ?>" required autofocus
                   class="w-full rounded-2xl border-slate-200/70 bg-white/70 focus:border-slate-900 focus:ring-slate-900">
        </div>

        <div>
            <label class="block text-sm font-semibold text-slate-900 mb-2">Mot de passe</label>
            <input type="password" name="password" required
                   class="w-full rounded-2xl border-slate-200/70 bg-white/70 focus:border-slate-900 focus:ring-slate-900">
        </div>

        <div class="flex items-center justify-between">
            <label class="inline-flex items-center gap-2 text-sm text-slate-700">
                <input type="checkbox" name="remember" class="rounded border-slate-300 text-slate-900 focus:ring-slate-900">
                Se souvenir de moi
            </label>

            
        </div>

        <button type="submit"
                class="w-full rounded-2xl bg-black px-5 py-3 text-sm font-semibold text-white shadow-sm hover:bg-slate-900 transition">
            Login
        </button>
    </form>

    
    <div class="mt-6 rounded-[28px] border border-black/5 bg-white p-5 shadow-[0_18px_45px_-35px_rgba(0,0,0,.45)]">
        <div class="flex items-center justify-between gap-3">
            <div>
                <div class="text-xs uppercase tracking-wider text-slate-500">Contact</div>
                <div class="mt-1 text-sm font-semibold text-slate-900">Yassine Tourabi</div>
                <div class="mt-1 text-xs text-slate-600">yvceen@gmail.com • 0703977652</div>
            </div>
            <div class="h-11 w-11 rounded-2xl bg-slate-900/5 grid place-items-center font-semibold text-slate-900">
                YT
            </div>
        </div>
    </div>
 <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal69dc84650370d1d4dc1b42d016d7226b)): ?>
<?php $attributes = $__attributesOriginal69dc84650370d1d4dc1b42d016d7226b; ?>
<?php unset($__attributesOriginal69dc84650370d1d4dc1b42d016d7226b); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal69dc84650370d1d4dc1b42d016d7226b)): ?>
<?php $component = $__componentOriginal69dc84650370d1d4dc1b42d016d7226b; ?>
<?php unset($__componentOriginal69dc84650370d1d4dc1b42d016d7226b); ?>
<?php endif; ?>
<?php /**PATH C:\xampp\htdocs\schoolapp\resources\views/auth/login.blade.php ENDPATH**/ ?>