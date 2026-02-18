<?php if (isset($component)) { $__componentOriginal7801cb3edc18a8c0615a581fd0d7adad = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal7801cb3edc18a8c0615a581fd0d7adad = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.parent-layout','data' => ['title' => 'Devoir']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('parent-layout'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => 'Devoir']); ?>
    <div class="flex flex-col gap-2 sm:flex-row sm:items-start sm:justify-between">
        <div>
            <div class="inline-flex items-center gap-2 rounded-full border border-black/5 bg-white/70 px-3 py-1.5 text-xs font-semibold text-slate-700 shadow-sm">
                <span class="h-2 w-2 rounded-full bg-emerald-500"></span>
                <?php echo e($homework->classroom?->name ?? '—'); ?> • <?php echo e($homework->classroom?->level?->name ?? '—'); ?>

            </div>

            <h1 class="mt-4 text-2xl font-semibold tracking-tight text-slate-900">
                <?php echo e($homework->title); ?>

            </h1>

            <div class="mt-2 text-sm text-slate-600">
                Deadline: <span class="font-semibold text-slate-900"><?php echo e($homework->due_at?->format('d/m/Y H:i') ?? '—'); ?></span>
            </div>
        </div>

        <div class="flex gap-2">
            <a href="<?php echo e(route('parent.homeworks.index')); ?>"
               class="inline-flex items-center justify-center rounded-2xl border border-black/5 bg-white/70 px-4 py-2 text-sm font-semibold text-slate-800 hover:bg-white transition">
                ← رجوع
            </a>
        </div>
    </div>

    <?php if(session('success')): ?>
        <div class="mt-6 rounded-3xl border border-emerald-200 bg-emerald-50 p-4 text-sm font-semibold text-emerald-800">
            <?php echo e(session('success')); ?>

        </div>
    <?php endif; ?>

    <div class="mt-6 grid grid-cols-1 lg:grid-cols-3 gap-4">
        
        <div class="lg:col-span-2 space-y-4">
            <div class="rounded-[30px] border border-black/5 bg-white/70 p-6 shadow-[0_22px_60px_-40px_rgba(0,0,0,.50)]">
                <div class="text-sm font-semibold text-slate-900">Description</div>
                <p class="mt-2 text-sm text-slate-600 whitespace-pre-line">
                    <?php echo e($homework->description ?? '—'); ?>

                </p>
            </div>

            <div class="rounded-[30px] border border-black/5 bg-white/70 p-6 shadow-[0_22px_60px_-40px_rgba(0,0,0,.50)]">
                <div class="flex items-center justify-between">
                    <div class="text-sm font-semibold text-slate-900">Fichiers du devoir</div>
                    <div class="text-xs text-slate-500"><?php echo e($homework->files->count()); ?> fichier(s)</div>
                </div>

                <?php if($homework->files->count()): ?>
                    <div class="mt-4 space-y-2">
                        <?php $__currentLoopData = $homework->files; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $f): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <a href="<?php echo e(asset('storage/'.$f->path)); ?>" target="_blank"
                               class="flex items-center justify-between rounded-2xl border border-slate-200/70 bg-white/60 px-4 py-2 text-sm font-semibold text-slate-800 hover:bg-white transition">
                                <span class="truncate"><?php echo e($f->original_name); ?></span>
                                <span class="text-xs text-slate-500">Télécharger</span>
                            </a>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </div>
                <?php else: ?>
                    <div class="mt-3 text-sm text-slate-600">Aucun fichier.</div>
                <?php endif; ?>
            </div>

            <div class="rounded-[30px] border border-black/5 bg-white/70 p-6 shadow-[0_22px_60px_-40px_rgba(0,0,0,.50)]">
                <div class="text-sm font-semibold text-slate-900">Mes submissions</div>

                <?php if($submissions->isEmpty()): ?>
                    <div class="mt-3 text-sm text-slate-600">Aucune submission envoyée pour le moment.</div>
                <?php else: ?>
                    <div class="mt-4 space-y-3">
                        <?php $__currentLoopData = $submissions; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $s): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <div class="rounded-3xl border border-slate-200/70 bg-white/60 p-4">
                                <div class="flex items-start justify-between gap-3">
                                    <div>
                                        <div class="text-sm font-semibold text-slate-900">
                                            <?php echo e($s->student?->full_name ?? 'Élève'); ?>

                                        </div>
                                        <div class="mt-1 text-xs text-slate-500">
                                            Envoyé: <?php echo e($s->submitted_at?->format('d/m/Y H:i') ?? $s->created_at->format('d/m/Y H:i')); ?>

                                        </div>
                                    </div>
                                </div>

                                <?php if($s->description): ?>
                                    <p class="mt-2 text-sm text-slate-600 whitespace-pre-line"><?php echo e($s->description); ?></p>
                                <?php endif; ?>

                                <?php if($s->files->count()): ?>
                                    <div class="mt-3 flex flex-wrap gap-2">
                                        <?php $__currentLoopData = $s->files; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $f): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                            <a href="<?php echo e(asset('storage/'.$f->path)); ?>" target="_blank"
                                               class="inline-flex items-center rounded-full border border-slate-200 bg-white px-3 py-1 text-xs font-semibold text-slate-800 hover:bg-slate-50 transition">
                                                <?php echo e($f->original_name); ?>

                                            </a>
                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                    </div>
                                <?php endif; ?>
                            </div>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </div>
                <?php endif; ?>
            </div>
        </div>

        
        <div class="lg:col-span-1">
            <form method="POST" action="<?php echo e(route('parent.homeworks.submit', $homework)); ?>" enctype="multipart/form-data"
                  class="rounded-[30px] border border-black/5 bg-white/70 p-6 shadow-[0_22px_60px_-40px_rgba(0,0,0,.50)]">
                <?php echo csrf_field(); ?>

                <div class="text-sm font-semibold text-slate-900">Envoyer une submission</div>
                <p class="mt-1 text-xs text-slate-500">اختار ولدك، كتب description، وحطّ fichiers/images.</p>

                <div class="mt-4">
                    <label class="text-xs font-semibold text-slate-700">Élève</label>
                    <select name="student_id" class="mt-1 w-full rounded-2xl border border-slate-200 bg-white/70 px-3 py-2 text-sm">
                        <?php $__currentLoopData = $children; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $c): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <option value="<?php echo e($c->id); ?>"><?php echo e($c->full_name); ?> — <?php echo e($c->classroom?->name ?? '—'); ?></option>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </select>
                    <?php $__errorArgs = ['student_id'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                        <div class="mt-1 text-xs font-semibold text-rose-600"><?php echo e($message); ?></div>
                    <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                </div>

                <div class="mt-4">
                    <label class="text-xs font-semibold text-slate-700">Description</label>
                    <textarea name="description" rows="5"
                              class="mt-1 w-full rounded-2xl border border-slate-200 bg-white/70 px-3 py-2 text-sm"
                              placeholder="ملاحظات / شرح..."></textarea>
                    <?php $__errorArgs = ['description'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                        <div class="mt-1 text-xs font-semibold text-rose-600"><?php echo e($message); ?></div>
                    <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                </div>

                <div class="mt-4">
                    <label class="text-xs font-semibold text-slate-700">Fichiers (max 10)</label>
                    <input type="file" name="files[]" multiple
                           class="mt-1 w-full rounded-2xl border border-slate-200 bg-white/70 px-3 py-2 text-sm" />
                    <?php $__errorArgs = ['files'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                        <div class="mt-1 text-xs font-semibold text-rose-600"><?php echo e($message); ?></div>
                    <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                    <?php $__errorArgs = ['files.*'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                        <div class="mt-1 text-xs font-semibold text-rose-600"><?php echo e($message); ?></div>
                    <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                </div>

                <button type="submit"
                        class="mt-5 w-full rounded-2xl bg-slate-900 px-4 py-2 text-sm font-semibold text-white shadow-sm hover:bg-black transition">
                    Envoyer ✅
                </button>
            </form>
        </div>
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
<?php endif; ?>
<?php /**PATH C:\xampp\htdocs\schoolapp\resources\views\parent\homeworks\show.blade.php ENDPATH**/ ?>