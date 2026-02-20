@props(['title' => 'Administration'])

@php
    use Illuminate\Support\Facades\Route;

    $route = request()->route()?->getName() ?? '';
    $is = fn(string $name) => str_starts_with($route, $name);

    $nav = [
        ['label' => 'Tableau de bord', 'route' => 'admin.dashboard'],
        ['label' => 'Structure', 'route' => 'admin.structure.index'],
        ['label' => 'Eleves', 'route' => 'admin.students.index'],
        ['label' => 'Utilisateurs', 'route' => 'admin.users.index'],
        ['label' => 'Finance', 'route' => 'admin.finance.index'],
    ];

    if (Route::has('admin.subjects.index')) {
        $nav[] = ['label' => 'Matieres', 'route' => 'admin.subjects.index'];
    }
    if (Route::has('admin.homeworks.index')) {
        $nav[] = ['label' => 'Devoirs', 'route' => 'admin.homeworks.index'];
    }
    if (Route::has('admin.teachers.pedagogy')) {
        $nav[] = ['label' => 'Pedagogie enseignants', 'route' => 'admin.teachers.pedagogy'];
    }
    if (Route::has('admin.news.index')) {
        $nav[] = ['label' => 'Actualites', 'route' => 'admin.news.index'];
    }
    if (Route::has('admin.appointments.index')) {
        $nav[] = ['label' => 'Rendez-vous', 'route' => 'admin.appointments.index'];
    }
    if (Route::has('admin.school-life.index')) {
        $nav[] = ['label' => 'Vie scolaire', 'route' => 'admin.school-life.index'];
    }
    if (Route::has('admin.messages.index')) {
        $nav[] = ['label' => 'Messagerie', 'route' => 'admin.messages.index'];
    }
    if (Route::has('admin.timetable.index')) {
        $nav[] = ['label' => 'Emploi du temps', 'route' => 'admin.timetable.index'];
    }
    if (Route::has('admin.transport.index')) {
        $nav[] = ['label' => 'Transport scolaire', 'route' => 'admin.transport.index'];
    }
    if (Route::has('admin.notifications.index')) {
        $nav[] = ['label' => 'Notifications', 'route' => 'admin.notifications.index'];
    }

    $activeNav = array_values(array_filter($nav, fn(array $item) => Route::has($item['route']) && (request()->routeIs($item['route']) || request()->routeIs(str_replace('.index', '.*', $item['route'])))));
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
    <x-app-shell :links="$nav" navigation-title="Administration">
        <div class="ui-scope space-y-6">
            <section class="app-card p-5">
                <h1 class="app-title">{{ $title }}</h1>
                <p class="app-subtitle">
                    @if(app()->bound('current_school') && app('current_school'))
                        {{ app('current_school')->name }}
                    @elseif(app()->bound('current_school_id') && app('current_school_id'))
                        Etablissement #{{ app('current_school_id') }}
                    @else
                        Espace administration
                    @endif
                </p>
                @if(count($activeNav))
                    <div class="mt-3 flex flex-wrap gap-2">
                        @foreach($activeNav as $item)
                            <x-ui.badge variant="info">{{ $item['label'] }}</x-ui.badge>
                        @endforeach
                    </div>
                @endif
            </section>

            @if(session('success'))
                <x-ui.alert variant="success">{{ session('success') }}</x-ui.alert>
            @endif

            {{ $slot }}
        </div>
    </x-app-shell>
</body>
</html>
