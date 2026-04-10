<x-admin-layout title="Nouvel emploi du temps">
    <section class="app-card mb-6 p-5">
        <div class="flex flex-col gap-3 md:flex-row md:items-center md:justify-between">
            <div>
                <h1 class="app-title">Ajouter un creneau</h1>
                <p class="app-subtitle">Creer un nouveau creneau dans l emploi du temps.</p>
            </div>
            <a href="{{ route('admin.timetable.settings.edit') }}" class="app-button-secondary">Parametres planning</a>
        </div>
    </section>

    @if($errors->any())
        <section class="app-card mb-6 border-red-200 bg-red-50 p-4 text-sm text-red-700">
            <ul class="space-y-1">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </section>
    @endif

    <section class="app-card p-5">
        <form method="POST" action="{{ route('admin.timetable.store') }}" class="space-y-5">
            @csrf
            @include('admin.timetable._form')

            <div class="flex items-center gap-2">
                <button type="submit" class="app-button-primary">Enregistrer</button>
                <a href="{{ route('admin.timetable.index', ['classroom_id' => old('classroom_id', $selectedClassroomId)]) }}" class="app-button-secondary">Annuler</a>
            </div>
        </form>
    </section>
</x-admin-layout>
