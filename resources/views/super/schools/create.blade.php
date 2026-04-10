<x-super-layout title="Nouvelle école">
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-semibold tracking-tight text-slate-900">Créer une école</h1>
            <p class="mt-1 text-sm text-slate-500">غادي يتخلق School + Admin ديالها.</p>
        </div>

        <a href="{{ route('super.dashboard') }}" class="text-sm font-semibold text-slate-700 hover:underline">← Retour</a>
    </div>

    @if($errors->any())
        <div class="mt-6 rounded-3xl border border-red-200 bg-red-50 p-4 text-red-900">
            <ul class="list-disc ml-5">
                @foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('super.schools.store') }}" enctype="multipart/form-data"
          class="mt-8 space-y-5 rounded-[28px] border border-black/10 bg-white/80 p-6 shadow-sm max-w-xl">
        @csrf

        <div>
            <label class="block text-sm font-semibold mb-1">Nom école</label>
            <input name="school_name" value="{{ old('school_name') }}"
                   class="w-full rounded-2xl border border-black/10 bg-white px-4 py-2.5"
                   placeholder="Groupe Scolaire Marie Curie" required>
        </div>

        <div>
            <label class="block text-sm font-semibold mb-1">Slug</label>
            <input name="slug" value="{{ old('slug') }}"
                   class="w-full rounded-2xl border border-black/10 bg-white px-4 py-2.5"
                   placeholder="marie-curie" required>
            <p class="mt-2 text-xs text-slate-500">خاص يكون unique (بحال domain).</p>
        </div>

        <div>
            <label class="block text-sm font-semibold mb-1">Logo (optionnel)</label>
            <input type="file" name="logo" accept="image/*"
                   class="w-full rounded-2xl border border-black/10 bg-white px-4 py-2.5 text-sm">
            <p class="mt-2 text-xs text-slate-500">PNG/JPG — max 2MB.</p>
        </div>

        <hr class="my-2">

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
                <label class="block text-sm font-semibold mb-1">Nom admin</label>
                <input name="admin_name" value="{{ old('admin_name') }}"
                       class="w-full rounded-2xl border border-black/10 bg-white px-4 py-2.5" required>
            </div>

            <div>
                <label class="block text-sm font-semibold mb-1">Email admin</label>
                <input name="admin_email" value="{{ old('admin_email') }}"
                       class="w-full rounded-2xl border border-black/10 bg-white px-4 py-2.5" required>
            </div>
        </div>

        <div>
            <label class="block text-sm font-semibold mb-1">Mot de passe admin</label>
            <input name="admin_password" type="password"
                   class="w-full rounded-2xl border border-black/10 bg-white px-4 py-2.5" required>
        </div>

        <div class="flex items-center justify-end gap-3 pt-2">
            <a href="{{ route('super.dashboard') }}"
               class="rounded-2xl border border-black/10 bg-white px-5 py-2.5 text-sm font-semibold hover:bg-slate-50">
                Annuler
            </a>
            <button class="rounded-2xl bg-black text-white px-5 py-2.5 text-sm font-semibold hover:bg-slate-900">
                Créer école
            </button>
        </div>
    </form>
</x-super-layout>
