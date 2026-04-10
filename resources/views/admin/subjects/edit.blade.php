<x-admin-layout title="Modifier une matière">
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-semibold tracking-tight text-slate-900">Modifier une matière</h1>
            <p class="mt-1 text-sm text-slate-500">Mettre à jour le nom et le statut.</p>
        </div>
        <a href="{{ route('admin.subjects.index') }}" class="text-sm font-semibold text-slate-700 hover:underline">← Retour</a>
    </div>

    @if($errors->any())
        <div class="mt-6 rounded-3xl border border-red-200 bg-red-50 p-4 text-red-900">
            <ul class="list-disc ml-5">
                @foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('admin.subjects.update', $subject) }}"
          class="mt-8 rounded-[28px] border border-black/10 bg-white/80 p-6 shadow-sm space-y-5">
        @csrf
        @method('PUT')

        <div>
            <label class="block text-sm font-semibold mb-1">Nom de la matière</label>
            <input name="name" value="{{ old('name', $subject->name) }}"
                   class="w-full rounded-2xl border border-black/10 bg-white px-4 py-2.5" required />
        </div>

        <div class="flex items-center gap-2">
            <input id="is_active" name="is_active" type="checkbox" value="1" @checked(old('is_active', $subject->is_active))
                   class="rounded border-black/20" />
            <label for="is_active" class="text-sm text-slate-700">Matière active</label>
        </div>

        <div class="flex items-center justify-end gap-3 pt-2">
            <a href="{{ route('admin.subjects.index') }}"
               class="rounded-2xl border border-black/10 bg-white px-5 py-2.5 text-sm font-semibold hover:bg-slate-50">
                Annuler
            </a>
            <button class="rounded-2xl bg-black px-5 py-2.5 text-sm font-semibold text-white hover:bg-slate-900">
                Enregistrer
            </button>
        </div>
    </form>
</x-admin-layout>
