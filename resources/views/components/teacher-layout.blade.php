@props(['title' => 'Espace Enseignant'])

@php
    use Illuminate\Support\Facades\Route;

    $nav = [
        ['label' => 'Tableau de bord', 'route' => 'teacher.dashboard'],
        ['label' => 'Cours', 'route' => 'teacher.courses.index'],
        ['label' => 'Devoirs', 'route' => 'teacher.homeworks.index'],
    ];

    if (Route::has('teacher.grades.index')) {
        $nav[] = ['label' => 'Notes', 'route' => 'teacher.grades.index'];
    }
    if (Route::has('teacher.attendance.index')) {
        $nav[] = ['label' => 'Absences', 'route' => 'teacher.attendance.index'];
    }
    if (Route::has('teacher.assessments.index')) {
        $nav[] = ['label' => 'Evaluations', 'route' => 'teacher.assessments.index'];
    }
    if (Route::has('teacher.messages.index')) {
        $nav[] = ['label' => 'Messagerie', 'route' => 'teacher.messages.index'];
    }
    if (Route::has('teacher.timetable.index')) {
        $nav[] = ['label' => 'Emploi du temps', 'route' => 'teacher.timetable.index'];
    }
    if (Route::has('teacher.notifications.index')) {
        $nav[] = ['label' => 'Notifications', 'route' => 'teacher.notifications.index'];
    }
@endphp

<!doctype html>
<html lang="{{ str_replace('_','-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8"/>
    <meta name="viewport" content="width=device-width, initial-scale=1"/>
    <title>MyEdu</title>
    <link rel="icon" href="{{ asset('images/edulogo.jpg') }}?v=3">
    <link rel="shortcut icon" href="{{ asset('images/edulogo.jpg') }}?v=3">
    <link rel="apple-touch-icon" href="{{ asset('images/edulogo.jpg') }}?v=3">
    @vite(['resources/css/app.css','resources/js/app.js'])
</head>
<body class="app-shell-body">
    <x-app-shell :links="$nav" navigation-title="Portail enseignant">
        <div class="ui-scope space-y-6">
            <section class="app-card p-5">
                <h1 class="app-title">{{ $title }}</h1>
                <p class="app-subtitle">Gestion pedagogique de vos classes.</p>
            </section>

            @if(session('success'))
                <x-ui.alert variant="success">{{ session('success') }}</x-ui.alert>
            @endif

            {{ $slot }}
        </div>
    </x-app-shell>
</body>
</html>
