<x-admin-layout title="Éditer Véhicule">
    <div class="max-w-2xl mx-auto">
        <div class="flex items-center justify-between mb-6">
            <div>
                <h1 class="text-3xl font-semibold text-slate-900">Éditer Véhicule</h1>
                <p class="mt-1 text-sm text-slate-600">{{ $vehicle->registration_number }}</p>
            </div>
            <a href="{{ route('admin.transport.vehicles.index') }}"
               class="rounded-lg border border-slate-200 bg-white px-4 py-2 text-sm font-semibold text-slate-700 hover:bg-slate-50">
                ← Retour
            </a>
        </div>

        <form method="POST" action="{{ route('admin.transport.vehicles.update', $vehicle) }}" class="rounded-2xl border border-slate-200 bg-white p-8">
            @csrf
            @method('PUT')

            <div class="space-y-6">
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-semibold text-slate-900 mb-2">Numéro d'immatriculation *</label>
                        <input type="text" name="registration_number" value="{{ old('registration_number', $vehicle->registration_number) }}"
                               class="w-full rounded-lg border border-slate-200 px-4 py-2 text-sm focus:ring-2 focus:ring-slate-900/10 outline-none @error('registration_number') border-rose-500 @enderror"
                               required>
                        @error('registration_number')
                            <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-semibold text-slate-900 mb-2">Plaque minéralogique</label>
                        <input type="text" name="plate_number" value="{{ old('plate_number', $vehicle->plate_number) }}"
                               class="w-full rounded-lg border border-slate-200 px-4 py-2 text-sm focus:ring-2 focus:ring-slate-900/10 outline-none @error('plate_number') border-rose-500 @enderror">
                        @error('plate_number')
                            <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-semibold text-slate-900 mb-2">Type de véhicule *</label>
                        <select name="vehicle_type"
                                class="w-full rounded-lg border border-slate-200 px-4 py-2 text-sm focus:ring-2 focus:ring-slate-900/10 outline-none @error('vehicle_type') border-rose-500 @enderror"
                                required>
                            <option value="bus" {{ old('vehicle_type', $vehicle->vehicle_type) === 'bus' ? 'selected' : '' }}>Bus</option>
                            <option value="van" {{ old('vehicle_type', $vehicle->vehicle_type) === 'van' ? 'selected' : '' }}>Minibus (Van)</option>
                            <option value="car" {{ old('vehicle_type', $vehicle->vehicle_type) === 'car' ? 'selected' : '' }}>Voiture</option>
                            <option value="truck" {{ old('vehicle_type', $vehicle->vehicle_type) === 'truck' ? 'selected' : '' }}>Camion</option>
                        </select>
                        @error('vehicle_type')
                            <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-semibold text-slate-900 mb-2">Capacité (places) *</label>
                        <input type="number" name="capacity" value="{{ old('capacity', $vehicle->capacity) }}" min="1" max="500"
                               class="w-full rounded-lg border border-slate-200 px-4 py-2 text-sm focus:ring-2 focus:ring-slate-900/10 outline-none @error('capacity') border-rose-500 @enderror"
                               required>
                        @error('capacity')
                            <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-semibold text-slate-900 mb-2">Conducteur</label>
                    <select name="driver_id"
                            class="w-full rounded-lg border border-slate-200 px-4 py-2 text-sm focus:ring-2 focus:ring-slate-900/10 outline-none @error('driver_id') border-rose-500 @enderror">
                        <option value="">-- Aucun conducteur --</option>
                        @foreach(($drivers ?? collect()) as $driver)
                            <option value="{{ $driver->id }}" {{ old('driver_id', $vehicle->driver_id) == $driver->id ? 'selected' : '' }}>
                                {{ $driver->name }}
                            </option>
                        @endforeach
                    </select>
                    @error('driver_id')
                        <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
                    @enderror
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-semibold text-slate-900 mb-2">Couleur</label>
                        <input type="text" name="color" value="{{ old('color', $vehicle->color) }}"
                               class="w-full rounded-lg border border-slate-200 px-4 py-2 text-sm focus:ring-2 focus:ring-slate-900/10 outline-none @error('color') border-rose-500 @enderror">
                        @error('color')
                            <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-semibold text-slate-900 mb-2">Année du modèle</label>
                        <input type="number" name="model_year" value="{{ old('model_year', $vehicle->model_year) }}" min="1990" max="{{ date('Y') + 1 }}"
                               class="w-full rounded-lg border border-slate-200 px-4 py-2 text-sm focus:ring-2 focus:ring-slate-900/10 outline-none @error('model_year') border-rose-500 @enderror">
                        @error('model_year')
                            <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-semibold text-slate-900 mb-2">Notes</label>
                    <textarea name="notes" rows="3"
                              class="w-full rounded-lg border border-slate-200 px-4 py-2 text-sm focus:ring-2 focus:ring-slate-900/10 outline-none @error('notes') border-rose-500 @enderror">{{ old('notes', $vehicle->notes) }}</textarea>
                    @error('notes')
                        <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
                    @enderror
                </div>

                <div class="flex items-center gap-2 bg-slate-50 px-4 py-3 rounded-lg">
                    <input type="hidden" name="is_active" value="0">
                    <input type="checkbox" name="is_active" value="1" {{ old('is_active', $vehicle->is_active) ? 'checked' : '' }}
                           class="w-4 h-4 rounded border-slate-300 text-slate-900 focus:ring-2 focus:ring-slate-900/10">
                    <label class="text-sm font-medium text-slate-900">Véhicule actif</label>
                </div>
            </div>

            <div class="mt-8 flex items-center gap-4">
                <button type="submit" class="rounded-lg bg-slate-900 px-6 py-2.5 text-sm font-semibold text-white hover:bg-black">
                    Mettre à jour
                </button>
                <a href="{{ route('admin.transport.vehicles.index') }}"
                   class="rounded-lg border border-slate-200 bg-white px-6 py-2.5 text-sm font-semibold text-slate-700 hover:bg-slate-50">
                    Annuler
                </a>
            </div>
        </form>
    </div>
</x-admin-layout>
