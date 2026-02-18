<?php if (isset($component)) { $__componentOriginal92475441c40768bbc1a643da1d2da6b5 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal92475441c40768bbc1a643da1d2da6b5 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.director-layout','data' => ['title' => 'Nouvelle décision – Conseil de classe']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('director-layout'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => 'Nouvelle décision – Conseil de classe']); ?>
    <div class="flex items-center justify-between gap-3">
        <div>
            <h1 class="text-2xl font-semibold tracking-tight text-slate-900">Nouvelle décision</h1>
            <p class="mt-1 text-sm text-slate-500">Ajoutez une décision de conseil de classe.</p>
        </div>
        <a href="<?php echo e(route('director.councils.index')); ?>" class="text-sm font-semibold text-slate-700 hover:underline">← Retour</a>
    </div>

    <?php if($errors->any()): ?>
        <div class="mt-6 rounded-3xl border border-red-200 bg-red-50 p-4 text-red-900">
            <ul class="list-disc ml-5">
                <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $e): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><li><?php echo e($e); ?></li><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </ul>
        </div>
    <?php endif; ?>

    <form method="POST" action="<?php echo e(route('director.councils.store')); ?>"
          class="mt-8 rounded-[28px] border border-black/10 bg-white/80 p-6 shadow-sm space-y-5">
        <?php echo csrf_field(); ?>

        <div class="grid grid-cols-1 gap-4 md:grid-cols-3">
            <div class="md:col-span-2">
                <label class="block text-sm font-semibold mb-1">Classe</label>
                <select name="classroom_id" class="w-full rounded-2xl border border-black/10 bg-white px-4 py-2.5" required>
                    <option value="">Choisir…</option>
                    <?php $__currentLoopData = ($classrooms ?? []); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $c): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option value="<?php echo e($c->id); ?>" <?php if(old('classroom_id')==(string)$c->id): echo 'selected'; endif; ?>>
                            <?php echo e($c->name ?? ('Classe #' . $c->id)); ?>

                        </option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </select>
            </div>

            <div>
                <label class="block text-sm font-semibold mb-1">Date</label>
                <input type="date" name="held_at" value="<?php echo e(old('held_at', now()->toDateString())); ?>"
                       class="w-full rounded-2xl border border-black/10 bg-white px-4 py-2.5" required />
            </div>
        </div>

        <div>
            <label class="block text-sm font-semibold mb-1">Période</label>
            <input name="period" value="<?php echo e(old('period')); ?>"
                   class="w-full rounded-2xl border border-black/10 bg-white px-4 py-2.5"
                   placeholder="Ex: 1er trimestre 2025/2026" required />
        </div>

        <div>
            <label class="block text-sm font-semibold mb-1">Décision / Recommandation</label>
            <textarea name="decision" rows="5"
                      class="w-full rounded-2xl border border-black/10 bg-white px-4 py-3"
                      placeholder="Écrivez ici les décisions (soutien, orientation, suivi…)" required><?php echo e(old('decision')); ?></textarea>
        </div>

        <div class="flex items-center justify-end gap-3 pt-2">
            <a href="<?php echo e(route('director.councils.index')); ?>"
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
<?php if (isset($__attributesOriginal92475441c40768bbc1a643da1d2da6b5)): ?>
<?php $attributes = $__attributesOriginal92475441c40768bbc1a643da1d2da6b5; ?>
<?php unset($__attributesOriginal92475441c40768bbc1a643da1d2da6b5); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal92475441c40768bbc1a643da1d2da6b5)): ?>
<?php $component = $__componentOriginal92475441c40768bbc1a643da1d2da6b5; ?>
<?php unset($__componentOriginal92475441c40768bbc1a643da1d2da6b5); ?>
<?php endif; ?>
<?php /**PATH C:\xampp\htdocs\schoolapp\resources\views\director\councils\create.blade.php ENDPATH**/ ?>