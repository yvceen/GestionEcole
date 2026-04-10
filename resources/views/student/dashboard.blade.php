<x-student-layout title="Espace Eleve">
    <section class="app-card p-6 sm:p-8">
        <div class="flex flex-col gap-6 md:flex-row md:items-start md:justify-between">
            <div>
                <p class="text-xs font-semibold uppercase tracking-[0.2em] text-slate-500">Bienvenue</p>
                <h1 class="mt-2 text-2xl font-bold text-slate-900">{{ $student->full_name }}</h1>
                <p class="mt-2 text-sm text-slate-600">
                    Classe: <span class="font-semibold text-slate-900">{{ $student->classroom?->name ?? '-' }}</span>
                    @if($student->classroom?->level?->name)
                        | Niveau: <span class="font-semibold text-slate-900">{{ $student->classroom->level->name }}</span>
                    @endif
                </p>
            </div>
            <a href="{{ route('student.courses.index') }}" class="app-button-soft inline-flex items-center justify-center rounded-2xl bg-slate-900 px-5 py-3 text-sm font-semibold text-white hover:bg-black">
                Voir mes cours
            </a>
        </div>
    </section>

    <section class="mt-6 grid grid-cols-1 gap-4 sm:grid-cols-2">
        <a href="{{ route('student.courses.index') }}" class="app-card group p-6 transition hover:-translate-y-0.5">
            <p class="text-xs font-semibold uppercase tracking-[0.2em] text-slate-500">Cours</p>
            <p class="mt-3 text-3xl font-bold text-slate-900">{{ $coursesCount }}</p>
            <p class="mt-2 text-sm text-slate-600">Documents et contenus publies par vos enseignants.</p>
            <p class="mt-4 text-sm font-semibold text-slate-900">Ouvrir -></p>
        </a>

        <a href="{{ route('student.homeworks.index') }}" class="app-card group p-6 transition hover:-translate-y-0.5">
            <p class="text-xs font-semibold uppercase tracking-[0.2em] text-slate-500">Devoirs</p>
            <p class="mt-3 text-3xl font-bold text-slate-900">{{ $homeworksCount }}</p>
            <p class="mt-2 text-sm text-slate-600">Travaux a faire et echeances de votre classe.</p>
            <p class="mt-4 text-sm font-semibold text-slate-900">Ouvrir -></p>
        </a>
    </section>
</x-student-layout>
