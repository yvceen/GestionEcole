<x-admin-layout title="Élèves">
    <div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
        <div>
            <h1 class="text-2xl font-semibold tracking-tight text-slate-900">Créer un élève</h1>
            <p class="mt-1 text-sm text-slate-500">Informations • Parent • Classe • Frais</p>
        </div>

        <div class="flex items-center gap-2">
            <a href="{{ route('admin.students.index') }}"
               class="rounded-2xl border border-black/10 bg-white px-4 py-2 text-sm font-semibold hover:bg-slate-50">
                ← Retour
            </a>

            <button form="studentCreateForm"
                    class="rounded-2xl bg-black px-5 py-2 text-sm font-semibold text-white hover:bg-slate-900">
                Créer
            </button>
        </div>
    </div>

    @if($errors->any())
        <div class="mt-6 rounded-3xl border border-red-200 bg-red-50 p-4 text-red-900">
            <div class="text-sm font-semibold mb-2">Veuillez corriger les erreurs :</div>
            <ul class="list-disc ml-5 text-sm">
                @foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach
            </ul>
        </div>
    @endif

    <form id="studentCreateForm" method="POST" action="{{ route('admin.students.store') }}" class="mt-8 space-y-6">
        @csrf

        {{-- Top grid --}}
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

            {{-- Left: Student infos --}}
            <div class="lg:col-span-2 rounded-[28px] border border-black/10 bg-white/80 p-6 shadow-sm">
                <div class="flex items-center justify-between">
                    <div>
                        <h2 class="text-base font-semibold text-slate-900">Informations élève</h2>
                        <p class="mt-1 text-xs text-slate-500">Nom, date, genre, classe</p>
                    </div>
                    <span class="rounded-full border border-black/10 bg-white px-3 py-1 text-xs font-semibold text-slate-700">
                        Étape 1
                    </span>
                </div>

                <div class="mt-5 space-y-4">
                    <div>
                        <label class="block text-sm font-semibold mb-1">Nom complet</label>
                        <input name="full_name"
                               value="{{ old('full_name') }}"
                               class="w-full rounded-2xl border border-black/10 bg-white px-4 py-2.5 text-sm
                                      focus:outline-none focus:ring-4 focus:ring-black/10"
                               placeholder="Ex: Amine El Fassi"
                               required />
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-semibold mb-1">Date de naissance</label>
                            <input name="birth_date"
                                   type="date"
                                   value="{{ old('birth_date') }}"
                                   class="w-full rounded-2xl border border-black/10 bg-white px-4 py-2.5 text-sm
                                          focus:outline-none focus:ring-4 focus:ring-black/10" />
                        </div>

                        <div>
                            <label class="block text-sm font-semibold mb-1">Sexe</label>
                            <select name="gender"
                                    class="w-full rounded-2xl border border-black/10 bg-white px-4 py-2.5 text-sm
                                           focus:outline-none focus:ring-4 focus:ring-black/10">
                                <option value="">—</option>
                                <option value="male" {{ old('gender') == 'male' ? 'selected' : '' }}>Garçon</option>
                                <option value="female" {{ old('gender') == 'female' ? 'selected' : '' }}>Fille</option>
                            </select>
                        </div>
                    </div>

                    <div>
                        <label class="block text-sm font-semibold mb-1">Classe</label>
                        <select name="classroom_id"
                                class="w-full rounded-2xl border border-black/10 bg-white px-4 py-2.5 text-sm
                                       focus:outline-none focus:ring-4 focus:ring-black/10"
                                required>
                            <option value="">— Choisir une classe —</option>

                            @foreach($classrooms as $c)
                                @php
                                    $sec = trim((string) ($c->section ?? ''));
                                    $letter = $sec;

                                    if ($sec !== '') {
                                        $parts = explode('-', $sec);
                                        $found = null;
                                        foreach ($parts as $p) {
                                            $p = trim($p);
                                            if (preg_match('/^[A-D]$/', $p)) { $found = $p; break; }
                                        }
                                        $letter = $found ?? $sec;
                                    }

                                    $label = $c->name . ' — ' . $letter;
                                @endphp

                                <option value="{{ $c->id }}" {{ old('classroom_id') == $c->id ? 'selected' : '' }}>
                                    {{ $label }}
                                </option>
                            @endforeach
                        </select>

                        <p class="mt-2 text-xs text-slate-500">
                            ℹ️ Choisis la classe où l’élève sera affecté.
                        </p>
                    </div>
                </div>
            </div>

            {{-- Right: Parent picker --}}
            <div class="rounded-[28px] border border-black/10 bg-white/80 p-6 shadow-sm">
                <div class="flex items-center justify-between">
                    <div>
                        <h2 class="text-base font-semibold text-slate-900">Parent</h2>
                        <p class="mt-1 text-xs text-slate-500">Recherche rapide (nom / email)</p>
                    </div>
                    <span class="rounded-full border border-black/10 bg-white px-3 py-1 text-xs font-semibold text-slate-700">
                        Étape 2
                    </span>
                </div>

                <div class="mt-5 relative">
                    <label class="block text-sm font-semibold mb-1">Rechercher un parent</label>

                    <div class="relative">
                        <input
                            id="parentSearch"
                            type="text"
                            class="w-full rounded-2xl border border-black/10 bg-white px-4 py-2.5 pr-10 text-sm
                                   focus:outline-none focus:ring-4 focus:ring-black/10"
                            placeholder="Tapez au moins 2 caractères…"
                            autocomplete="off"
                            value="{{ old('parent_label') }}"
                        />

                        <div class="absolute right-3 top-1/2 -translate-y-1/2 text-slate-400 text-sm">⌕</div>
                    </div>

                    <input type="hidden" name="parent_user_id" id="parentId" value="{{ old('parent_user_id') }}">

                    <div class="mt-3">
                        <label class="block text-sm font-semibold mb-1">Ou choisir dans la liste</label>
                        <select name="existing_parent_user_id"
                                class="w-full rounded-2xl border border-black/10 bg-white px-4 py-2.5 text-sm focus:outline-none focus:ring-4 focus:ring-black/10">
                            <option value="">-- Parent existant --</option>
                            @foreach($parents as $parent)
                                <option value="{{ $parent->id }}" @selected((string)old('existing_parent_user_id') === (string)$parent->id)>
                                    {{ $parent->name }} - {{ $parent->email }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mt-4 rounded-2xl border border-black/10 bg-slate-50 p-3">
                        <div class="flex items-center gap-2">
                            <input type="hidden" name="create_parent_account" value="0">
                            <input id="create_parent_account" type="checkbox" name="create_parent_account" value="1"
                                   class="rounded border-slate-300 text-slate-900 focus:ring-slate-900"
                                   {{ old('create_parent_account') ? 'checked' : '' }}>
                            <label for="create_parent_account" class="text-sm font-semibold">Creer un nouveau parent</label>
                        </div>

                        <div class="mt-3 grid grid-cols-1 gap-3">
                            <input name="parent_name" value="{{ old('parent_name') }}"
                                   class="w-full rounded-2xl border border-black/10 bg-white px-4 py-2.5 text-sm"
                                   placeholder="Nom parent (optionnel)">
                            <input name="parent_email" type="email" value="{{ old('parent_email') }}"
                                   class="w-full rounded-2xl border border-black/10 bg-white px-4 py-2.5 text-sm"
                                   placeholder="Email parent">
                            <input name="parent_password" type="password"
                                   class="w-full rounded-2xl border border-black/10 bg-white px-4 py-2.5 text-sm"
                                   placeholder="Mot de passe parent">
                        </div>
                    </div>

                    <div id="parentResults"
                         class="hidden absolute z-50 mt-2 w-full overflow-hidden rounded-2xl border border-black/10 bg-white shadow-lg">
                    </div>

                    <div class="mt-3 rounded-2xl border border-black/10 bg-slate-50 p-3 text-xs text-slate-600">
                        ✅ Sélectionnez un parent depuis la liste pour lier l’élève.
                    </div>
                </div>
            </div>
        </div>

        <div class="rounded-[28px] border border-black/10 bg-white/80 p-6 shadow-sm">
            <h2 class="text-base font-semibold text-slate-900">Compte eleve (portail)</h2>
            <p class="mt-1 text-xs text-slate-500">Optionnel: cree un compte de connexion eleve.</p>

            <div class="mt-4 flex items-center gap-2">
                <input type="hidden" name="create_student_account" value="0">
                <input id="create_student_account" type="checkbox" name="create_student_account" value="1"
                       class="rounded border-slate-300 text-slate-900 focus:ring-slate-900"
                       {{ old('create_student_account') ? 'checked' : '' }}>
                <label for="create_student_account" class="text-sm font-semibold">Creer un compte eleve</label>
            </div>

            <div class="mt-4 grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-semibold mb-1">Email eleve</label>
                    <input type="email" name="student_account_email" value="{{ old('student_account_email') }}"
                           class="w-full rounded-2xl border border-black/10 bg-white px-4 py-2.5 text-sm">
                </div>
                <div>
                    <label class="block text-sm font-semibold mb-1">Mot de passe eleve</label>
                    <input type="password" name="student_account_password"
                           class="w-full rounded-2xl border border-black/10 bg-white px-4 py-2.5 text-sm">
                </div>
            </div>
        </div>

        {{-- Fees --}}
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <div class="lg:col-span-2 rounded-[28px] border border-black/10 bg-white/80 p-6 shadow-sm">
                <div class="flex items-center justify-between">
                    <div>
                        <h2 class="text-base font-semibold text-slate-900">Frais de l’élève</h2>
                        <p class="mt-1 text-xs text-slate-500">Mensuel + assurance annuelle</p>
                    </div>
                    <span class="rounded-full border border-black/10 bg-white px-3 py-1 text-xs font-semibold text-slate-700">
                        Étape 3
                    </span>
                </div>

                <div class="mt-5 grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-semibold mb-1">Scolarité (mensuel)</label>
                        <input type="number" step="0.01" name="tuition_monthly" required
                               value="{{ old('tuition_monthly', 0) }}"
                               class="fee-input w-full rounded-2xl border border-black/10 bg-white px-4 py-2.5 text-sm
                                      focus:outline-none focus:ring-4 focus:ring-black/10">
                    </div>

                    <div>
                        <label class="block text-sm font-semibold mb-1">Cantine (mensuel)</label>
                        <input type="number" step="0.01" name="canteen_monthly"
                               value="{{ old('canteen_monthly', 0) }}"
                               class="fee-input w-full rounded-2xl border border-black/10 bg-white px-4 py-2.5 text-sm
                                      focus:outline-none focus:ring-4 focus:ring-black/10">
                    </div>

                    <div>
                        <label class="block text-sm font-semibold mb-1">Transport (mensuel)</label>
                        <input type="number" step="0.01" name="transport_monthly"
                               value="{{ old('transport_monthly', 0) }}"
                               class="fee-input w-full rounded-2xl border border-black/10 bg-white px-4 py-2.5 text-sm
                                      focus:outline-none focus:ring-4 focus:ring-black/10">
                    </div>

                    <div>
                        <label class="block text-sm font-semibold mb-1">Assurance (annuelle)</label>
                        <input type="number" step="0.01" name="insurance_yearly"
                               value="{{ old('insurance_yearly', 0) }}"
                               class="w-full rounded-2xl border border-black/10 bg-white px-4 py-2.5 text-sm
                                      focus:outline-none focus:ring-4 focus:ring-black/10">
                    </div>
                </div>

                <div class="mt-4 flex items-center gap-2">
                    <input type="hidden" name="insurance_paid" value="0">
                    <input id="insurance_paid" type="checkbox" name="insurance_paid" value="1"
                           class="rounded border-slate-300 text-slate-900 focus:ring-slate-900"
                           {{ old('insurance_paid') ? 'checked' : '' }}>
                    <label for="insurance_paid" class="text-sm font-semibold">Assurance déjà payée</label>
                </div>
            </div>

            {{-- Transport --}}
            <div class="rounded-[28px] border border-black/10 bg-white/80 p-6 shadow-sm">
                <div class="flex items-center justify-between">
                    <div>
                        <h2 class="text-base font-semibold text-slate-900">Transport scolaire</h2>
                        <p class="mt-1 text-xs text-slate-500">Activer + assigner</p>
                    </div>
                </div>

                <div class="mt-4 flex items-center gap-2">
                    <input type="hidden" name="transport_enabled" value="0">
                    <input id="transport_enabled" type="checkbox" name="transport_enabled" value="1"
                           class="rounded border-slate-300 text-slate-900 focus:ring-slate-900"
                           {{ old('transport_enabled') ? 'checked' : '' }}>
                    <label for="transport_enabled" class="text-sm font-semibold">Transport ON</label>
                </div>

                <div class="mt-4 grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-semibold mb-1">Route</label>
                        <select name="transport_route_id"
                                class="w-full rounded-2xl border border-black/10 bg-white px-4 py-2.5 text-sm
                                       focus:outline-none focus:ring-4 focus:ring-black/10">
                            <option value="">— Choisir —</option>
                            @foreach(($routes ?? collect()) as $r)
                                <option value="{{ $r->id }}" @selected((string)old('transport_route_id') === (string)$r->id)>
                                    {{ $r->route_name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label class="block text-sm font-semibold mb-1">Chauffeur / Bus</label>
                        <select name="transport_vehicle_id"
                                class="w-full rounded-2xl border border-black/10 bg-white px-4 py-2.5 text-sm
                                       focus:outline-none focus:ring-4 focus:ring-black/10">
                            <option value="">— Auto depuis route —</option>
                            @foreach(($vehicles ?? collect()) as $v)
                                <option value="{{ $v->id }}" @selected((string)old('transport_vehicle_id') === (string)$v->id)>
                                    {{ $v->registration_number ?? $v->plate_number ?? ('Véhicule #'.$v->id) }}
                                    @if($v->driver) — {{ $v->driver->name }} @endif
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label class="block text-sm font-semibold mb-1">Période</label>
                        <select name="transport_period"
                                class="w-full rounded-2xl border border-black/10 bg-white px-4 py-2.5 text-sm
                                       focus:outline-none focus:ring-4 focus:ring-black/10">
                            <option value="both" @selected(old('transport_period', 'both') === 'both')>Matin & Soir</option>
                            <option value="morning" @selected(old('transport_period') === 'morning')>Matin</option>
                            <option value="evening" @selected(old('transport_period') === 'evening')>Soir</option>
                        </select>
                    </div>

                    <div>
                        <label class="block text-sm font-semibold mb-1">Point de ramassage</label>
                        <input name="transport_pickup_point" type="text"
                               value="{{ old('transport_pickup_point') }}"
                               class="w-full rounded-2xl border border-black/10 bg-white px-4 py-2.5 text-sm
                                      focus:outline-none focus:ring-4 focus:ring-black/10">
                    </div>
                </div>
            </div>

            {{-- Total card --}}
            <div class="rounded-[28px] border border-black/10 bg-white/80 p-6 shadow-sm">
                <div class="flex items-center justify-between">
                    <div>
                        <h2 class="text-base font-semibold text-slate-900">Résumé</h2>
                        <p class="mt-1 text-xs text-slate-500">Total mensuel (hors assurance)</p>
                    </div>
                    <span class="rounded-full border border-black/10 bg-white px-3 py-1 text-xs font-semibold text-slate-700">
                        MAD
                    </span>
                </div>

                <div class="mt-5 rounded-3xl bg-slate-50 border border-black/10 p-5">
                    <div class="text-xs text-slate-500">Total mensuel</div>
                    <div id="totalDisplay" class="mt-2 text-3xl font-extrabold tracking-tight text-slate-900">0.00</div>
                    <div class="mt-1 text-xs text-slate-500">MAD</div>
                </div>

                <div class="mt-4 text-xs text-slate-500">
                    ℹ️ Le total se calcule automatiquement (scolarité + cantine + transport).
                </div>

                <div class="mt-5 flex gap-2">
                    <a href="{{ route('admin.students.index') }}"
                       class="w-1/2 text-center rounded-2xl border border-black/10 bg-white px-4 py-2 text-sm font-semibold hover:bg-slate-50">
                        Annuler
                    </a>
                    <button class="w-1/2 rounded-2xl bg-black px-4 py-2 text-sm font-semibold text-white hover:bg-slate-900">
                        Créer
                    </button>
                </div>
            </div>
        </div>
    </form>

    <script>
        // ===============================
        // 1) Total fees calculation
        // ===============================
        (function () {
            const totalDisplay = document.getElementById('totalDisplay');

            function calculateTotal() {
                let total = 0;
                document.querySelectorAll('.fee-input').forEach(input => {
                    total += parseFloat(input.value || 0);
                });
                totalDisplay.textContent = total.toFixed(2);
            }

            document.querySelectorAll('.fee-input').forEach(input => {
                input.addEventListener('input', calculateTotal);
            });

            calculateTotal();
        })();

        // ===============================
        // 2) Parent search dropdown
        // ===============================
        (function () {
            const input   = document.getElementById('parentSearch');
            const results = document.getElementById('parentResults');
            const hidden  = document.getElementById('parentId');

            let timer = null;

            function hideResults() {
                results.classList.add('hidden');
                results.innerHTML = '';
            }

            function showResults() {
                results.classList.remove('hidden');
            }

            function escapeHtml(str) {
                return (str ?? '').replace(/[&<>"']/g, (m) => ({
                    '&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#039;'
                }[m]));
            }

            input.addEventListener('input', () => {
                clearTimeout(timer);

                const q = input.value.trim();
                hidden.value = '';

                if (q.length < 2) {
                    hideResults();
                    return;
                }

                timer = setTimeout(async () => {
                    try {
                        const res = await fetch(`{{ route('admin.users.suggest_parents') }}?q=` + encodeURIComponent(q));
                        const data = await res.json();

                        if (!Array.isArray(data) || data.length === 0) {
                            hideResults();
                            return;
                        }

                        results.innerHTML = data.map(p => `
                            <button type="button"
                                class="w-full text-left px-4 py-3 hover:bg-slate-50"
                                data-id="${p.id}"
                                data-label="${escapeHtml(p.label)}">
                                <div class="text-sm font-semibold text-slate-900">${escapeHtml(p.label)}</div>
                                ${p.meta ? `<div class="text-xs text-slate-500">${escapeHtml(p.meta)}</div>` : ``}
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
                if (!e.target.closest('#parentResults') && e.target !== input) {
                    hideResults();
                }
            });
        })();
    </script>
</x-admin-layout>
