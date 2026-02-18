<?php if (isset($component)) { $__componentOriginald78af2337813c4282340f200bfe4135c = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginald78af2337813c4282340f200bfe4135c = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.super-layout','data' => ['title' => 'Nouvelle école']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('super-layout'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => 'Nouvelle école']); ?>
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-semibold tracking-tight text-slate-900">Créer une école</h1>
            <p class="mt-1 text-sm text-slate-500">غادي يتخلق School + Admin ديالها.</p>
        </div>

        <a href="<?php echo e(route('super.dashboard')); ?>" class="text-sm font-semibold text-slate-700 hover:underline">← Retour</a>
    </div>

    <?php if($errors->any()): ?>
        <div class="mt-6 rounded-3xl border border-red-200 bg-red-50 p-4 text-red-900">
            <ul class="list-disc ml-5">
                <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $e): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><li><?php echo e($e); ?></li><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </ul>
        </div>
    <?php endif; ?>

    <form method="POST" action="<?php echo e(route('super.schools.store')); ?>" enctype="multipart/form-data"
          class="mt-8 space-y-5 rounded-[28px] border border-black/10 bg-white/80 p-6 shadow-sm max-w-xl">
        <?php echo csrf_field(); ?>

        <div>
            <label class="block text-sm font-semibold mb-1">Nom école</label>
            <input name="school_name" value="<?php echo e(old('school_name')); ?>"
                   class="w-full rounded-2xl border border-black/10 bg-white px-4 py-2.5"
                   placeholder="Groupe Scolaire Marie Curie" required>
        </div>

        <div>
            <label class="block text-sm font-semibold mb-1">Slug</label>
            <input name="slug" value="<?php echo e(old('slug')); ?>"
                   class="w-full rounded-2xl border border-black/10 bg-white px-4 py-2.5"
                   placeholder="marie-curie" required>
            <p class="mt-2 text-xs text-slate-500">خاص يكون unique (بحال domain).</p>
        </div>

        <div>
            <label class="block text-sm font-semibold mb-1">Logo (optionnel)</label>
            <input type="file" name="logo" accept="image/*"
                   class="w-full rounded-2xl border border-black/10 bg-white px-4 py-2.5 text-sm">
            <p class="mt-2 text-xs text-slate-500">PNG/JPG — max 2MB.</p>
        </div>

        <hr class="my-2">

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
                <label class="block text-sm font-semibold mb-1">Nom admin</label>
                <input name="admin_name" value="<?php echo e(old('admin_name')); ?>"
                       class="w-full rounded-2xl border border-black/10 bg-white px-4 py-2.5" required>
            </div>

            <div>
                <label class="block text-sm font-semibold mb-1">Email admin</label>
                <input name="admin_email" value="<?php echo e(old('admin_email')); ?>"
                       class="w-full rounded-2xl border border-black/10 bg-white px-4 py-2.5" required>
            </div>
        </div>

        <div>
            <label class="block text-sm font-semibold mb-1">Mot de passe admin</label>
            <input name="admin_password" type="password"
                   class="w-full rounded-2xl border border-black/10 bg-white px-4 py-2.5" required>
        </div>

        <div class="flex items-center justify-end gap-3 pt-2">
            <a href="<?php echo e(route('super.dashboard')); ?>"
               class="rounded-2xl border border-black/10 bg-white px-5 py-2.5 text-sm font-semibold hover:bg-slate-50">
                Annuler
            </a>
            <button class="rounded-2xl bg-black text-white px-5 py-2.5 text-sm font-semibold hover:bg-slate-900">
                Créer école
            </button>
        </div>
    </form>
 <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginald78af2337813c4282340f200bfe4135c)): ?>
<?php $attributes = $__attributesOriginald78af2337813c4282340f200bfe4135c; ?>
<?php unset($__attributesOriginald78af2337813c4282340f200bfe4135c); ?>
<?php endif; ?>
<?php if (isset($__componentOriginald78af2337813c4282340f200bfe4135c)): ?>
<?php $component = $__componentOriginald78af2337813c4282340f200bfe4135c; ?>
<?php unset($__componentOriginald78af2337813c4282340f200bfe4135c); ?>
<?php endif; ?>
<?php /**PATH C:\xampp\htdocs\schoolapp\resources\views\super\schools\create.blade.php ENDPATH**/ ?>