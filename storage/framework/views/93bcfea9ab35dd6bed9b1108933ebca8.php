<?php if (isset($component)) { $__componentOriginale0f1cdd055772eb1d4a99981c240763e = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginale0f1cdd055772eb1d4a99981c240763e = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.admin-layout','data' => ['title' => 'Élèves']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('admin-layout'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => 'Élèves']); ?>
    <div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
        <div>
            <h1 class="text-2xl font-semibold tracking-tight text-slate-900">Élèves</h1>
            <p class="mt-1 text-sm text-slate-500">Filtrer par classe • Rechercher • Modifier</p>
        </div>

        <div class="flex flex-col gap-2 sm:flex-row sm:items-center sm:gap-3">
            <form method="GET" action="<?php echo e(route('admin.students.index')); ?>" class="relative w-full sm:w-80">
                <?php if($classroomId): ?>
                    <input type="hidden" name="classroom" value="<?php echo e($classroomId); ?>">
                <?php endif; ?>

                <input id="q"
                       name="q"
                       value="<?php echo e($q ?? ''); ?>"
                       autocomplete="off"
                       placeholder="Search by name, email, or phone..."
                       class="w-full rounded-2xl border border-black/10 bg-white/80 px-4 py-2.5 pr-10 text-sm shadow-sm
                              focus:outline-none focus:ring-4 focus:ring-black/10" />

                <button type="submit"
                        class="absolute right-2 top-1/2 -translate-y-1/2 rounded-xl px-2 py-1 text-slate-500 hover:bg-slate-100">
                    🔎
                </button>

                <div id="suggestBox"
                     class="hidden absolute z-50 mt-2 w-full overflow-hidden rounded-2xl border border-black/10 bg-white shadow-lg">
                </div>
            </form>

            <a href="<?php echo e(route('admin.students.create')); ?>"
               class="inline-flex items-center justify-center gap-2 rounded-2xl bg-black px-5 py-2.5 text-sm font-semibold text-white shadow-sm hover:bg-slate-900 transition">
                + Nouvel élève
            </a>
        </div>
    </div>

    <?php if(session('success')): ?>
        <div class="mt-5 rounded-3xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-900 shadow-sm">
            <?php echo e(session('success')); ?>

        </div>
    <?php endif; ?>

    
    <div class="mt-6 rounded-[24px] border border-black/10 bg-white/70 p-4">
        <div class="flex flex-wrap gap-2">
            <a href="<?php echo e(route('admin.students.index', array_filter(['q' => $q]))); ?>"
               class="rounded-2xl px-4 py-2 text-sm font-semibold border border-black/10
                    <?php echo e(!$classroomId ? 'bg-black text-white' : 'bg-white hover:bg-slate-50 text-slate-800'); ?>">
                Toutes
            </a>

            <?php $__currentLoopData = $classrooms; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $c): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <a href="<?php echo e(route('admin.students.index', array_filter(['classroom' => $c->id, 'q' => $q]))); ?>"
                   class="rounded-2xl px-4 py-2 text-sm font-semibold border border-black/10
                        <?php echo e((string)$classroomId === (string)$c->id ? 'bg-black text-white' : 'bg-white hover:bg-slate-50 text-slate-800'); ?>">
                    <?php echo e($c->name); ?>

                </a>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
    </div>

    
    <div class="mt-6 overflow-hidden rounded-[28px] border border-black/10 bg-white/80 shadow-sm">
        <div class="border-b border-black/10 bg-white/60 px-5 py-4 flex items-center justify-between">
            <div class="text-sm font-semibold text-slate-900">Liste</div>
            <div class="text-xs text-slate-500">Résultats: <span class="font-semibold text-slate-900"><?php echo e($students->total()); ?></span></div>
        </div>

        <div class="overflow-x-auto">
            <table class="min-w-full text-sm">
                <thead class="bg-slate-50/80">
                <tr class="text-left border-b border-black/5">
                    <th class="p-4 text-xs font-semibold text-slate-500">#</th>
                    <th class="p-4 text-xs font-semibold text-slate-500">Nom complet</th>
                    <th class="p-4 text-xs font-semibold text-slate-500">Parent</th>
                    <th class="p-4 text-xs font-semibold text-slate-500">Classe</th>
                    <th class="p-4 text-xs font-semibold text-slate-500 text-right">Actions</th>
                </tr>
                </thead>

                <tbody class="divide-y divide-black/5">
                <?php $__empty_1 = true; $__currentLoopData = $students; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $s): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <tr class="hover:bg-slate-50/70 transition">
                        <td class="p-4"><?php echo e($s->id); ?></td>

                        <td class="p-4">
                            <div class="flex items-center gap-2">
                                <div class="font-semibold text-slate-900"><?php echo e($s->full_name); ?></div>
                                <?php if($s->transportAssignment): ?>
                                    <?php
                                        $ta = $s->transportAssignment;
                                        $driverName = $ta->vehicle?->driver?->name;
                                        $routeName = $ta->route?->route_name;
                                        $pickup = $ta->pickup_point;
                                        $period = $ta->period;
                                        $tooltip = trim(collect([
                                            $routeName ? ('Route: '.$routeName) : null,
                                            $driverName ? ('Chauffeur: '.$driverName) : null,
                                            $pickup ? ('Pickup: '.$pickup) : null,
                                            $period ? ('Période: '.$period) : null,
                                        ])->filter()->implode(' • '));
                                    ?>
                                    <span class="inline-flex items-center rounded-full bg-emerald-100 px-2 py-0.5 text-xs font-semibold text-emerald-700"
                                          title="<?php echo e($tooltip); ?>">
                                        🚌
                                    </span>
                                <?php endif; ?>
                                <?php if($s->feePlan?->insurance_paid): ?>
                                    <span class="inline-flex items-center rounded-full bg-slate-100 px-2 py-0.5 text-xs font-semibold text-slate-700"
                                          title="Assurance annuelle payée">
                                        🛡️
                                    </span>
                                <?php endif; ?>
                            </div>
                            <?php if($s->birth_date): ?>
                                <div class="text-xs text-slate-500"><?php echo e(\Carbon\Carbon::parse($s->birth_date)->format('d/m/Y')); ?></div>
                            <?php endif; ?>

                            <?php if($s->transportAssignment): ?>
                                <div class="text-xs text-slate-500">
                                    <?php echo e($s->transportAssignment->route?->route_name ?? 'Route —'); ?>

                                    <?php if($s->transportAssignment->vehicle?->driver): ?>
                                        • <?php echo e($s->transportAssignment->vehicle->driver->name); ?>

                                    <?php endif; ?>
                                </div>
                            <?php endif; ?>
                        </td>

                        <td class="p-4 text-slate-700">
                            <div class="font-medium"><?php echo e($s->parentUser?->name ?? '-'); ?></div>
                            <div class="text-xs text-slate-500">
                                <?php echo e($s->parentUser?->phone ?? '—'); ?>

                            </div>
                        </td>

                        <td class="p-4 text-slate-700"><?php echo e($s->classroom?->name ?? '-'); ?></td>

                        <td class="p-4">
                            <div class="flex justify-end gap-2">
                                <a href="<?php echo e(route('admin.students.edit', $s)); ?>"
                                   class="rounded-xl border border-black/10 bg-white px-3 py-1.5 text-xs font-semibold hover:bg-slate-50">
                                    Modifier
                                </a>

                                <form method="POST" action="<?php echo e(route('admin.students.destroy', $s)); ?>"
                                      onsubmit="return confirm('Supprimer cet élève ?')">
                                    <?php echo csrf_field(); ?>
                                    <?php echo method_field('DELETE'); ?>
                                    <button class="rounded-xl border border-red-200 bg-red-50 px-3 py-1.5 text-xs font-semibold text-red-700 hover:bg-red-100">
                                        Supprimer
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <tr><td colspan="5" class="p-10 text-center text-slate-500">No results found.</td></tr>
                <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-4">
        <?php echo e($students->links()); ?>

    </div>

    <script>
        (function(){
            const input = document.getElementById('q');
            const box = document.getElementById('suggestBox');
            let timer = null;

            function hideBox(){ box.classList.add('hidden'); box.innerHTML = ''; }
            function showBox(){ box.classList.remove('hidden'); }

            input.addEventListener('input', function(){
                const val = input.value.trim();
                clearTimeout(timer);

                if(val.length < 2){
                    hideBox();
                    return;
                }

                timer = setTimeout(async () => {
                    try {
                        const url = new URL("<?php echo e(route('admin.students.suggest')); ?>", window.location.origin);
                        url.searchParams.set('q', val);

                        const res = await fetch(url.toString(), { headers: { 'Accept': 'application/json' }});
                        const items = await res.json();

                        if(!items.length){ hideBox(); return; }

                        box.innerHTML = items.map(it => `
                            <button type="button"
                                class="w-full text-left px-4 py-3 hover:bg-slate-50">
                                <div class="text-sm font-semibold text-slate-900">${it.label}</div>
                                <div class="text-xs text-slate-500">${it.meta}</div>
                            </button>
                        `).join('');

                        Array.from(box.querySelectorAll('button')).forEach((btn, idx) => {
                            btn.addEventListener('click', () => {
                                input.value = items[idx].label;
                                hideBox();
                                input.closest('form').submit();
                            });
                        });

                        showBox();
                    } catch(e){
                        hideBox();
                    }
                }, 180);
            });

            document.addEventListener('click', function(e){
                if(!box.contains(e.target) && e.target !== input) hideBox();
            });
        })();
    </script>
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
<?php /**PATH C:\xampp\htdocs\schoolapp\resources\views/admin/students/index.blade.php ENDPATH**/ ?>