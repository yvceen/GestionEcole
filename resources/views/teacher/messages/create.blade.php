<x-teacher-layout title="Nouveau message (Enseignant)">
    <div class="rounded-[28px] border border-black/5 bg-white/70 backdrop-blur-2xl p-6 shadow-[0_22px_60px_-40px_rgba(0,0,0,.45)]">
        <div class="flex items-center justify-between gap-3">
            <div>
                <h1 class="text-xl font-semibold text-slate-900">✉️ Nouveau message</h1>
                <p class="text-sm text-slate-600 mt-1">إلى بغيت ترسل للآباء → كيمشي “En attente” حتى يوافق admin.</p>
            </div>
            <a href="{{ route('teacher.messages.index') }}"
               class="rounded-2xl border border-black/10 bg-white/70 px-4 py-2 text-sm font-semibold hover:bg-white">
                ← Retour
            </a>
        </div>

        <form class="mt-6 grid grid-cols-1 lg:grid-cols-[1fr_340px] gap-6"
              method="POST"
              action="{{ route('teacher.messages.store') }}">
            @csrf

            <div class="rounded-[24px] border border-black/5 bg-white/70 p-5">
                <label class="block text-xs font-semibold text-slate-500">Sujet</label>
                <input name="subject"
                       value="{{ old('subject') }}"
                       class="mt-2 w-full rounded-2xl border border-black/10 bg-white px-4 py-3 text-sm outline-none focus:ring-2 focus:ring-slate-900/10"
                       placeholder="Ex: Rappel devoir / Réunion…" />
                @error('subject') <div class="mt-2 text-xs text-red-600">{{ $message }}</div> @enderror

                <label class="block text-xs font-semibold text-slate-500 mt-5">Message</label>
                <textarea name="body" rows="10"
                          class="mt-2 w-full rounded-2xl border border-black/10 bg-white px-4 py-3 text-sm outline-none focus:ring-2 focus:ring-slate-900/10"
                          placeholder="Votre message…">{{ old('body') }}</textarea>
                @error('body') <div class="mt-2 text-xs text-red-600">{{ $message }}</div> @enderror

                <div class="mt-4 flex items-center gap-2">
                    <button type="submit"
                            class="rounded-2xl bg-slate-900 px-5 py-3 text-sm font-semibold text-white hover:bg-black transition">
                        Envoyer
                    </button>
                    <a href="{{ route('teacher.messages.index') }}"
                       class="rounded-2xl border border-black/10 bg-white/70 px-5 py-3 text-sm font-semibold hover:bg-white">
                        Annuler
                    </a>
                </div>
            </div>

            <div class="rounded-[24px] border border-black/5 bg-white/70 p-5">
                <div class="text-sm font-semibold text-slate-900">Destinataires</div>

                <div class="mt-4">
                    <div class="text-xs font-semibold text-slate-500">Envoyer à une classe (tous les parents)</div>
                    <select name="classroom_id"
                            class="mt-2 w-full rounded-2xl border border-black/10 bg-white px-3 py-2 text-sm">
                        <option value="">— Choisir une classe —</option>
                        @foreach(($classrooms ?? collect()) as $c)
                            <option value="{{ $c->id }}" @selected((string)old('classroom_id') === (string)$c->id)>
                                {{ $c->name ?? $c->label ?? ('Classe #'.$c->id) }}
                            </option>
                        @endforeach
                    </select>
                    @error('classroom_id') <div class="mt-2 text-xs text-red-600">{{ $message }}</div> @enderror
                </div>

                <div class="mt-4 text-center text-xs text-slate-500">— ou —</div>

                <div class="mt-4">
                    <div class="text-xs font-semibold text-slate-500">Choisir parents manuellement</div>
                    <select name="parent_ids[]" multiple
                            class="mt-2 w-full rounded-2xl border border-black/10 bg-white px-3 py-2 text-sm h-32">
                        @foreach(($parents ?? collect()) as $p)
                            <option value="{{ $p->id }}"
                                @selected(collect(old('parent_ids', []))->map(fn($v)=>(string)$v)->contains((string)$p->id))>
                                {{ $p->name ?? ('Parent #'.$p->id) }}
                            </option>
                        @endforeach
                    </select>
                    @error('parent_ids') <div class="mt-2 text-xs text-red-600">{{ $message }}</div> @enderror
                </div>

                <div class="mt-5 rounded-2xl border border-amber-200 bg-amber-50 p-4 text-xs text-amber-900">
                    ✅ هاد الرسالة للآباء = <b>Pending</b> حتى يوافق Admin.
                </div>
            </div>
        </form>
    </div>
</x-teacher-layout>