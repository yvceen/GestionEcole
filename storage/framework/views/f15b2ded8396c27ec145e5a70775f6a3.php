
<?php if (isset($component)) { $__componentOriginal8223be57448bff561e5e3ef4cfcc63fb = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal8223be57448bff561e5e3ef4cfcc63fb = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.teacher-layout','data' => ['title' => 'Ajouter un cours']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('teacher-layout'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => 'Ajouter un cours']); ?>
     <?php $__env->slot('header', null, []); ?> Ajouter un cours <?php $__env->endSlot(); ?>

    <div class="max-w-4xl mx-auto px-4 sm:px-6 py-6">
        <div class="flex flex-col gap-2 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <h1 class="text-2xl sm:text-3xl font-semibold tracking-tight text-slate-900">Ajouter un cours</h1>
                <p class="mt-1 text-sm text-slate-500">
                    Un bon cours = titre clair + description courte + fichiers bien nommés.
                </p>
            </div>

            <?php if(\Illuminate\Support\Facades\Route::has('teacher.courses.index')): ?>
                <a href="<?php echo e(route('teacher.courses.index')); ?>"
                   class="rounded-2xl border border-black/10 bg-white px-5 py-2.5 text-sm font-semibold text-slate-800 hover:bg-slate-50">
                    ← Retour
                </a>
            <?php endif; ?>
        </div>

        <div class="mt-6 grid grid-cols-1 lg:grid-cols-3 gap-4">
            
            <div class="lg:col-span-2 rounded-[28px] border border-black/10 bg-white/80 backdrop-blur-xl p-6 shadow-sm">
                <form class="space-y-4" method="POST" action="<?php echo e(route('teacher.courses.store')); ?>" enctype="multipart/form-data">
                    <?php echo csrf_field(); ?>

                    <div>
                        <label class="block text-xs font-semibold text-slate-600 mb-1">Classe</label>
                        <select name="classroom_id" class="w-full rounded-2xl border border-black/10 bg-white px-4 py-2.5 text-sm">
                            <?php $__currentLoopData = $classrooms; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $cl): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <option value="<?php echo e($cl->id); ?>" <?php if((string)old('classroom_id') === (string)$cl->id): echo 'selected'; endif; ?>>
                                    <?php echo e($cl->name); ?> <?php if($cl->level?->name): ?> — <?php echo e($cl->level->name); ?> <?php endif; ?>
                                </option>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </select>
                        <?php $__errorArgs = ['classroom_id'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                            <div class="text-sm text-rose-600 mt-1"><?php echo e($message); ?></div>
                        <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-slate-600 mb-1">Titre</label>
                        <input
                            name="title"
                            value="<?php echo e(old('title')); ?>"
                            placeholder="Ex : Chapitre 1 — Les fractions"
                            class="w-full rounded-2xl border border-black/10 bg-white px-4 py-2.5 text-sm"
                        />
                        <?php $__errorArgs = ['title'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                            <div class="text-sm text-rose-600 mt-1"><?php echo e($message); ?></div>
                        <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-slate-600 mb-1">Description (recommandée)</label>
                        <textarea
                            name="description"
                            rows="5"
                            placeholder="Objectifs, résumé, consignes, liens…"
                            class="w-full rounded-2xl border border-black/10 bg-white px-4 py-2.5 text-sm"
                        ><?php echo e(old('description')); ?></textarea>
                        <?php $__errorArgs = ['description'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                            <div class="text-sm text-rose-600 mt-1"><?php echo e($message); ?></div>
                        <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                        <div class="mt-1 text-xs text-slate-500">
                            Conseil : 3–5 lignes max, puis détail dans le PDF si besoin.
                        </div>
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-slate-600 mb-1">Fichiers (multi)</label>

                        <div class="rounded-[22px] border border-dashed border-black/20 bg-slate-50 p-5">
                            <input
                                type="file"
                                name="files[]"
                                multiple
                                class="block w-full text-sm text-slate-700
                                       file:mr-4 file:rounded-xl file:border-0
                                       file:bg-slate-900 file:px-4 file:py-2
                                       file:text-sm file:font-semibold file:text-white
                                       hover:file:bg-black"
                            />
                            <div class="mt-2 text-xs text-slate-500">
                                PDF, images, docs… <span class="font-semibold text-slate-700">10MB max</span> par fichier.
                            </div>
                        </div>

                        <?php $__errorArgs = ['files.*'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                            <div class="text-sm text-rose-600 mt-2"><?php echo e($message); ?></div>
                        <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                    </div>

                    <div class="pt-2 flex flex-col sm:flex-row gap-2">
                        <button class="rounded-2xl bg-slate-900 px-6 py-2.5 text-sm font-semibold text-white hover:bg-black">
                            Publier
                        </button>

                        <?php if(\Illuminate\Support\Facades\Route::has('teacher.courses.index')): ?>
                            <a href="<?php echo e(route('teacher.courses.index')); ?>"
                               class="rounded-2xl border border-black/10 bg-white px-6 py-2.5 text-sm font-semibold text-slate-800 hover:bg-slate-50">
                                Annuler
                            </a>
                        <?php endif; ?>
                    </div>
                </form>
            </div>

            
            <div class="rounded-[28px] border border-black/10 bg-white/70 backdrop-blur-xl p-6 shadow-sm">
                <div class="text-sm font-semibold text-slate-900">Bonnes pratiques</div>
                <div class="mt-1 text-xs text-slate-500">Pour gagner du temps et aider les parents.</div>

                <div class="mt-4 space-y-3 text-sm text-slate-700">
                    <div class="rounded-2xl border border-black/5 bg-white/60 p-4">
                        <div class="font-semibold text-slate-900">1) Titre précis</div>
                        <div class="mt-1 text-xs text-slate-500">Chapitre + thème + classe.</div>
                    </div>

                    <div class="rounded-2xl border border-black/5 bg-white/60 p-4">
                        <div class="font-semibold text-slate-900">2) Description courte</div>
                        <div class="mt-1 text-xs text-slate-500">Objectif + consigne principale.</div>
                    </div>

                    <div class="rounded-2xl border border-black/5 bg-white/60 p-4">
                        <div class="font-semibold text-slate-900">3) Fichiers bien nommés</div>
                        <div class="mt-1 text-xs text-slate-500">Ex : “Maths_Fractions_2AC.pdf”.</div>
                    </div>
                </div>

                <div class="mt-4 text-xs text-slate-500">
                    Les parents voient automatiquement les cours publiés pour la classe.
                </div>
            </div>
        </div>
    </div>
 <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal8223be57448bff561e5e3ef4cfcc63fb)): ?>
<?php $attributes = $__attributesOriginal8223be57448bff561e5e3ef4cfcc63fb; ?>
<?php unset($__attributesOriginal8223be57448bff561e5e3ef4cfcc63fb); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal8223be57448bff561e5e3ef4cfcc63fb)): ?>
<?php $component = $__componentOriginal8223be57448bff561e5e3ef4cfcc63fb; ?>
<?php unset($__componentOriginal8223be57448bff561e5e3ef4cfcc63fb); ?>
<?php endif; ?>
<?php /**PATH C:\xampp\htdocs\schoolapp\resources\views/teacher/courses/create.blade.php ENDPATH**/ ?>