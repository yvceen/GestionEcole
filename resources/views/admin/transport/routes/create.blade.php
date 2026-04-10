<x-admin-layout title="Ajouter une Route">
    <div class="max-w-4xl mx-auto">
        <div class="flex items-center justify-between mb-6">
            <div>
                <h1 class="text-3xl font-semibold text-slate-900">Ajouter une Route</h1>
                <p class="mt-1 text-sm text-slate-600">Créez un nouveau circuit de transport.</p>
            </div>
            <a href="{{ route('admin.transport.routes.index') }}"
               class="rounded-lg border border-slate-200 bg-white px-4 py-2 text-sm font-semibold text-slate-700 hover:bg-slate-50">
                ← Retour
            </a>
        </div>

        <form method="POST" action="{{ route('admin.transport.routes.store') }}" class="rounded-2xl border border-slate-200 bg-white p-8">
            @csrf

            <div class="space-y-6">
                <div>
                    <label class="block text-sm font-semibold text-slate-900 mb-2">Nom de la route *</label>
                    <input type="text" name="route_name" value="{{ old('route_name') }}"
                           class="w-full rounded-lg border border-slate-200 px-4 py-2 text-sm focus:ring-2 focus:ring-slate-900/10 outline-none @error('route_name') border-rose-500 @enderror"
                           placeholder="Route Rabat - Casablanca" required>
                    @error('route_name')
                        <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="block text-sm font-semibold text-slate-900 mb-2">Véhicule</label>
                    <select name="vehicle_id"
                            class="w-full rounded-lg border border-slate-200 px-4 py-2 text-sm focus:ring-2 focus:ring-slate-900/10 outline-none @error('vehicle_id') border-rose-500 @enderror">
                        <option value="">-- Aucun véhicule --</option>
                        @foreach(($vehicles ?? collect()) as $vehicle)
                            <option value="{{ $vehicle->id }}" {{ old('vehicle_id') == $vehicle->id ? 'selected' : '' }}>
                                {{ $vehicle->registration_number }} ({{ $vehicle->vehicle_type }} - Cap. {{ $vehicle->capacity }})
                            </option>
                        @endforeach
                    </select>
                    @error('vehicle_id')
                        <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
                    @enderror
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-semibold text-slate-900 mb-2">Point de départ *</label>
                        <input type="text" name="start_point" value="{{ old('start_point') }}"
                               class="w-full rounded-lg border border-slate-200 px-4 py-2 text-sm focus:ring-2 focus:ring-slate-900/10 outline-none @error('start_point') border-rose-500 @enderror"
                               placeholder="Gare centrale" required>
                        @error('start_point')
                            <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-semibold text-slate-900 mb-2">Point d'arrivée *</label>
                        <input type="text" name="end_point" value="{{ old('end_point') }}"
                               class="w-full rounded-lg border border-slate-200 px-4 py-2 text-sm focus:ring-2 focus:ring-slate-900/10 outline-none @error('end_point') border-rose-500 @enderror"
                               placeholder="École primaire" required>
                        @error('end_point')
                            <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-semibold text-slate-900 mb-2">Distance (km)</label>
                        <input type="number" name="distance_km" value="{{ old('distance_km') }}" step="0.1" min="0"
                               class="w-full rounded-lg border border-slate-200 px-4 py-2 text-sm focus:ring-2 focus:ring-slate-900/10 outline-none @error('distance_km') border-rose-500 @enderror"
                               placeholder="15.5">
                        @error('distance_km')
                            <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-semibold text-slate-900 mb-2">Temps estimé (minutes)</label>
                        <input type="number" name="estimated_minutes" value="{{ old('estimated_minutes') }}" min="1"
                               class="w-full rounded-lg border border-slate-200 px-4 py-2 text-sm focus:ring-2 focus:ring-slate-900/10 outline-none @error('estimated_minutes') border-rose-500 @enderror"
                               placeholder="45">
                        @error('estimated_minutes')
                            <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-semibold text-slate-900 mb-2">Tarif mensuel (DH) *</label>
                    <input type="number" name="monthly_fee" value="{{ old('monthly_fee') }}" step="0.01" min="0"
                           class="w-full rounded-lg border border-slate-200 px-4 py-2 text-sm focus:ring-2 focus:ring-slate-900/10 outline-none @error('monthly_fee') border-rose-500 @enderror"
                           placeholder="500" required>
                    @error('monthly_fee')
                        <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
                    @enderror
                </div>

                <div class="flex items-center gap-2 bg-slate-50 px-4 py-3 rounded-lg">
                    <input type="hidden" name="is_active" value="0">
                    <input type="checkbox" name="is_active" value="1" {{ old('is_active', 1) ? 'checked' : '' }}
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

                    @error('stops')
                        <p class="mt-2 text-xs text-rose-600">{{ $message }}</p>
                    @enderror

                    <div class="mt-4 grid grid-cols-1 lg:grid-cols-[1fr_280px] gap-4">
                        <div class="rounded-lg overflow-hidden border border-slate-200 bg-white">
                            <div id="routeMap" class="h-[320px]"></div>
                        </div>

                        <div class="rounded-lg border border-slate-200 bg-white p-3">
                            <div class="text-xs font-semibold text-slate-600 mb-2">Liste des arrêts</div>
                            <div id="stopsList" class="space-y-2"></div>
                        </div>
                    </div>
                    <input type="hidden" name="stops" id="stopsInput" value="{{ old('stops', '[]') }}">
                </div>
            </div>

            <div class="mt-8 flex items-center gap-4">
                <button type="submit" class="rounded-lg bg-slate-900 px-6 py-2.5 text-sm font-semibold text-white hover:bg-black">
                    Créer la Route
                </button>
                <a href="{{ route('admin.transport.routes.index') }}"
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
</x-admin-layout>
