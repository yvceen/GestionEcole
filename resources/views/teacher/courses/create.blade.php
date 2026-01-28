<x-app-layout>
    <div class="max-w-3xl mx-auto p-6">
        <h1 class="text-2xl font-semibold">Ajouter un cours</h1>

        <form class="mt-6 space-y-4" method="POST" action="{{ route('teacher.courses.store') }}" enctype="multipart/form-data">
            @csrf

            <div>
                <label class="text-sm font-semibold text-slate-700">Classe</label>
                <select name="classroom_id" class="mt-1 w-full rounded-2xl border border-black/10 bg-white px-4 py-2">
                    @foreach($classrooms as $cl)
                        <option value="{{ $cl->id }}">
                            {{ $cl->name }} — {{ $cl->level?->name ?? '' }}
                        </option>
                    @endforeach
                </select>
                @error('classroom_id') <div class="text-sm text-rose-600 mt-1">{{ $message }}</div> @enderror
            </div>

            <div>
                <label class="text-sm font-semibold text-slate-700">Titre</label>
                <input name="title" class="mt-1 w-full rounded-2xl border border-black/10 bg-white px-4 py-2"
                       placeholder="Ex: Chapitre 1 - Maths" value="{{ old('title') }}">
                @error('title') <div class="text-sm text-rose-600 mt-1">{{ $message }}</div> @enderror
            </div>

            <div>
                <label class="text-sm font-semibold text-slate-700">Description</label>
                <textarea name="description" rows="5"
                    class="mt-1 w-full rounded-2xl border border-black/10 bg-white px-4 py-2"
                    placeholder="Résumé, consignes, liens...">{{ old('description') }}</textarea>
                @error('description') <div class="text-sm text-rose-600 mt-1">{{ $message }}</div> @enderror
            </div>

            <div>
                <label class="text-sm font-semibold text-slate-700">Fichiers (multi)</label>
                <input type="file" name="files[]" multiple
                    class="mt-1 w-full rounded-2xl border border-black/10 bg-white px-4 py-2">
                @error('files.*') <div class="text-sm text-rose-600 mt-1">{{ $message }}</div> @enderror
                <div class="mt-1 text-xs text-slate-500">PDF, images, docs… (10MB max / fichier)</div>
            </div>

            <div class="pt-2 flex gap-2">
                <button class="rounded-2xl bg-slate-900 px-5 py-2 text-sm font-semibold text-white hover:bg-black">
                    Publier
                </button>
                <a href="{{ route('teacher.courses.index') }}"
                   class="rounded-2xl border border-black/10 bg-white px-5 py-2 text-sm font-semibold text-slate-800">
                    Annuler
                </a>
            </div>
        </form>
    </div>
</x-app-layout>
