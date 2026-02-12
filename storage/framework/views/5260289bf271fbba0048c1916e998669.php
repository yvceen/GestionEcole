<?php if (isset($component)) { $__componentOriginale0f1cdd055772eb1d4a99981c240763e = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginale0f1cdd055772eb1d4a99981c240763e = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.admin-layout','data' => ['title' => 'Ajouter une Route']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('admin-layout'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => 'Ajouter une Route']); ?>
    <div class="max-w-4xl mx-auto">
        <div class="flex items-center justify-between mb-6">
            <div>
                <h1 class="text-3xl font-semibold text-slate-900">Ajouter une Route</h1>
                <p class="mt-1 text-sm text-slate-600">Créez un nouveau circuit de transport.</p>
            </div>
            <a href="<?php echo e(route('admin.transport.routes.index')); ?>"
               class="rounded-lg border border-slate-200 bg-white px-4 py-2 text-sm font-semibold text-slate-700 hover:bg-slate-50">
                ← Retour
            </a>
        </div>

        <form method="POST" action="<?php echo e(route('admin.transport.routes.store')); ?>" class="rounded-2xl border border-slate-200 bg-white p-8">
            <?php echo csrf_field(); ?>

            <div class="space-y-6">
                <div>
                    <label class="block text-sm font-semibold text-slate-900 mb-2">Nom de la route *</label>
                    <input type="text" name="route_name" value="<?php echo e(old('route_name')); ?>"
                           class="w-full rounded-lg border border-slate-200 px-4 py-2 text-sm focus:ring-2 focus:ring-slate-900/10 outline-none <?php $__errorArgs = ['route_name'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> border-rose-500 <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                           placeholder="Route Rabat - Casablanca" required>
                    <?php $__errorArgs = ['route_name'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                        <p class="mt-1 text-xs text-rose-600"><?php echo e($message); ?></p>
                    <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                </div>

                <div>
                    <label class="block text-sm font-semibold text-slate-900 mb-2">Véhicule</label>
                    <select name="vehicle_id"
                            class="w-full rounded-lg border border-slate-200 px-4 py-2 text-sm focus:ring-2 focus:ring-slate-900/10 outline-none <?php $__errorArgs = ['vehicle_id'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> border-rose-500 <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>">
                        <option value="">-- Aucun véhicule --</option>
                        <?php $__currentLoopData = ($vehicles ?? collect()); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $vehicle): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <option value="<?php echo e($vehicle->id); ?>" <?php echo e(old('vehicle_id') == $vehicle->id ? 'selected' : ''); ?>>
                                <?php echo e($vehicle->registration_number); ?> (<?php echo e($vehicle->vehicle_type); ?> - Cap. <?php echo e($vehicle->capacity); ?>)
                            </option>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </select>
                    <?php $__errorArgs = ['vehicle_id'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                        <p class="mt-1 text-xs text-rose-600"><?php echo e($message); ?></p>
                    <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-semibold text-slate-900 mb-2">Point de départ *</label>
                        <input type="text" name="start_point" value="<?php echo e(old('start_point')); ?>"
                               class="w-full rounded-lg border border-slate-200 px-4 py-2 text-sm focus:ring-2 focus:ring-slate-900/10 outline-none <?php $__errorArgs = ['start_point'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> border-rose-500 <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                               placeholder="Gare centrale" required>
                        <?php $__errorArgs = ['start_point'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                            <p class="mt-1 text-xs text-rose-600"><?php echo e($message); ?></p>
                        <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                    </div>

                    <div>
                        <label class="block text-sm font-semibold text-slate-900 mb-2">Point d'arrivée *</label>
                        <input type="text" name="end_point" value="<?php echo e(old('end_point')); ?>"
                               class="w-full rounded-lg border border-slate-200 px-4 py-2 text-sm focus:ring-2 focus:ring-slate-900/10 outline-none <?php $__errorArgs = ['end_point'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> border-rose-500 <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                               placeholder="École primaire" required>
                        <?php $__errorArgs = ['end_point'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                            <p class="mt-1 text-xs text-rose-600"><?php echo e($message); ?></p>
                        <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-semibold text-slate-900 mb-2">Distance (km)</label>
                        <input type="number" name="distance_km" value="<?php echo e(old('distance_km')); ?>" step="0.1" min="0"
                               class="w-full rounded-lg border border-slate-200 px-4 py-2 text-sm focus:ring-2 focus:ring-slate-900/10 outline-none <?php $__errorArgs = ['distance_km'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> border-rose-500 <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                               placeholder="15.5">
                        <?php $__errorArgs = ['distance_km'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                            <p class="mt-1 text-xs text-rose-600"><?php echo e($message); ?></p>
                        <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                    </div>

                    <div>
                        <label class="block text-sm font-semibold text-slate-900 mb-2">Temps estimé (minutes)</label>
                        <input type="number" name="estimated_minutes" value="<?php echo e(old('estimated_minutes')); ?>" min="1"
                               class="w-full rounded-lg border border-slate-200 px-4 py-2 text-sm focus:ring-2 focus:ring-slate-900/10 outline-none <?php $__errorArgs = ['estimated_minutes'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> border-rose-500 <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                               placeholder="45">
                        <?php $__errorArgs = ['estimated_minutes'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                            <p class="mt-1 text-xs text-rose-600"><?php echo e($message); ?></p>
                        <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-semibold text-slate-900 mb-2">Tarif mensuel (DH) *</label>
                    <input type="number" name="monthly_fee" value="<?php echo e(old('monthly_fee')); ?>" step="0.01" min="0"
                           class="w-full rounded-lg border border-slate-200 px-4 py-2 text-sm focus:ring-2 focus:ring-slate-900/10 outline-none <?php $__errorArgs = ['monthly_fee'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> border-rose-500 <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                           placeholder="500" required>
                    <?php $__errorArgs = ['monthly_fee'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                        <p class="mt-1 text-xs text-rose-600"><?php echo e($message); ?></p>
                    <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                </div>

                <div class="flex items-center gap-2 bg-slate-50 px-4 py-3 rounded-lg">
                    <input type="hidden" name="is_active" value="0">
                    <input type="checkbox" name="is_active" value="1" <?php echo e(old('is_active', 1) ? 'checked' : ''); ?>

                           class="w-4 h-4 rounded border-slate-300 text-slate-900 focus:ring-2 focus:ring-slate-900/10">
                    <label class="text-sm font-medium text-slate-900">Route active</label>
                </div>

                <div class="rounded-xl border border-slate-200 bg-slate-50 p-4">
                    <div class="flex items-center justify-between">
                        <div>
                            <div class="text-sm font-semibold text-slate-900">Arrêts (Carte)</div>
                            <div class="text-xs text-slate-500">Cliquez pour ajouter, glisser pour déplacer.</div>
                        </div>
                        <div class="text-xs text-slate-500">Drag & drop pour réordonner.</div>
                    </div>

                    <?php $__errorArgs = ['stops'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                        <p class="mt-2 text-xs text-rose-600"><?php echo e($message); ?></p>
                    <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>

                    <div class="mt-4 grid grid-cols-1 lg:grid-cols-[1fr_280px] gap-4">
                        <div class="rounded-lg overflow-hidden border border-slate-200 bg-white">
                            <div id="routeMap" class="h-[320px]"></div>
                        </div>

                        <div class="rounded-lg border border-slate-200 bg-white p-3">
                            <div class="text-xs font-semibold text-slate-600 mb-2">Liste des arrêts</div>
                            <div id="stopsList" class="space-y-2"></div>
                        </div>
                    </div>
                    <input type="hidden" name="stops" id="stopsInput" value="<?php echo e(old('stops', '[]')); ?>">
                </div>
            </div>

            <div class="mt-8 flex items-center gap-4">
                <button type="submit" class="rounded-lg bg-slate-900 px-6 py-2.5 text-sm font-semibold text-white hover:bg-black">
                    Créer la Route
                </button>
                <a href="<?php echo e(route('admin.transport.routes.index')); ?>"
                   class="rounded-lg border border-slate-200 bg-white px-6 py-2.5 text-sm font-semibold text-slate-700 hover:bg-slate-50">
                    Annuler
                </a>
            </div>
        </form>
    </div>

    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css"
          integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY=" crossorigin="">
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"
            integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo=" crossorigin=""></script>
        <script>
            (function(){
                const map = L.map('routeMap').setView([33.9716, -6.8498], 12);
                L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                    maxZoom: 19,
                    attribution: '&copy; OpenStreetMap'
                }).addTo(map);

                const stops = JSON.parse(document.getElementById('stopsInput').value || '[]');
                const markers = [];
                let polyline = L.polyline([], { color: '#0f172a' }).addTo(map);

                function syncInput() {
                    document.getElementById('stopsInput').value = JSON.stringify(stops);
                }

                function refreshPolyline() {
                    const latlngs = stops.map(s => [s.lat, s.lng]);
                    polyline.setLatLngs(latlngs);
                    if (latlngs.length) {
                        map.fitBounds(polyline.getBounds().pad(0.2));
                    }
                }

                function renderList() {
                    const list = document.getElementById('stopsList');
                    list.innerHTML = '';
                    stops.forEach((s, idx) => {
                        const row = document.createElement('div');
                        row.className = 'flex items-center gap-2 rounded-lg border border-slate-200 bg-white px-2 py-2';
                        row.draggable = true;
                        row.dataset.index = idx;
                        row.innerHTML = `
                            <span class="text-xs font-semibold text-slate-500 w-6">${idx + 1}</span>
                            <input class="flex-1 text-sm border border-slate-200 rounded px-2 py-1"
                                   value="${s.name ?? ('Stop ' + (idx + 1))}" />
                            <button type="button" class="text-xs text-rose-600">Supprimer</button>
                        `;
                        row.querySelector('input').addEventListener('input', (e) => {
                            s.name = e.target.value;
                            syncInput();
                        });
                        row.querySelector('button').addEventListener('click', () => {
                            map.removeLayer(markers[idx]);
                            stops.splice(idx, 1);
                            markers.splice(idx, 1);
                            renderMarkers();
                            renderList();
                            refreshPolyline();
                            syncInput();
                        });

                        row.addEventListener('dragstart', (e) => {
                            e.dataTransfer.setData('text/plain', idx.toString());
                        });
                        row.addEventListener('dragover', (e) => e.preventDefault());
                        row.addEventListener('drop', (e) => {
                            e.preventDefault();
                            const from = parseInt(e.dataTransfer.getData('text/plain'), 10);
                            const to = idx;
                            if (from === to) return;
                            const moved = stops.splice(from, 1)[0];
                            stops.splice(to, 0, moved);
                            renderMarkers();
                            renderList();
                            refreshPolyline();
                            syncInput();
                        });

                        list.appendChild(row);
                    });
                }

                function renderMarkers() {
                    markers.forEach(m => map.removeLayer(m));
                    markers.length = 0;
                    stops.forEach((s, idx) => {
                        const m = L.marker([s.lat, s.lng], { draggable: true }).addTo(map);
                        m.on('dragend', () => {
                            const pos = m.getLatLng();
                            s.lat = +pos.lat.toFixed(7);
                            s.lng = +pos.lng.toFixed(7);
                            refreshPolyline();
                            syncInput();
                        });
                        markers.push(m);
                    });
                }

                map.on('click', (e) => {
                    stops.push({
                        name: `Stop ${stops.length + 1}`,
                        lat: +e.latlng.lat.toFixed(7),
                        lng: +e.latlng.lng.toFixed(7)
                    });
                    renderMarkers();
                    renderList();
                    refreshPolyline();
                    syncInput();
                });

                renderMarkers();
                renderList();
                refreshPolyline();
                syncInput();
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
<?php /**PATH C:\xampp\htdocs\schoolapp\resources\views/admin/transport/routes/create.blade.php ENDPATH**/ ?>