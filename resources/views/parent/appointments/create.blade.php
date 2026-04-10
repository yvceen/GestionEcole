<x-parent-layout title="Demander un rendez-vous">
    <div class="max-w-3xl mx-auto px-4 sm:px-6 py-6">
        <h1 class="text-2xl font-semibold text-slate-900">Demander un rendez-vous</h1>
        <p class="mt-1 text-sm text-slate-700">Envoyez une demande, l’administration confirmera.</p>

        <form method="POST" action="{{ route('parent.appointments.store') }}"
              class="mt-6 space-y-4 rounded-[28px] border border-black/10 bg-white/80 backdrop-blur-xl p-6 shadow-sm">
            @csrf

            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">Titre</label>
                <input name="title" value="{{ old('title') }}"
                       placeholder="Ex: Rendez-vous pour suivi"
                       class="w-full rounded-2xl border border-black/10 bg-white px-4 py-2.5 text-sm text-slate-900 placeholder:text-slate-400 focus:outline-none focus:ring-2 focus:ring-slate-900/20">
                @error('title')<div class="text-sm text-rose-600 mt-1">{{ $message }}</div>@enderror
            </div>

            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">Date & heure</label>
                <input type="datetime-local" name="scheduled_at" value="{{ old('scheduled_at') }}"
                       class="w-full rounded-2xl border border-black/10 bg-white px-4 py-2.5 text-sm text-slate-900 focus:outline-none focus:ring-2 focus:ring-slate-900/20">
                @error('scheduled_at')<div class="text-sm text-rose-600 mt-1">{{ $message }}</div>@enderror
            </div>

            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">Téléphone (optionnel)</label>
                <input name="parent_phone" value="{{ old('parent_phone') }}"
                       placeholder="06 xx xx xx xx"
                       class="w-full rounded-2xl border border-black/10 bg-white px-4 py-2.5 text-sm text-slate-900 placeholder:text-slate-400 focus:outline-none focus:ring-2 focus:ring-slate-900/20">
            </div>

            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">Message (optionnel)</label>
                <textarea name="message" rows="4"
                          placeholder="Expliquez brièvement votre demande…"
                          class="w-full rounded-2xl border border-black/10 bg-white px-4 py-2.5 text-sm text-slate-900 placeholder:text-slate-400 focus:outline-none focus:ring-2 focus:ring-slate-900/20">{{ old('message') }}</textarea>
            </div>

            <div class="flex items-center gap-2 pt-2">
                <button class="rounded-2xl bg-slate-900 px-6 py-2.5 text-sm font-semibold text-white hover:bg-black">
                    Envoyer
                </button>

                <a href="{{ route('parent.dashboard') }}"
                   class="rounded-2xl border border-black/10 bg-white px-6 py-2.5 text-sm font-semibold text-slate-800 hover:bg-slate-50">
                    Annuler
                </a>
            </div>
        </form>
    </div>
</x-parent-layout>