<?php if (isset($component)) { $__componentOriginale0f1cdd055772eb1d4a99981c240763e = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginale0f1cdd055772eb1d4a99981c240763e = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.admin-layout','data' => ['title' => 'Administration']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('admin-layout'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => 'Administration']); ?>
    <div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
        <div>
            <h1 class="text-2xl font-semibold tracking-tight text-slate-900">Utilisateurs</h1>
            <p class="mt-1 text-sm text-slate-500">Recherche • Filtre par rôle • Modification</p>
        </div>

        <div class="flex flex-col gap-2 sm:flex-row sm:items-center sm:gap-3">
            
            <form method="GET" action="<?php echo e(route('admin.users.index')); ?>" class="relative w-full sm:w-80">
                <?php if(!empty($role)): ?>
                    <input type="hidden" name="role" value="<?php echo e($role); ?>">
                <?php endif; ?>

                <input id="uq"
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

                <div id="userSuggestBox"
                     class="hidden absolute z-50 mt-2 w-full overflow-hidden rounded-2xl border border-black/10 bg-white shadow-lg"></div>
            </form>

            <a href="<?php echo e(route('admin.users.create')); ?>"
               class="rounded-2xl bg-black px-4 py-2.5 text-sm font-semibold text-white shadow-sm hover:bg-slate-900 transition">
                + Nouvel utilisateur
            </a>
        </div>
    </div>

    
    <div class="mt-6 rounded-[24px] border border-black/10 bg-white/70 p-4">
        <div class="flex flex-wrap gap-2">
            <?php
                $roles = [
                    '' => 'Tous',
                    'admin' => 'Admins',
                    'director' => 'Directeurs',
                    'teacher' => 'Enseignants',
                    'parent' => 'Parents',
                    'chauffeur' => 'Chauffeurs',
                ];
            ?>

            <?php $__currentLoopData = $roles; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $label): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <a href="<?php echo e(route('admin.users.index', array_filter(['role' => $key ?: null, 'q' => $q]))); ?>"
                   class="rounded-2xl px-4 py-2 text-sm font-semibold border border-black/10
                        <?php echo e((string)($role ?? '') === (string)$key ? 'bg-black text-white' : 'bg-white hover:bg-slate-50 text-slate-800'); ?>">
                    <?php echo e($label); ?>

                </a>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
    </div>

    <?php if(session('success')): ?>
        <div class="mt-5 rounded-3xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-900 shadow-sm">
            <?php echo e(session('success')); ?>

        </div>
    <?php endif; ?>

    <div class="mt-6 overflow-hidden rounded-[28px] border border-black/10 bg-white/80 shadow-sm">
        <div class="border-b border-black/10 bg-white/60 px-5 py-4 flex items-center justify-between">
            <div class="text-sm font-semibold text-slate-900">Liste des utilisateurs</div>
            <div class="text-xs text-slate-500">
                Résultats : <span class="font-semibold text-slate-900"><?php echo e($users->total()); ?></span>
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="min-w-full text-sm">
                <thead class="bg-slate-50/80">
                    <tr class="text-left border-b border-black/5">
                        <th class="p-4 text-xs font-semibold text-slate-500">#</th>
                        <th class="p-4 text-xs font-semibold text-slate-500">Nom</th>
                        <th class="p-4 text-xs font-semibold text-slate-500">E-mail</th>
                        <th class="p-4 text-xs font-semibold text-slate-500">Rôle</th>
                        <th class="p-4 text-xs font-semibold text-slate-500 text-right">Actions</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-black/5">
                    <?php $__empty_1 = true; $__currentLoopData = $users; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $u): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <?php
                            $roleLabel = match($u->role) {
                                'teacher' => 'Enseignant',
                                'parent' => 'Parent',
                                'director' => 'Directeur',
                                'chauffeur' => 'Chauffeur',
                                default => 'Admin',
                            };
                        ?>

                        <tr class="hover:bg-slate-50/70 transition">
                            <td class="p-4"><?php echo e($u->id); ?></td>

                            <td class="p-4 font-medium text-slate-900"><?php echo e($u->name); ?></td>

                            <td class="p-4 text-slate-600"><?php echo e($u->email); ?></td>

                            <td class="p-4">
                                <span class="inline-flex items-center rounded-full bg-slate-100 px-3 py-1 text-xs font-semibold text-slate-700">
                                    <?php echo e($roleLabel); ?>

                                </span>
                            </td>

                            <td class="p-4">
                                <div class="flex justify-end gap-2">
                                    <a href="<?php echo e(route('admin.users.edit', $u)); ?>"
                                       class="rounded-xl border border-black/10 bg-white px-3 py-1.5 text-xs font-semibold hover:bg-slate-50">
                                        Modifier
                                    </a>

                                    <form method="POST" action="<?php echo e(route('admin.users.destroy', $u)); ?>"
                                          onsubmit="return confirm('Supprimer cet utilisateur ?')">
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

        <div class="p-4">
            <?php echo e($users->links()); ?>

        </div>
    </div>

    
    <script>
        (function(){
            const input = document.getElementById('uq');
            const box = document.getElementById('userSuggestBox');
            let timer = null;

            function hide(){ box.classList.add('hidden'); box.innerHTML = ''; }
            function show(){ box.classList.remove('hidden'); }

            input.addEventListener('input', function(){
                const val = input.value.trim();
                clearTimeout(timer);

                if(val.length < 2){ hide(); return; }

                timer = setTimeout(async () => {
                    try{
                        const url = new URL("<?php echo e(route('admin.users.suggest')); ?>", window.location.origin);
                        url.searchParams.set('q', val);
                        <?php if(!empty($role)): ?>
                            url.searchParams.set('role', "<?php echo e($role); ?>");
                        <?php endif; ?>

                        const res = await fetch(url.toString(), { headers: { 'Accept': 'application/json' }});
                        const items = await res.json();
                        if(!items.length){ hide(); return; }

                        box.innerHTML = items.map(it => `
                            <button type="button" class="w-full text-left px-4 py-3 hover:bg-slate-50">
                                <div class="text-sm font-semibold text-slate-900">${it.label}</div>
                                <div class="text-xs text-slate-500">${it.meta}</div>
                            </button>
                        `).join('');

                        Array.from(box.querySelectorAll('button')).forEach((btn, idx) => {
                            btn.addEventListener('click', () => {
                                input.value = items[idx].label;
                                hide();
                                input.closest('form').submit();
                            });
                        });

                        show();
                    }catch(e){
                        hide();
                    }
                }, 180);
            });

            document.addEventListener('click', function(e){
                if(!box.contains(e.target) && e.target !== input) hide();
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
<?php /**PATH C:\xampp\htdocs\schoolapp\resources\views\admin\users\index.blade.php ENDPATH**/ ?>