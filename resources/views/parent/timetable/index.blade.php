<x-parent-layout title="Emploi du temps enfant">
    <section class="app-card mb-6 p-5">
        <div class="flex flex-col gap-3 md:flex-row md:items-end md:justify-between">
            <div>
                <h1 class="app-title">Emploi du temps de {{ $student->full_name }}</h1>
                <p class="app-subtitle">
                    Classe: {{ $student->classroom?->name ?? '-' }}
                    @if($student->classroom?->level)
                        ({{ $student->classroom->level->name }})
                    @endif
                </p>
            </div>
            <button type="button" onclick="window.print()" class="app-button-secondary">Imprimer</button>
        </div>
    </section>

    @include('partials.timetable-grid', [
        'settings' => $settings,
        'slots' => $slots,
        'selectedClass' => $selectedClass,
        'days' => $days,
        'times' => $times,
        'slotsByDay' => $slotsByDay,
        'lunchBlock' => $lunchBlock,
        'editable' => false,
    ])
</x-parent-layout>
