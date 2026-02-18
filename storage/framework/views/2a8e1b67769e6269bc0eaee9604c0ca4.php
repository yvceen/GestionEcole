<?php if (isset($component)) { $__componentOriginal7801cb3edc18a8c0615a581fd0d7adad = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal7801cb3edc18a8c0615a581fd0d7adad = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.parent-layout','data' => ['title' => 'Demander un rendez-vous']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('parent-layout'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => 'Demander un rendez-vous']); ?>
    <div class="max-w-3xl mx-auto px-4 sm:px-6 py-6">
        <h1 class="text-2xl font-semibold text-slate-900">Demander un rendez-vous</h1>
        <p class="mt-1 text-sm text-slate-700">Envoyez une demande, l’administration confirmera.</p>

        <form method="POST" action="<?php echo e(route('parent.appointments.store')); ?>"
              class="mt-6 space-y-4 rounded-[28px] border border-black/10 bg-white/80 backdrop-blur-xl p-6 shadow-sm">
            <?php echo csrf_field(); ?>

            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">Titre</label>
                <input name="title" value="<?php echo e(old('title')); ?>"
                       placeholder="Ex: Rendez-vous pour suivi"
                       class="w-full rounded-2xl border border-black/10 bg-white px-4 py-2.5 text-sm text-slate-900 placeholder:text-slate-400 focus:outline-none focus:ring-2 focus:ring-slate-900/20">
                <?php $__errorArgs = ['title'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><div class="text-sm text-rose-600 mt-1"><?php echo e($message); ?></div><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
            </div>

            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">Date & heure</label>
                <input type="datetime-local" name="scheduled_at" value="<?php echo e(old('scheduled_at')); ?>"
                       class="w-full rounded-2xl border border-black/10 bg-white px-4 py-2.5 text-sm text-slate-900 focus:outline-none focus:ring-2 focus:ring-slate-900/20">
                <?php $__errorArgs = ['scheduled_at'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><div class="text-sm text-rose-600 mt-1"><?php echo e($message); ?></div><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
            </div>

            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">Téléphone (optionnel)</label>
                <input name="parent_phone" value="<?php echo e(old('parent_phone')); ?>"
                       placeholder="06 xx xx xx xx"
                       class="w-full rounded-2xl border border-black/10 bg-white px-4 py-2.5 text-sm text-slate-900 placeholder:text-slate-400 focus:outline-none focus:ring-2 focus:ring-slate-900/20">
            </div>

            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">Message (optionnel)</label>
                <textarea name="message" rows="4"
                          placeholder="Expliquez brièvement votre demande…"
                          class="w-full rounded-2xl border border-black/10 bg-white px-4 py-2.5 text-sm text-slate-900 placeholder:text-slate-400 focus:outline-none focus:ring-2 focus:ring-slate-900/20"><?php echo e(old('message')); ?></textarea>
            </div>

            <div class="flex items-center gap-2 pt-2">
                <button class="rounded-2xl bg-slate-900 px-6 py-2.5 text-sm font-semibold text-white hover:bg-black">
                    Envoyer
                </button>

                <a href="<?php echo e(route('parent.dashboard')); ?>"
                   class="rounded-2xl border border-black/10 bg-white px-6 py-2.5 text-sm font-semibold text-slate-800 hover:bg-slate-50">
                    Annuler
                </a>
            </div>
        </form>
    </div>
 <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal7801cb3edc18a8c0615a581fd0d7adad)): ?>
<?php $attributes = $__attributesOriginal7801cb3edc18a8c0615a581fd0d7adad; ?>
<?php unset($__attributesOriginal7801cb3edc18a8c0615a581fd0d7adad); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal7801cb3edc18a8c0615a581fd0d7adad)): ?>
<?php $component = $__componentOriginal7801cb3edc18a8c0615a581fd0d7adad; ?>
<?php unset($__componentOriginal7801cb3edc18a8c0615a581fd0d7adad); ?>
<?php endif; ?><?php /**PATH C:\xampp\htdocs\schoolapp\resources\views\parent\appointments\create.blade.php ENDPATH**/ ?>