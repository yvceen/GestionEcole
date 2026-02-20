@props([
    'mode' => 'create',
    'action',
    'method' => 'POST',
    'student' => null,
    'classrooms' => collect(),
    'parents' => collect(),
    'routes' => collect(),
    'vehicles' => collect(),
    'transportAssignment' => null,
])

@php
    $isEdit = $mode === 'edit';
    $fee = $student?->feePlan;
@endphp

@if(session('success'))
    <div class="mb-5 rounded-2xl border border-teal-200 bg-teal-50 px-4 py-3 text-sm font-medium text-teal-800">
        {{ session('success') }}
    </div>
@endif

@if($errors->any())
    <div class="mb-5 rounded-2xl border border-red-200 bg-red-50 p-4 text-red-900">
        <p class="mb-2 text-sm font-semibold">Veuillez corriger les erreurs suivantes:</p>
        <ul class="list-disc space-y-1 pl-5 text-sm">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<form id="studentForm" method="POST" action="{{ $action }}" class="space-y-6 pb-24">
    @csrf
    @if(strtoupper($method) !== 'POST')
        @method($method)
    @endif

    <div class="grid grid-cols-1 gap-6 xl:grid-cols-2">
        <x-ui.card title="Informations generales" subtitle="Identite et affectation de l'eleve">
            <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
                <div class="md:col-span-2">
                    <x-ui.input
                        label="Nom complet"
                        name="full_name"
                        :value="old('full_name', $student->full_name ?? '')"
                        required
                        placeholder="Ex: Amine El Fassi"
                    />
                </div>
                <x-ui.input
                    label="Date de naissance"
                    name="birth_date"
                    type="date"
                    :value="old('birth_date', $student->birth_date ?? '')"
                />
                <div>
                    <label for="gender" class="mb-1 block text-sm font-semibold text-slate-700">Genre</label>
                    <select id="gender" name="gender" class="app-input">
                        <option value="">--</option>
                        <option value="male" @selected(old('gender', $student->gender ?? '') === 'male')>Garcon</option>
                        <option value="female" @selected(old('gender', $student->gender ?? '') === 'female')>Fille</option>
                    </select>
                </div>
                <div class="md:col-span-2">
                    <label for="classroom_id" class="mb-1 block text-sm font-semibold text-slate-700">Classe</label>
                    <select id="classroom_id" name="classroom_id" class="app-input" required>
                        <option value="">-- Choisir une classe --</option>
                        @foreach($classrooms as $classroom)
                            <option value="{{ $classroom->id }}" @selected((string)old('classroom_id', $student->classroom_id ?? '') === (string)$classroom->id)>
                                {{ $classroom->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>
        </x-ui.card>

        <x-ui.card title="Parent" subtitle="Liaison du parent principal">
            @if($isEdit)
                <label for="parent_user_id" class="mb-1 block text-sm font-semibold text-slate-700">Parent</label>
                <select id="parent_user_id" name="parent_user_id" class="app-input">
                    <option value="">--</option>
                    @foreach($parents as $parent)
                        <option value="{{ $parent->id }}" @selected((string)old('parent_user_id', $student->parent_user_id ?? '') === (string)$parent->id)>
                            {{ $parent->name }} ({{ $parent->email }})
                        </option>
                    @endforeach
                </select>
            @else
                <div class="space-y-3">
                    <div class="relative">
                        <x-ui.input
                            label="Recherche parent"
                            name="parent_label"
                            id="parentSearch"
                            :value="old('parent_label')"
                            placeholder="Nom ou email (2 caracteres min)"
                            autocomplete="off"
                        />
                        <input type="hidden" id="parentId" name="parent_user_id" value="{{ old('parent_user_id') }}">
                        <div id="parentResults" class="absolute z-20 mt-2 hidden w-full overflow-hidden rounded-xl border border-slate-200 bg-white shadow-lg"></div>
                    </div>

                    <div>
                        <label for="existing_parent_user_id" class="mb-1 block text-sm font-semibold text-slate-700">Ou selectionner un parent</label>
                        <select id="existing_parent_user_id" name="existing_parent_user_id" class="app-input">
                            <option value="">-- Parent existant --</option>
                            @foreach($parents as $parent)
                                <option value="{{ $parent->id }}" @selected((string)old('existing_parent_user_id') === (string)$parent->id)>
                                    {{ $parent->name }} - {{ $parent->email }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="rounded-xl border border-slate-200 bg-slate-50 p-3">
                        <div class="flex items-center gap-2">
                            <input type="hidden" name="create_parent_account" value="0">
                            <input id="create_parent_account" type="checkbox" name="create_parent_account" value="1" class="rounded border-slate-300 text-blue-600" {{ old('create_parent_account') ? 'checked' : '' }}>
                            <label for="create_parent_account" class="text-sm font-semibold text-slate-700">Creer un nouveau parent</label>
                        </div>
                        <div class="mt-3 grid grid-cols-1 gap-3">
                            <x-ui.input label="Nom parent" name="parent_name" :value="old('parent_name')" />
                            <x-ui.input label="Email parent" name="parent_email" type="email" :value="old('parent_email')" />
                            <x-ui.input label="Mot de passe parent" name="parent_password" type="password" />
                        </div>
                    </div>
                </div>
            @endif
        </x-ui.card>
    </div>

    <div class="grid grid-cols-1 gap-6 xl:grid-cols-2">
        <x-ui.card title="Compte eleve" subtitle="Compte portail eleve (optionnel)">
            @if($isEdit)
                <p class="text-sm text-slate-600">
                    Compte actuel:
                    <span class="font-semibold text-slate-900">{{ $student?->user?->email ?? 'Aucun compte lie' }}</span>
                </p>
            @else
                <div class="space-y-3">
                    <div class="flex items-center gap-2">
                        <input type="hidden" name="create_student_account" value="0">
                        <input id="create_student_account" type="checkbox" name="create_student_account" value="1" class="rounded border-slate-300 text-blue-600" {{ old('create_student_account') ? 'checked' : '' }}>
                        <label for="create_student_account" class="text-sm font-semibold text-slate-700">Creer un compte eleve</label>
                    </div>
                    <div class="grid grid-cols-1 gap-3 md:grid-cols-2">
                        <x-ui.input label="Email eleve" name="student_account_email" type="email" :value="old('student_account_email')" />
                        <x-ui.input label="Mot de passe eleve" name="student_account_password" type="password" />
                    </div>
                </div>
            @endif
        </x-ui.card>

        <x-ui.card title="Parametres" subtitle="Transport et options">
            <div class="space-y-4">
                <div class="flex items-center gap-2">
                    <input type="hidden" name="transport_enabled" value="0">
                    <input id="transport_enabled" type="checkbox" name="transport_enabled" value="1" class="rounded border-slate-300 text-blue-600" {{ old('transport_enabled', $transportAssignment?->is_active ?? false) ? 'checked' : '' }}>
                    <label for="transport_enabled" class="text-sm font-semibold text-slate-700">Transport scolaire actif</label>
                </div>
                <div class="grid grid-cols-1 gap-3 md:grid-cols-2">
                    <div>
                        <label for="transport_route_id" class="mb-1 block text-sm font-semibold text-slate-700">Route</label>
                        <select id="transport_route_id" name="transport_route_id" class="app-input">
                            <option value="">-- Choisir --</option>
                            @foreach(($routes ?? collect()) as $route)
                                <option value="{{ $route->id }}" @selected((string)old('transport_route_id', $transportAssignment?->route_id) === (string)$route->id)>{{ $route->route_name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label for="transport_vehicle_id" class="mb-1 block text-sm font-semibold text-slate-700">Vehicule</label>
                        <select id="transport_vehicle_id" name="transport_vehicle_id" class="app-input">
                            <option value="">-- Auto depuis route --</option>
                            @foreach(($vehicles ?? collect()) as $vehicle)
                                <option value="{{ $vehicle->id }}" @selected((string)old('transport_vehicle_id', $transportAssignment?->vehicle_id) === (string)$vehicle->id)>
                                    {{ $vehicle->registration_number ?? $vehicle->plate_number ?? ('Vehicule #'.$vehicle->id) }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label for="transport_period" class="mb-1 block text-sm font-semibold text-slate-700">Periode</label>
                        <select id="transport_period" name="transport_period" class="app-input">
                            <option value="both" @selected(old('transport_period', $transportAssignment?->period ?? 'both') === 'both')>Matin et Soir</option>
                            <option value="morning" @selected(old('transport_period', $transportAssignment?->period) === 'morning')>Matin</option>
                            <option value="evening" @selected(old('transport_period', $transportAssignment?->period) === 'evening')>Soir</option>
                        </select>
                    </div>
                    <x-ui.input label="Point de ramassage" name="transport_pickup_point" :value="old('transport_pickup_point', $transportAssignment?->pickup_point)" />
                </div>
            </div>
        </x-ui.card>
    </div>

    <x-ui.card title="Frais" subtitle="Configuration financiere de l'eleve">
        <div class="grid grid-cols-1 gap-4 md:grid-cols-2 xl:grid-cols-4">
            <x-ui.input label="Scolarite mensuelle" name="tuition_monthly" type="number" step="0.01" class="fee-input" :value="old('tuition_monthly', $fee?->tuition_monthly ?? 0)" required />
            <x-ui.input label="Cantine mensuelle" name="canteen_monthly" type="number" step="0.01" class="fee-input" :value="old('canteen_monthly', $fee?->canteen_monthly ?? 0)" />
            <x-ui.input label="Transport mensuel" name="transport_monthly" type="number" step="0.01" class="fee-input" :value="old('transport_monthly', $fee?->transport_monthly ?? 0)" />
            <x-ui.input label="Assurance annuelle" name="insurance_yearly" type="number" step="0.01" :value="old('insurance_yearly', $fee?->insurance_yearly ?? 0)" />
        </div>

        <div class="mt-4 flex flex-wrap items-center justify-between gap-4 rounded-xl border border-slate-200 bg-slate-50 px-4 py-3">
            <div class="flex items-center gap-2">
                <input type="hidden" name="insurance_paid" value="0">
                <input id="insurance_paid" type="checkbox" name="insurance_paid" value="1" class="rounded border-slate-300 text-blue-600" {{ old('insurance_paid', $fee?->insurance_paid ?? false) ? 'checked' : '' }}>
                <label for="insurance_paid" class="text-sm font-semibold text-slate-700">Assurance deja payee</label>
            </div>
            <div class="text-right">
                <p class="text-xs text-slate-500">Total mensuel (hors assurance)</p>
                <p id="totalDisplay" class="text-xl font-bold text-slate-900">0.00 MAD</p>
            </div>
        </div>
    </x-ui.card>

    <div class="flex items-center justify-end gap-2 lg:justify-between">
        <x-ui.button :href="route('admin.students.index')" variant="ghost">Annuler</x-ui.button>
        <x-ui.button type="submit" variant="primary">{{ $isEdit ? 'Enregistrer les modifications' : 'Creer l eleve' }}</x-ui.button>
    </div>

    <div class="pointer-events-none fixed bottom-6 right-6 z-40 hidden lg:block">
        <x-ui.button type="submit" form="studentForm" variant="primary" class="pointer-events-auto shadow-lg">
            {{ $isEdit ? 'Enregistrer' : 'Creer' }}
        </x-ui.button>
    </div>
</form>

<script>
    (function () {
        const totalDisplay = document.getElementById('totalDisplay');
        if (!totalDisplay) return;
        const calculateTotal = () => {
            let total = 0;
            document.querySelectorAll('.fee-input').forEach((input) => {
                total += parseFloat(input.value || 0);
            });
            totalDisplay.textContent = total.toFixed(2) + ' MAD';
        };
        document.querySelectorAll('.fee-input').forEach((input) => input.addEventListener('input', calculateTotal));
        calculateTotal();
    })();

    (function () {
        const input = document.getElementById('parentSearch');
        const results = document.getElementById('parentResults');
        const hidden = document.getElementById('parentId');
        if (!input || !results || !hidden) return;

        let timer = null;
        const hideResults = () => { results.classList.add('hidden'); results.innerHTML = ''; };
        const showResults = () => results.classList.remove('hidden');
        const escapeHtml = (str) => (str ?? '').replace(/[&<>"']/g, (m) => ({ '&':'&amp;', '<':'&lt;', '>':'&gt;', '"':'&quot;', "'":'&#039;' }[m]));

        input.addEventListener('input', () => {
            clearTimeout(timer);
            const query = input.value.trim();
            hidden.value = '';
            if (query.length < 2) { hideResults(); return; }

            timer = setTimeout(async () => {
                try {
                    const res = await fetch(`{{ route('admin.users.suggest_parents') }}?q=${encodeURIComponent(query)}`);
                    const data = await res.json();
                    if (!Array.isArray(data) || !data.length) { hideResults(); return; }

                    results.innerHTML = data.map((parent) => `
                        <button type="button" class="w-full border-b border-slate-100 px-4 py-3 text-left last:border-b-0 hover:bg-slate-50" data-id="${parent.id}" data-label="${escapeHtml(parent.label)}">
                            <div class="text-sm font-semibold text-slate-900">${escapeHtml(parent.label)}</div>
                            ${parent.meta ? `<div class="text-xs text-slate-500">${escapeHtml(parent.meta)}</div>` : ''}
                        </button>
                    `).join('');
                    showResults();
                } catch (e) {
                    hideResults();
                }
            }, 220);
        });

        results.addEventListener('click', (e) => {
            const btn = e.target.closest('button[data-id]');
            if (!btn) return;
            input.value = btn.dataset.label;
            hidden.value = btn.dataset.id;
            hideResults();
        });

        document.addEventListener('click', (e) => {
            if (!e.target.closest('#parentResults') && e.target !== input) hideResults();
        });
    })();
</script>
