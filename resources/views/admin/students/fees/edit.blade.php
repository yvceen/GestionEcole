<x-admin-layout title="Frais de l'élève">
    <div class="flex items-start justify-between gap-4">
        <div>
            <h1 class="text-xl font-semibold text-slate-900">Modifier les frais</h1>
            <p class="text-sm text-slate-500 mt-1">
                {{ $student->full_name }}
                • {{ $student->classroom?->name ?? '-' }}
                • Parent : {{ $student->parentUser?->name ?? '-' }}
            </p>
        </div>

        <a href="{{ route('admin.students.index') }}"
           class="rounded-2xl border border-slate-200 bg-white/70 px-4 py-2 text-sm font-semibold text-slate-800 hover:bg-white">
            Retour
        </a>
    </div>

    @if($errors->any())
        <div class="mt-6 rounded-2xl border border-red-200 bg-red-50 p-4 text-sm text-red-700">
            <ul class="list-disc ml-5">
                @foreach($errors->all() as $e)
                    <li>{{ $e }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form class="mt-6 space-y-5" method="POST" action="{{ route('admin.students.fees.update', $student) }}">
        @csrf
        @method('PUT')

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label class="block text-sm font-semibold mb-1">Scolarité (mensuel)</label>
                <input name="tuition_monthly" type="number" step="0.01"
                       value="{{ old('tuition_monthly', $student->feePlan->tuition_monthly) }}"
                       class="w-full rounded-2xl border border-slate-200 bg-white/70 p-3 focus:ring-0" required>
            </div>

            <div>
                <label class="block text-sm font-semibold mb-1">Transport (mensuel)</label>
                <input name="transport_monthly" type="number" step="0.01"
                       value="{{ old('transport_monthly', $student->feePlan->transport_monthly) }}"
                       class="w-full rounded-2xl border border-slate-200 bg-white/70 p-3 focus:ring-0">
            </div>

            <div>
                <label class="block text-sm font-semibold mb-1">Cantine (mensuel)</label>
                <input name="canteen_monthly" type="number" step="0.01"
                       value="{{ old('canteen_monthly', $student->feePlan->canteen_monthly) }}"
                       class="w-full rounded-2xl border border-slate-200 bg-white/70 p-3 focus:ring-0">
            </div>

            <div>
                <label class="block text-sm font-semibold mb-1">Assurance (annuel)</label>
                <input name="insurance_yearly" type="number" step="0.01"
                       value="{{ old('insurance_yearly', $student->feePlan->insurance_yearly) }}"
                       class="w-full rounded-2xl border border-slate-200 bg-white/70 p-3 focus:ring-0">
            </div>

            <div>
                <label class="block text-sm font-semibold mb-1">Mois de début</label>
                <input name="starts_month" type="number" min="1" max="12"
                       value="{{ old('starts_month', $student->feePlan->starts_month) }}"
                       class="w-full rounded-2xl border border-slate-200 bg-white/70 p-3 focus:ring-0" required>
            </div>
        </div>

        <div>
            <label class="block text-sm font-semibold mb-1">Remarques</label>
            <textarea name="notes" rows="3"
                      class="w-full rounded-2xl border border-slate-200 bg-white/70 p-3 focus:ring-0">{{ old('notes', $student->feePlan->notes) }}</textarea>
        </div>

        <button class="rounded-2xl bg-black px-5 py-3 text-sm font-semibold text-white shadow-sm hover:bg-slate-900">
            Enregistrer les frais
        </button>
    </form>
</x-admin-layout>
