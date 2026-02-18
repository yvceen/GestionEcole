<?php if (isset($component)) { $__componentOriginale0f1cdd055772eb1d4a99981c240763e = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginale0f1cdd055772eb1d4a99981c240763e = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.admin-layout','data' => ['title' => 'Modifier utilisateur']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('admin-layout'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => 'Modifier utilisateur']); ?>
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-semibold tracking-tight text-slate-900">Modifier utilisateur</h1>
            <p class="mt-1 text-sm text-slate-500">Changer nom, e-mail, rôle, ou mot de passe.</p>
        </div>
        <a href="<?php echo e(route('admin.users.index')); ?>" class="text-sm font-semibold text-slate-700 hover:underline">← Retour</a>
    </div>

    <?php if($errors->any()): ?>
        <div class="mt-6 rounded-3xl border border-red-200 bg-red-50 p-4 text-red-900">
            <ul class="list-disc ml-5">
                <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $e): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><li><?php echo e($e); ?></li><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </ul>
        </div>
    <?php endif; ?>

    <form method="POST" action="<?php echo e(route('admin.users.update', $user)); ?>"
          class="mt-8 rounded-[28px] border border-black/10 bg-white/80 p-6 shadow-sm space-y-5">
        <?php echo csrf_field(); ?>
        <?php echo method_field('PUT'); ?>

        <div>
            <label class="block text-sm font-semibold mb-1">Nom</label>
            <input name="name" value="<?php echo e(old('name', $user->name)); ?>"
                   class="w-full rounded-2xl border border-black/10 bg-white px-4 py-2.5" required />
        </div>

        <div>
            <label class="block text-sm font-semibold mb-1">E-mail</label>
            <input name="email" type="email" value="<?php echo e(old('email', $user->email)); ?>"
                   class="w-full rounded-2xl border border-black/10 bg-white px-4 py-2.5" required />
        </div>

        <div>
            <label class="block text-sm font-semibold mb-1">Téléphone (optionnel)</label>
            <input name="phone" value="<?php echo e(old('phone', $user->phone)); ?>"
                   class="w-full rounded-2xl border border-black/10 bg-white px-4 py-2.5"
                   placeholder="+212..." />
        </div>

        <div>
            <label class="block text-sm font-semibold mb-1">Rôle</label>
            <select name="role" class="w-full rounded-2xl border border-black/10 bg-white px-4 py-2.5" required>
                <option value="admin" <?php if(old('role', $user->role) === 'admin'): echo 'selected'; endif; ?>>Admin</option>
                <option value="director" <?php if(old('role', $user->role) === 'director'): echo 'selected'; endif; ?>>Directeur</option>
                <option value="teacher" <?php if(old('role', $user->role) === 'teacher'): echo 'selected'; endif; ?>>Enseignant</option>
                <option value="parent" <?php if(old('role', $user->role) === 'parent'): echo 'selected'; endif; ?>>Parent</option>
                <option value="chauffeur" <?php if(old('role', $user->role) === 'chauffeur'): echo 'selected'; endif; ?>>Chauffeur</option>
            </select>
            <p class="mt-1 text-xs text-slate-500">Le directeur est limité aux fonctionnalités pédagogiques.</p>
        </div>

        <div>
            <label class="block text-sm font-semibold mb-1">Nouveau mot de passe (optionnel)</label>
            <input name="password" type="password"
                   class="w-full rounded-2xl border border-black/10 bg-white px-4 py-2.5"
                   placeholder="Laisser vide pour ne pas changer" />
            <p class="mt-1 text-xs text-slate-500">Min. 8 caractères.</p>
        </div>

        <div class="flex items-center justify-end gap-3 pt-2">
            <a href="<?php echo e(route('admin.users.index')); ?>"
               class="rounded-2xl border border-black/10 bg-white px-5 py-2.5 text-sm font-semibold hover:bg-slate-50">
                Annuler
            </a>
            <button class="rounded-2xl bg-black px-5 py-2.5 text-sm font-semibold text-white hover:bg-slate-900">
                Enregistrer
            </button>
        </div>
    </form>
 <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginale0f1cdd055772eb1d4a99981c240763e)): ?>
<?php $attributes = $__attributesOriginale0f1cdd055772eb1d4a99981c240763e; ?>
<?php unset($__attributesOriginale0f1cdd055772eb1d4a99981c240763e); ?>
<?php endif; ?>
<?php if (isset($__componentOriginale0f1cdd055772eb1d4a99981c240763e)): ?>
<?php $component = $__componentOriginale0f1cdd055772eb1d4a99981c240763e; ?>
<?php unset($__componentOriginale0f1cdd055772eb1d4a99981c240763e); ?>
<?php endif; ?>
<?php /**PATH C:\xampp\htdocs\schoolapp\resources\views\admin\users\edit.blade.php ENDPATH**/ ?>