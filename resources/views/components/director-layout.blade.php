@props(['title' => 'Espace Directeur'])

@php
    use Illuminate\Support\Facades\Route;

    $nav = [
        ['label' => 'Tableau de bord', 'route' => 'director.dashboard'],
        ['label' => 'Suivi', 'route' => 'director.monitoring'],
        ['label' => 'Enseignants', 'route' => 'director.teachers.index'],
        ['label' => 'Eleves', 'route' => 'director.students.index'],
        ['label' => 'Parents', 'route' => 'director.parents.index'],
    ];

    if (Route::has('director.results.index')) {
        $nav[] = ['label' => 'Resultats', 'route' => 'director.results.index'];
    }
    if (Route::has('director.support.index')) {
        $nav[] = ['label' => 'Soutien', 'route' => 'director.support.index'];
    }
    if (Route::has('director.councils.index')) {
        $nav[] = ['label' => 'Conseils', 'route' => 'director.councils.index'];
    }
    if (Route::has('director.reports.index')) {
        $nav[] = ['label' => 'Rapports', 'route' => 'director.reports.index'];
    }
    if (Route::has('director.messages.index')) {
        $nav[] = ['label' => 'Messagerie', 'route' => 'director.messages.index'];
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
    <x-app-shell :links="$nav" navigation-title="Portail direction">
        <div class="ui-scope space-y-6">
            <section class="app-card p-5">
                <h1 class="app-title">{{ $title }}</h1>
                <p class="app-subtitle">Pilotage academique et suivi des indicateurs.</p>
            </section>

            @if(session('success'))
                <x-ui.alert variant="success">{{ session('success') }}</x-ui.alert>
            @endif

            {{ $slot }}
        </div>
    </x-app-shell>
</body>
</html>
