<x-admin-layout title="Modifier élève">
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-semibold tracking-tight text-slate-900">Modifier élève</h1>
            <p class="mt-1 text-sm text-slate-500">Mettre à jour les informations et les frais.</p>
        </div>
        <a href="{{ route('admin.students.index') }}" class="text-sm font-semibold text-slate-700 hover:underline">← Retour</a>
    </div>

    @if($errors->any())
        <div class="mt-6 rounded-3xl border border-red-200 bg-red-50 p-4 text-red-900">
            <ul class="list-disc ml-5">
                @foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('admin.students.update', $student) }}"
          class="mt-8 rounded-[28px] border border-black/10 bg-white/80 p-6 shadow-sm space-y-5">
        @csrf
        @method('PUT')

        {{-- Infos élève --}}
        <div>
            <label class="block text-sm font-semibold mb-1">Nom complet</label>
            <input name="full_name" value="{{ old('full_name', $student->full_name) }}"
                   class="w-full rounded-2xl border border-black/10 bg-white px-4 py-2.5" required />
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
                <label class="block text-sm font-semibold mb-1">Date de naissance</label>
                <input name="birth_date" type="date" value="{{ old('birth_date', $student->birth_date) }}"
                       class="w-full rounded-2xl border border-black/10 bg-white px-4 py-2.5" />
            </div>

            <div>
                <label class="block text-sm font-semibold mb-1">Genre</label>
                <select name="gender" class="w-full rounded-2xl border border-black/10 bg-white px-4 py-2.5">
                    <option value="">—</option>
                    <option value="male" @selected(old('gender', $student->gender) === 'male')>Masculin</option>
                    <option value="female" @selected(old('gender', $student->gender) === 'female')>Féminin</option>
                </select>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
                <label class="block text-sm font-semibold mb-1">Classe</label>
                <select name="classroom_id" class="w-full rounded-2xl border border-black/10 bg-white px-4 py-2.5" required>
                    @foreach($classrooms as $c)
                        <option value="{{ $c->id }}" @selected((int)old('classroom_id', $student->classroom_id) === (int)$c->id)>
                            {{ $c->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="block text-sm font-semibold mb-1">Parent</label>
                <select name="parent_user_id" class="w-full rounded-2xl border border-black/10 bg-white px-4 py-2.5">
                    <option value="">—</option>
                    @foreach($parents as $p)
                        <option value="{{ $p->id }}" @selected((int)old('parent_user_id', $student->parent_user_id) === (int)$p->id)>
                            {{ $p->name }} ({{ $p->email }})
                        </option>
                    @endforeach
                </select>
            </div>
        </div>

        <hr class="my-6">

        {{-- Frais --}}
        <h3 class="text-lg font-semibold text-slate-900">Frais de l’élève</h3>

        @php $fee = $student->feePlan; @endphp

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mt-4">
            <div>
                <label class="block text-sm font-semibold mb-1">Frais de scolarité (mensuel)</label>
                <input type="number" step="0.01" name="tuition_monthly"
                       value="{{ old('tuition_monthly', $fee?->tuition_monthly ?? 0) }}"
                       class="fee-input w-full rounded-xl border border-black/10 bg-white px-4 py-2.5" required>
            </div>

            <div>
                <label class="block text-sm font-semibold mb-1">Cantine (mensuel)</label>
                <input type="number" step="0.01" name="canteen_monthly"
                       value="{{ old('canteen_monthly', $fee?->canteen_monthly ?? 0) }}"
                       class="fee-input w-full rounded-xl border border-black/10 bg-white px-4 py-2.5">
            </div>

            <div>
                <label class="block text-sm font-semibold mb-1">Transport (mensuel)</label>
                <input type="number" step="0.01" name="transport_monthly"
                       value="{{ old('transport_monthly', $fee?->transport_monthly ?? 0) }}"
                       class="fee-input w-full rounded-xl border border-black/10 bg-white px-4 py-2.5">
            </div>

            <div>
                <label class="block text-sm font-semibold mb-1">Assurance (annuelle)</label>
                <input type="number" step="0.01" name="insurance_yearly"
                       value="{{ old('insurance_yearly', $fee?->insurance_yearly ?? 0) }}"
                       class="w-full rounded-xl border border-black/10 bg-white px-4 py-2.5">
            </div>

            <div class="flex items-center gap-2 mt-2">
                <input type="hidden" name="insurance_paid" value="0">
                <input id="insurance_paid" type="checkbox" name="insurance_paid" value="1"
                       class="rounded border-slate-300 text-slate-900 focus:ring-slate-900"
                       {{ old('insurance_paid', $fee?->insurance_paid ?? false) ? 'checked' : '' }}>
                <label for="insurance_paid" class="text-sm font-semibold">Assurance déjà payée</label>
            </div>
        </div>

        {{-- Transport --}}
        <div class="mt-6 rounded-[28px] border border-black/10 bg-white/80 p-6 shadow-sm">
            <div class="text-base font-semibold text-slate-900">Transport scolaire</div>

            <div class="mt-3 flex items-center gap-2">
                <input type="hidden" name="transport_enabled" value="0">
                <input id="transport_enabled" type="checkbox" name="transport_enabled" value="1"
                       class="rounded border-slate-300 text-slate-900 focus:ring-slate-900"
                       {{ old('transport_enabled', ($transportAssignment?->is_active ?? false)) ? 'checked' : '' }}>
                <label for="transport_enabled" class="text-sm font-semibold">Transport ON</label>
            </div>

            <div class="mt-4 grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-semibold mb-1">Route</label>
                    <select name="transport_route_id" class="w-full rounded-2xl border border-black/10 bg-white px-4 py-2.5 text-sm">
                        <option value="">— Choisir —</option>
                        @foreach(($routes ?? collect()) as $r)
                            <option value="{{ $r->id }}" @selected((string)old('transport_route_id', $transportAssignment?->route_id) === (string)$r->id)>
                                {{ $r->route_name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-sm font-semibold mb-1">Chauffeur / Bus</label>
                    <select name="transport_vehicle_id" class="w-full rounded-2xl border border-black/10 bg-white px-4 py-2.5 text-sm">
                        <option value="">— Auto depuis route —</option>
                        @foreach(($vehicles ?? collect()) as $v)
                            <option value="{{ $v->id }}" @selected((string)old('transport_vehicle_id', $transportAssignment?->vehicle_id) === (string)$v->id)>
                                {{ $v->registration_number ?? $v->plate_number ?? ('Véhicule #'.$v->id) }}
                                @if($v->driver) — {{ $v->driver->name }} @endif
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-sm font-semibold mb-1">Période</label>
                    <select name="transport_period" class="w-full rounded-2xl border border-black/10 bg-white px-4 py-2.5 text-sm">
                        <option value="both" @selected(old('transport_period', $transportAssignment?->period ?? 'both') === 'both')>Matin & Soir</option>
                        <option value="morning" @selected(old('transport_period', $transportAssignment?->period) === 'morning')>Matin</option>
                        <option value="evening" @selected(old('transport_period', $transportAssignment?->period) === 'evening')>Soir</option>
                    </select>
                </div>

                <div>
                    <label class="block text-sm font-semibold mb-1">Point de ramassage</label>
                    <input name="transport_pickup_point" type="text"
                           value="{{ old('transport_pickup_point', $transportAssignment?->pickup_point) }}"
                           class="w-full rounded-2xl border border-black/10 bg-white px-4 py-2.5 text-sm">
                </div>
            </div>
        </div>

        {{-- TOTAL --}}
        <div class="mt-6 rounded-xl bg-slate-100 p-4">
            <div class="text-sm text-slate-500">Total mensuel (hors assurance)</div>
            <div id="totalDisplay" class="text-2xl font-bold text-slate-900">0.00 MAD</div>
        </div>

        <div class="flex items-center justify-end gap-3 pt-2">
            <a href="{{ route('admin.students.index') }}"
               class="rounded-2xl border border-black/10 bg-white px-5 py-2.5 text-sm font-semibold hover:bg-slate-50">
                Annuler
            </a>
            <button class="rounded-2xl bg-black px-5 py-2.5 text-sm font-semibold text-white hover:bg-slate-900">
                Enregistrer
            </button>
        </div>
    </form>

    {{-- ✅ Script total (بعد الفورم) --}}
    <script>
        (function () {
            const totalDisplay = document.getElementById('totalDisplay');

            function calculateTotal() {
                let total = 0;
                document.querySelectorAll('.fee-input').forEach(input => {
                    total += parseFloat(input.value || 0);
                });
                totalDisplay.textContent = total.toFixed(2) + ' MAD';
            }

            document.querySelectorAll('.fee-input').forEach(input => {
                input.addEventListener('input', calculateTotal);
            });

            calculateTotal();
        })();
    </script>
</x-admin-layout>
