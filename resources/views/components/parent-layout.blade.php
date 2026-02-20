@props(['title' => 'Espace Parent'])

@php
    use Illuminate\Support\Facades\Route;

    $nav = [
        ['label' => 'Tableau de bord', 'route' => 'parent.dashboard'],
        ['label' => 'Mes enfants', 'route' => 'parent.children.index'],
        ['label' => 'Cours', 'route' => 'parent.courses.index'],
        ['label' => 'Devoirs', 'route' => 'parent.homeworks.index'],
    ];

    if (Route::has('parent.appointments.create')) {
        $nav[] = ['label' => 'Rendez-vous', 'route' => 'parent.appointments.create'];
    }
    if (Route::has('parent.messages.index')) {
        $nav[] = ['label' => 'Messagerie', 'route' => 'parent.messages.index'];
    }
    if (Route::has('parent.notifications.index')) {
        $nav[] = ['label' => 'Notifications', 'route' => 'parent.notifications.index'];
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
    <x-app-shell :links="$nav" navigation-title="Portail parent">
        <div class="ui-scope space-y-6">
            <section class="app-card p-5">
                <h1 class="app-title">{{ $title }}</h1>
                <p class="app-subtitle">Suivi de vos enfants, cours et devoirs.</p>
            </section>

            @if(session('success'))
                <x-ui.alert variant="success">{{ session('success') }}</x-ui.alert>
            @endif

            {{ $slot }}
        </div>
    </x-app-shell>
</body>
</html>
