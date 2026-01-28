<x-teacher-layout title="Espace Enseignant">
    <x-slot name="header">Dashboard</x-slot>

    <div class="rounded-3xl border border-slate-200 bg-white p-6">
        <div class="text-2xl font-semibold text-slate-900">Bienvenue 👋</div>
        <div class="mt-1 text-sm text-slate-500">
            Ici vous pouvez publier des cours (et bientôt des devoirs).
        </div>

        <div class="mt-6 grid grid-cols-1 md:grid-cols-3 gap-4">
            <div class="rounded-3xl border border-black/5 bg-slate-50 p-5">
                <div class="text-xs uppercase tracking-wider text-slate-500">Cours publiés</div>
                <div class="mt-2 text-3xl font-semibold">{{ $coursesCount }}</div>
                <div class="mt-2">
                    <a href="{{ route('teacher.courses.index') }}" class="text-sm font-semibold text-slate-900 hover:underline">
                        Gérer mes cours →
                    </a>
                </div>
            </div>

            <div class="rounded-3xl border border-black/5 bg-slate-50 p-5">
                <div class="text-xs uppercase tracking-wider text-slate-500">Devoirs</div>
                <div class="mt-2 text-3xl font-semibold">—</div>
                <div class="mt-2 text-sm text-slate-500">À venir</div>
            </div>

            <div class="rounded-3xl border border-black/5 bg-slate-50 p-5">
                <div class="text-xs uppercase tracking-wider text-slate-500">Conseil</div>
                <div class="mt-2 text-sm text-slate-700">
                    Publiez un cours pour une classe → le parent le verra automatiquement.
                </div>
            </div>
        </div>
    </div>
</x-teacher-layout>
