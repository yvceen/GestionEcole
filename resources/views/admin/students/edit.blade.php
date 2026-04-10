<x-admin-layout title="Modifier eleve">
    <x-students.header
        title="Modifier eleve"
        subtitle="Mise a jour des informations de l'eleve sans changer la logique metier"
    >
        <x-ui.button :href="route('admin.students.index')" variant="ghost">
            Retour
        </x-ui.button>
    </x-students.header>

    <x-students.form
        mode="edit"
        :action="route('admin.students.update', $student)"
        method="PUT"
        :student="$student"
        :classrooms="$classrooms"
        :parents="$parents"
        :routes="($routes ?? collect())"
        :vehicles="($vehicles ?? collect())"
        :transport-assignment="($transportAssignment ?? null)"
    />
</x-admin-layout>
