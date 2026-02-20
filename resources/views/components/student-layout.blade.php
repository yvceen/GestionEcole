@props(['title' => 'Espace Eleve'])

@php
    use Illuminate\Support\Facades\Route;

    $nav = [
        ['label' => 'Tableau de bord', 'route' => 'student.dashboard'],
        ['label' => 'Mes cours', 'route' => 'student.courses.index'],
        ['label' => 'Mes devoirs', 'route' => 'student.homeworks.index'],
        ['label' => 'Mon profil', 'route' => 'profile.edit'],
    ];

    if (Route::has('student.timetable.index')) {
        array_splice($nav, 3, 0, [[
            'label' => 'Emploi du temps',
            'route' => 'student.timetable.index',
        ]]);
    }
    if (Route::has('student.notifications.index')) {
        $nav[] = ['label' => 'Notifications', 'route' => 'student.notifications.index'];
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
    <x-app-shell :links="$nav" navigation-title="Portail eleve">
        <div class="ui-scope space-y-6">
            <section class="app-card p-5">
                <h1 class="app-title">{{ $title }}</h1>
                <p class="app-subtitle">Consultez vos cours et devoirs.</p>
            </section>

            @if(session('success'))
                <x-ui.alert variant="success">{{ session('success') }}</x-ui.alert>
            @endif

            {{ $slot }}
        </div>
    </x-app-shell>
</body>
</html>
