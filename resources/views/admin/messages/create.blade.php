<x-admin-layout title="Nouveau message">
    <div class="max-w-6xl mx-auto">
        <div class="flex items-center justify-between mb-6">
            <div>
                <h1 class="text-2xl font-semibold text-slate-900">Nouveau message</h1>
                <p class="text-sm text-slate-600">Envoyez un message à une classe ou à des utilisateurs.</p>
            </div>
            <a href="{{ route('admin.messages.index') }}"
               class="inline-flex items-center gap-2 rounded-xl border border-slate-200 bg-white px-4 py-2 text-sm font-semibold text-slate-700 hover:bg-slate-50">
                ← Retour
            </a>
        </div>

        @if($errors->any())
            <div class="mb-5 rounded-2xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-800">
                <div class="font-semibold mb-1">Erreurs</div>
                <ul class="list-disc pl-5">
                    @foreach($errors->all() as $e)
                        <li>{{ $e }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('admin.messages.store') }}" class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            @csrf

            {{-- Left / Compose --}}
            <div class="lg:col-span-2 rounded-2xl border border-slate-200 bg-white p-5">
                <label class="block text-sm font-semibold text-slate-800">Sujet</label>
                <input name="subject" value="{{ old('subject') }}"
                       class="mt-2 w-full rounded-xl border border-slate-200 bg-white px-4 py-3 text-sm outline-none focus:ring-2 focus:ring-slate-900/10"
                       placeholder="Ex: Réunion, Rappel, Informations..." />

                <label class="block text-sm font-semibold text-slate-800 mt-5">Message</label>
                <textarea name="body" rows="11"
                          class="mt-2 w-full rounded-xl border border-slate-200 bg-white px-4 py-3 text-sm outline-none focus:ring-2 focus:ring-slate-900/10"
                          placeholder="Écrivez votre message...">{{ old('body') }}</textarea>

                <div class="mt-5 flex items-center gap-2">
                    <button type="submit"
                            class="inline-flex items-center justify-center rounded-xl bg-slate-900 px-5 py-3 text-sm font-semibold text-white hover:bg-black">
                        Envoyer
                    </button>
                    <a href="{{ route('admin.messages.index', ['folder' => 'sent']) }}"
                       class="inline-flex items-center justify-center rounded-xl border border-slate-200 bg-white px-5 py-3 text-sm font-semibold text-slate-700 hover:bg-slate-50">
                        Voir les envoyés
                    </a>
                </div>
            </div>

            {{-- Right / Recipients --}}
            <div class="rounded-2xl border border-slate-200 bg-white p-5">
                <div class="flex items-center justify-between">
                    <div>
                        <div class="text-sm font-semibold text-slate-900">Destinataires</div>
                        <div class="text-xs text-slate-500">Choisissez une option.</div>
                    </div>
                </div>

                <div class="mt-4 rounded-xl border border-slate-200 bg-slate-50 p-4">
                    <div class="text-xs font-semibold text-slate-700 uppercase tracking-wide">Option 1</div>
                    <div class="mt-2 text-sm font-semibold text-slate-900">Envoyer à une classe</div>
                    <select name="classroom_id"
                            class="mt-3 w-full rounded-xl border border-slate-200 bg-white px-3 py-2 text-sm">
                        <option value="">— Choisir une classe —</option>
                        @foreach(($classrooms ?? collect()) as $c)
                            <option value="{{ $c->id }}" @selected((string)old('classroom_id') === (string)$c->id)>
                                {{ $c->name ?? ('Classe #'.$c->id) }}
                            </option>
                        @endforeach
                    </select>
                    <p class="mt-2 text-xs text-slate-500">Si vous sélectionnez une classe, ne choisissez pas d’utilisateurs.</p>
                </div>

                <div class="my-4 text-center text-xs text-slate-500">OU</div>

                <div class="rounded-xl border border-slate-200 bg-slate-50 p-4">
                    <div class="text-xs font-semibold text-slate-700 uppercase tracking-wide">Option 2</div>
                    <div class="mt-2 text-sm font-semibold text-slate-900">Choisir des utilisateurs</div>

                    <div class="mt-3">
                        <div class="text-xs font-semibold text-slate-600 mb-2">Parents</div>
                        <select name="parent_ids[]" multiple
                                class="w-full rounded-xl border border-slate-200 bg-white px-3 py-2 text-sm h-32">
                            @foreach(($parents ?? collect()) as $p)
                                <option value="{{ $p->id }}" @selected(in_array($p->id, old('parent_ids', [])))>
                                    {{ $p->name ?? ('Parent #'.$p->id) }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mt-4">
                        <div class="text-xs font-semibold text-slate-600 mb-2">Enseignants</div>
                        <select name="teacher_ids[]" multiple
                                class="w-full rounded-xl border border-slate-200 bg-white px-3 py-2 text-sm h-32">
                            @foreach(($teachers ?? collect()) as $t)
                                <option value="{{ $t->id }}" @selected(in_array($t->id, old('teacher_ids', [])))>
                                    {{ $t->name ?? ('Enseignant #'.$t->id) }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <p class="mt-3 text-xs text-slate-500">
                        Vous pouvez sélectionner plusieurs destinataires.
                    </p>
                </div>
            </div>
        </form>
    </div>
</x-admin-layout>