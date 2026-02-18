<?php if (isset($component)) { $__componentOriginald78af2337813c4282340f200bfe4135c = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginald78af2337813c4282340f200bfe4135c = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.super-layout','data' => ['title' => 'Modifier école']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('super-layout'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => 'Modifier école']); ?>
    <div class="flex items-start justify-between gap-4">
        <div>
            <h1 class="text-2xl font-semibold tracking-tight text-slate-900">Modifier l’école</h1>
            <p class="mt-1 text-sm text-slate-500">تقدر تبدل الاسم/slug و تفعل/تعطل المدرسة.</p>
        </div>

        <a href="<?php echo e(route('super.dashboard')); ?>"
           class="rounded-2xl border border-black/10 bg-white px-5 py-2.5 text-sm font-semibold hover:bg-slate-50">
            ← Retour
        </a>
    </div>

    <?php if($errors->any()): ?>
        <div class="mt-6 rounded-3xl border border-rose-200 bg-rose-50 p-4 text-rose-900">
            <div class="font-semibold">Erreur :</div>
            <ul class="mt-2 list-disc pl-5 text-sm">
                <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $e): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <li><?php echo e($e); ?></li>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </ul>
        </div>
    <?php endif; ?>

    <?php
        $logoUrl = $school->logo_path
            ? \Illuminate\Support\Facades\Storage::url($school->logo_path)
            : asset('images/edulogo.jpg');
    ?>

    <form method="POST" action="<?php echo e(route('super.schools.update', $school)); ?>" enctype="multipart/form-data"
          class="mt-6 rounded-[28px] border border-black/5 bg-white p-6 shadow-[0_18px_45px_-30px_rgba(0,0,0,.25)]">
        <?php echo csrf_field(); ?>
        <?php echo method_field('PUT'); ?>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
                <label class="text-sm font-semibold text-slate-800">Nom de l’école</label>
                <input name="name" value="<?php echo e(old('name', $school->name)); ?>"
                       class="mt-2 w-full rounded-2xl border border-black/10 bg-white px-4 py-2.5 text-sm shadow-sm focus:outline-none focus:ring-2 focus:ring-black/10" />
            </div>

            <div>
                <label class="text-sm font-semibold text-slate-800">Slug</label>
                <input name="slug" value="<?php echo e(old('slug', $school->slug)); ?>"
                       class="mt-2 w-full rounded-2xl border border-black/10 bg-white px-4 py-2.5 text-sm shadow-sm focus:outline-none focus:ring-2 focus:ring-black/10" />
                <div class="mt-1 text-xs text-slate-500">Optionnel — sera transformé en slug.</div>
            </div>

            <div class="md:col-span-2">
                <label class="text-sm font-semibold text-slate-800">Logo</label>
                <div class="mt-2 flex flex-wrap items-center gap-4">
                    <div class="h-14 w-14 rounded-full overflow-hidden border border-black/10 bg-white shadow-sm">
                        <img src="<?php echo e($logoUrl); ?>" alt="Logo école" class="h-full w-full object-cover">
                    </div>
                    <input type="file" name="logo" accept="image/*"
                           class="flex-1 rounded-2xl border border-black/10 bg-white px-4 py-2.5 text-sm shadow-sm focus:outline-none focus:ring-2 focus:ring-black/10">
                </div>
                <div class="mt-1 text-xs text-slate-500">PNG/JPG — max 2MB.</div>
            </div>

            <div class="md:col-span-2 flex items-center justify-between rounded-2xl border border-black/5 bg-slate-50 px-4 py-3">
                <div>
                    <div class="text-sm font-semibold text-slate-900">État</div>
                    <div class="text-xs text-slate-500">Active = المدرسة خدامة / Inactive = موقوفة</div>
                </div>

                <label class="inline-flex items-center gap-2">
                    <input type="checkbox" name="is_active" value="1" <?php if(old('is_active', $school->is_active)): echo 'checked'; endif; ?>
                           class="h-5 w-5 rounded border-black/20">
                    <span class="text-sm font-semibold text-slate-800">Active</span>
                </label>
            </div>
        </div>

        <div class="mt-8 border-t border-black/5 pt-6">
            <div class="text-sm font-semibold text-slate-900">Admin de l’école (optionnel)</div>
            <div class="mt-1 text-xs text-slate-500">إلا بغيتي تبدل admin (إلا كاين).</div>

            <div class="mt-4 grid grid-cols-1 md:grid-cols-3 gap-4">
                <div>
                    <label class="text-sm font-semibold text-slate-800">Nom admin</label>
                    <input name="admin_name" value="<?php echo e(old('admin_name', $admin?->name)); ?>"
                           class="mt-2 w-full rounded-2xl border border-black/10 bg-white px-4 py-2.5 text-sm shadow-sm focus:outline-none focus:ring-2 focus:ring-black/10" />
                </div>

                <div>
                    <label class="text-sm font-semibold text-slate-800">Email admin</label>
                    <input name="admin_email" value="<?php echo e(old('admin_email', $admin?->email)); ?>"
                           class="mt-2 w-full rounded-2xl border border-black/10 bg-white px-4 py-2.5 text-sm shadow-sm focus:outline-none focus:ring-2 focus:ring-black/10" />
                </div>

                <div>
                    <label class="text-sm font-semibold text-slate-800">Nouveau mot de passe</label>
                    <input type="password" name="admin_password"
                           class="mt-2 w-full rounded-2xl border border-black/10 bg-white px-4 py-2.5 text-sm shadow-sm focus:outline-none focus:ring-2 focus:ring-black/10" />
                    <div class="mt-1 text-xs text-slate-500">خليه فارغ إلا ما بغيتيش تبدلو.</div>
                </div>
            </div>
        </div>

        <div class="mt-8 flex items-center justify-end gap-2">
            <a href="<?php echo e(route('super.dashboard')); ?>"
               class="rounded-2xl border border-black/10 bg-white px-5 py-2.5 text-sm font-semibold hover:bg-slate-50">
                Annuler
            </a>

            <button class="rounded-2xl bg-black text-white px-6 py-2.5 text-sm font-semibold hover:bg-slate-900">
                Enregistrer ✅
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
<?php /**PATH C:\xampp\htdocs\schoolapp\resources\views\super\schools\edit.blade.php ENDPATH**/ ?>