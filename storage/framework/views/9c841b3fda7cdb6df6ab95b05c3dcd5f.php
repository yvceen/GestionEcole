<?php if (isset($component)) { $__componentOriginale0f1cdd055772eb1d4a99981c240763e = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginale0f1cdd055772eb1d4a99981c240763e = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.admin-layout','data' => ['title' => 'Nouveau message']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('admin-layout'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => 'Nouveau message']); ?>
    <div class="max-w-6xl mx-auto">
        <div class="flex items-center justify-between mb-6">
            <div>
                <h1 class="text-2xl font-semibold text-slate-900">Nouveau message</h1>
                <p class="text-sm text-slate-600">Envoyez un message à une classe ou à des utilisateurs.</p>
            </div>
            <a href="<?php echo e(route('admin.messages.index')); ?>"
               class="inline-flex items-center gap-2 rounded-xl border border-slate-200 bg-white px-4 py-2 text-sm font-semibold text-slate-700 hover:bg-slate-50">
                ← Retour
            </a>
        </div>

        <?php if($errors->any()): ?>
            <div class="mb-5 rounded-2xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-800">
                <div class="font-semibold mb-1">Erreurs</div>
                <ul class="list-disc pl-5">
                    <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $e): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <li><?php echo e($e); ?></li>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </ul>
            </div>
        <?php endif; ?>

        <form method="POST" action="<?php echo e(route('admin.messages.store')); ?>" class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <?php echo csrf_field(); ?>

            <div class="lg:col-span-2 rounded-2xl border border-slate-200 bg-white p-5">
                <label class="block text-sm font-semibold text-slate-800">Sujet</label>
                <input name="subject" value="<?php echo e(old('subject')); ?>"
                       class="mt-2 w-full rounded-xl border border-slate-200 bg-white px-4 py-3 text-sm outline-none focus:ring-2 focus:ring-slate-900/10"
                       placeholder="Ex: Réunion, Rappel, Informations..." />

                <label class="block text-sm font-semibold text-slate-800 mt-5">Message</label>
                <textarea name="body" rows="11"
                          class="mt-2 w-full rounded-xl border border-slate-200 bg-white px-4 py-3 text-sm outline-none focus:ring-2 focus:ring-slate-900/10"
                          placeholder="Écrivez votre message..."><?php echo e(old('body')); ?></textarea>

                <div class="mt-5 flex items-center gap-2">
                    <button type="submit"
                            class="inline-flex items-center justify-center rounded-xl bg-slate-900 px-5 py-3 text-sm font-semibold text-white hover:bg-black">
                        Envoyer
                    </button>
                    <a href="<?php echo e(route('admin.messages.index', ['folder' => 'sent'])); ?>"
                       class="inline-flex items-center justify-center rounded-xl border border-slate-200 bg-white px-5 py-3 text-sm font-semibold text-slate-700 hover:bg-slate-50">
                        Voir les envoyés
                    </a>
                </div>
            </div>

            <div class="rounded-2xl border border-slate-200 bg-white p-5">
                <div class="text-sm font-semibold text-slate-900">Destinataires</div>
                <div class="text-xs text-slate-500">Choisissez une option.</div>

                <div class="mt-4 rounded-xl border border-slate-200 bg-slate-50 p-4">
                    <div class="text-xs font-semibold text-slate-700 uppercase tracking-wide">Option 1</div>
                    <div class="mt-2 text-sm font-semibold text-slate-900">Envoyer à une classe</div>
                    <select name="classroom_id"
                            class="mt-3 w-full rounded-xl border border-slate-200 bg-white px-3 py-2 text-sm">
                        <option value="">— Choisir une classe —</option>
                        <?php $__currentLoopData = ($classrooms ?? collect()); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $c): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <option value="<?php echo e($c->id); ?>" <?php if((string)old('classroom_id') === (string)$c->id): echo 'selected'; endif; ?>>
                                <?php echo e($c->name ?? ('Classe #'.$c->id)); ?>

                            </option>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </select>
                    <p class="mt-2 text-xs text-slate-500">Si vous sélectionnez une classe, ne choisissez pas d’utilisateurs.</p>
                </div>

                <div class="my-4 text-center text-xs text-slate-500">OU</div>

                <div class="rounded-xl border border-slate-200 bg-slate-50 p-4">
                    <div class="text-xs font-semibold text-slate-700 uppercase tracking-wide">Option 2</div>
                    <div class="mt-2 text-sm font-semibold text-slate-900">Choisir des utilisateurs</div>

                    <div class="mt-3">
                        <div class="text-xs font-semibold text-slate-600 mb-2">Parents</div>
                        <select name="parent_ids[]" multiple
                                class="w-full rounded-xl border border-slate-200 bg-white px-3 py-2 text-sm h-32">
                            <?php $__currentLoopData = ($parents ?? collect()); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $p): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <option value="<?php echo e($p->id); ?>" <?php if(in_array($p->id, old('parent_ids', []))): echo 'selected'; endif; ?>>
                                    <?php echo e($p->name ?? ('Parent #'.$p->id)); ?>

                                </option>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </select>
                    </div>

                    <div class="mt-4">
                        <div class="text-xs font-semibold text-slate-600 mb-2">Enseignants</div>
                        <select name="teacher_ids[]" multiple
                                class="w-full rounded-xl border border-slate-200 bg-white px-3 py-2 text-sm h-32">
                            <?php $__currentLoopData = ($teachers ?? collect()); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $t): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <option value="<?php echo e($t->id); ?>" <?php if(in_array($t->id, old('teacher_ids', []))): echo 'selected'; endif; ?>>
                                    <?php echo e($t->name ?? ('Enseignant #'.$t->id)); ?>

                                </option>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </select>
                    </div>

                    <p class="mt-3 text-xs text-slate-500">
                        Vous pouvez sélectionner plusieurs destinataires.
                    </p>
                </div>
            </div>
        </form>
    </div>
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
<?php /**PATH C:\xampp\htdocs\schoolapp\resources\views/admin/messages/create.blade.php ENDPATH**/ ?>