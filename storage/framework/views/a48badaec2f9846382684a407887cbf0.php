<?php if (isset($component)) { $__componentOriginald78af2337813c4282340f200bfe4135c = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginald78af2337813c4282340f200bfe4135c = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.super-layout','data' => ['title' => 'Super Admin']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('super-layout'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => 'Super Admin']); ?>
    <div class="flex items-start justify-between gap-4">
        <div>
            <h1 class="text-2xl font-semibold tracking-tight text-slate-900">Schools</h1>
            <p class="mt-1 text-sm text-slate-500">تقدر تزيد مدارس جدد وتراقب عدد المستخدمين.</p>
        </div>

        <a href="<?php echo e(route('super.schools.create')); ?>"
           class="rounded-2xl bg-black text-white px-5 py-2.5 text-sm font-semibold hover:bg-slate-900">
            + Nouvelle école
        </a>
    </div>

    <?php if(session('success')): ?>
        <div class="mt-6 rounded-3xl border border-emerald-200 bg-emerald-50 p-4 text-emerald-900">
            <?php echo e(session('success')); ?>

        </div>
    <?php endif; ?>

    <div class="mt-6 grid grid-cols-1 md:grid-cols-2 gap-4">
        <?php $__currentLoopData = $schools; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $s): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <div class="rounded-[28px] border border-black/5 bg-white p-5 shadow-[0_18px_45px_-30px_rgba(0,0,0,.25)]">
                <div class="flex items-start justify-between gap-4">
                    <div>
                        <div class="text-sm font-semibold text-slate-900"><?php echo e($s->name); ?></div>
                        <div class="mt-1 text-xs text-slate-500">
                            Slug: <span class="font-semibold text-slate-900"><?php echo e($s->slug); ?></span>
                        </div>
                        <div class="mt-2 text-xs text-slate-500">
                            Utilisateurs: <span class="font-semibold text-slate-900"><?php echo e($s->users_count); ?></span>
                        </div>

                        <div class="mt-3">
                            <?php if($s->is_active): ?>
                                <span class="inline-flex items-center rounded-full border border-emerald-200 bg-emerald-50 px-3 py-1 text-xs font-semibold text-emerald-800">
                                    Active
                                </span>
                            <?php else: ?>
                                <span class="inline-flex items-center rounded-full border border-rose-200 bg-rose-50 px-3 py-1 text-xs font-semibold text-rose-800">
                                    Inactive
                                </span>
                            <?php endif; ?>
                        </div>
                    </div>

                    <div class="flex flex-col items-end gap-2">
                        <span class="inline-flex items-center rounded-full border border-black/10 bg-white px-3 py-1 text-xs font-semibold text-slate-700">
                            ID: <?php echo e($s->id); ?>

                        </span>

                        <div class="flex items-center gap-2">
                            <a href="<?php echo e(route('super.schools.edit', $s)); ?>"
                               class="rounded-xl border border-black/10 bg-white px-3 py-2 text-xs font-semibold text-slate-800 hover:bg-slate-50">
                                Modifier
                            </a>

                            <form method="POST" action="<?php echo e(route('super.schools.destroy', $s)); ?>"
                                  onsubmit="return confirm('⚠️ Suppression définitive. Tout ce qui est lié à cette école sera supprimé (élèves, classes, cours, devoirs...). Continuer ?')">
                                <?php echo csrf_field(); ?>
                                <?php echo method_field('DELETE'); ?>
                                <button type="submit"
                                        class="rounded-xl border border-rose-200 bg-rose-50 px-3 py-2 text-xs font-semibold text-rose-700 hover:bg-rose-100">
                                    Supprimer
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </div>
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
<?php /**PATH C:\xampp\htdocs\schoolapp\resources\views/super/dashboard.blade.php ENDPATH**/ ?>