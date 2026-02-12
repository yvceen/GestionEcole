<x-parent-layout title="Nouveau message (Parent)">
    <div class="rounded-[28px] border border-black/5 bg-white/70 backdrop-blur-2xl p-6 shadow-[0_22px_60px_-40px_rgba(0,0,0,.45)]">
        <div class="flex items-center justify-between gap-3">
            <div>
                <h1 class="text-xl font-semibold text-slate-900">Nouveau message</h1>
                <p class="text-sm text-slate-600 mt-1">Envoyer un message à un admin ou un enseignant.</p>
            </div>
            <a href="{{ route('parent.messages.index') }}"
               class="rounded-2xl border border-black/10 bg-white/70 px-4 py-2 text-sm font-semibold hover:bg-white">
                ← Retour
            </a>
        </div>

        <form class="mt-6 grid grid-cols-1 lg:grid-cols-[1fr_340px] gap-6"
              method="POST"
              action="{{ route('parent.messages.store') }}">
            @csrf

            <div class="rounded-[24px] border border-black/5 bg-white/70 p-5">
                <label class="block text-xs font-semibold text-slate-500">Sujet</label>
                <input name="subject"
                       value="{{ old('subject') }}"
                       class="mt-2 w-full rounded-2xl border border-black/10 bg-white px-4 py-3 text-sm outline-none focus:ring-2 focus:ring-slate-900/10"
                       placeholder="Ex: Absence / سؤال / Rendez-vous…" />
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
                    <a href="{{ route('parent.messages.index') }}"
                       class="rounded-2xl border border-black/10 bg-white/70 px-5 py-3 text-sm font-semibold hover:bg-white">
                        Annuler
                    </a>
                </div>
            </div>

            <div class="rounded-[24px] border border-black/5 bg-white/70 p-5">
                <div class="text-sm font-semibold text-slate-900">Destinataire</div>
                <div class="text-xs text-slate-500 mt-1">Choisir Admin / Teacher.</div>

                <select name="recipient_id"
                        class="mt-4 w-full rounded-2xl border border-black/10 bg-white px-3 py-2 text-sm">
                    <option value="">— Choisir —</option>
                    @foreach(($recipients ?? collect()) as $u)
                        <option value="{{ $u->id }}" @selected((string)old('recipient_id') === (string)$u->id)>
                            {{ $u->name ?? ('User #'.$u->id) }} ({{ $u->role ?? 'user' }})
                        </option>
                    @endforeach
                </select>
                @error('recipient_id') <div class="mt-2 text-xs text-red-600">{{ $message }}</div> @enderror

                <div class="mt-5 rounded-2xl border border-black/5 bg-white/60 p-4 text-xs text-slate-600">
                    ✅ Message envoyé مباشرة (Approved).
                </div>
            </div>
        </form>
    </div>
</x-parent-layout>
