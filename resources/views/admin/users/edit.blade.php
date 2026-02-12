<x-admin-layout title="Modifier utilisateur">
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-semibold tracking-tight text-slate-900">Modifier utilisateur</h1>
            <p class="mt-1 text-sm text-slate-500">Changer nom, e-mail, rôle, ou mot de passe.</p>
        </div>
        <a href="{{ route('admin.users.index') }}" class="text-sm font-semibold text-slate-700 hover:underline">← Retour</a>
    </div>

    @if($errors->any())
        <div class="mt-6 rounded-3xl border border-red-200 bg-red-50 p-4 text-red-900">
            <ul class="list-disc ml-5">
                @foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('admin.users.update', $user) }}"
          class="mt-8 rounded-[28px] border border-black/10 bg-white/80 p-6 shadow-sm space-y-5">
        @csrf
        @method('PUT')

        <div>
            <label class="block text-sm font-semibold mb-1">Nom</label>
            <input name="name" value="{{ old('name', $user->name) }}"
                   class="w-full rounded-2xl border border-black/10 bg-white px-4 py-2.5" required />
        </div>

        <div>
            <label class="block text-sm font-semibold mb-1">E-mail</label>
            <input name="email" type="email" value="{{ old('email', $user->email) }}"
                   class="w-full rounded-2xl border border-black/10 bg-white px-4 py-2.5" required />
        </div>

        <div>
            <label class="block text-sm font-semibold mb-1">Téléphone (optionnel)</label>
            <input name="phone" value="{{ old('phone', $user->phone) }}"
                   class="w-full rounded-2xl border border-black/10 bg-white px-4 py-2.5"
                   placeholder="+212..." />
        </div>

        <div>
            <label class="block text-sm font-semibold mb-1">Rôle</label>
            <select name="role" class="w-full rounded-2xl border border-black/10 bg-white px-4 py-2.5" required>
                <option value="admin" @selected(old('role', $user->role) === 'admin')>Admin</option>
                <option value="director" @selected(old('role', $user->role) === 'director')>Directeur</option>
                <option value="teacher" @selected(old('role', $user->role) === 'teacher')>Enseignant</option>
                <option value="parent" @selected(old('role', $user->role) === 'parent')>Parent</option>
                <option value="chauffeur" @selected(old('role', $user->role) === 'chauffeur')>Chauffeur</option>
            </select>
            <p class="mt-1 text-xs text-slate-500">Le directeur est limité aux fonctionnalités pédagogiques.</p>
        </div>

        <div>
            <label class="block text-sm font-semibold mb-1">Nouveau mot de passe (optionnel)</label>
            <input name="password" type="password"
                   class="w-full rounded-2xl border border-black/10 bg-white px-4 py-2.5"
                   placeholder="Laisser vide pour ne pas changer" />
            <p class="mt-1 text-xs text-slate-500">Min. 8 caractères.</p>
        </div>

        <div class="flex items-center justify-end gap-3 pt-2">
            <a href="{{ route('admin.users.index') }}"
               class="rounded-2xl border border-black/10 bg-white px-5 py-2.5 text-sm font-semibold hover:bg-slate-50">
                Annuler
            </a>
            <button class="rounded-2xl bg-black px-5 py-2.5 text-sm font-semibold text-white hover:bg-slate-900">
                Enregistrer
            </button>
        </div>
    </form>
</x-admin-layout>
