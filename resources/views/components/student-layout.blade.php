@props(['title' => 'Espace Eleve'])

@php
    $user = auth()->user();
    $route = request()->route()?->getName() ?? '';
    $is = fn(string $name) => request()->routeIs($name);
@endphp

<!doctype html>
<html lang="{{ str_replace('_','-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8"/>
    <meta name="viewport" content="width=device-width, initial-scale=1"/>
    <title>{{ $title }}</title>
    @vite(['resources/css/app.css','resources/js/app.js'])
</head>

<body class="app-shell-body text-slate-900">
<x-theme-shell>
    <div class="min-h-screen">
        <header class="sticky top-0 z-40 border-b border-black/5 bg-white/70 backdrop-blur-xl">
            <div class="mx-auto max-w-[1400px] px-4 sm:px-6 lg:px-8">
                <div class="flex h-16 items-center justify-between">
                    <div class="flex items-center gap-3">
                        <x-school-logo :size="44" class="shadow-sm" />
                        <div class="leading-tight">
                            <div class="text-sm font-semibold text-slate-900">{{ $title }}</div>
                            <div class="text-xs text-slate-600">Cours et devoirs de votre classe</div>
                        </div>
                    </div>

                    <div class="flex items-center gap-3">
                        <div class="hidden sm:block text-right">
                            <div class="text-sm font-semibold text-slate-900">{{ $user?->name }}</div>
                            <div class="text-xs text-slate-600 capitalize">{{ $user?->role }}</div>
                        </div>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button class="app-button-soft rounded-2xl bg-slate-900 px-4 py-2 text-sm font-semibold text-white hover:bg-black">
                                Deconnexion
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </header>

        <div class="mx-auto max-w-[1400px] px-4 sm:px-6 lg:px-8 py-8">
            <div class="grid grid-cols-1 lg:grid-cols-[270px_1fr] gap-6">
                <aside class="lg:sticky lg:top-24 h-fit app-animate-fade">
                    <div class="glass-panel p-4">
                        <div class="flex items-center gap-3 px-2 py-2">
                            <div class="h-10 w-10 rounded-2xl bg-slate-900 text-white grid place-items-center text-sm font-semibold">
                                {{ strtoupper(substr($user?->name ?? 'E', 0, 1)) }}
                            </div>
                            <div class="min-w-0">
                                <p class="truncate text-sm font-semibold text-slate-900">{{ $user?->name }}</p>
                                <p class="text-xs text-slate-600">Portail eleve</p>
                            </div>
                        </div>

                        @php
                            $item = "group flex items-center justify-between rounded-2xl border px-3 py-2.5 text-sm font-semibold transition";
                            $active = "bg-slate-900 text-white border-slate-900";
                            $idle = "bg-white/70 text-slate-900 border-black/10 hover:bg-white";
                        @endphp

                        <nav class="mt-3 space-y-2">
                            <a href="{{ route('student.dashboard') }}" class="{{ $item }} {{ $is('student.dashboard') ? $active : $idle }}">
                                <span>Tableau de bord</span><span class="opacity-60">-></span>
                            </a>
                            <a href="{{ route('student.courses.index') }}" class="{{ $item }} {{ $is('student.courses.*') ? $active : $idle }}">
                                <span>Cours</span><span class="opacity-60">-></span>
                            </a>
                            <a href="{{ route('student.homeworks.index') }}" class="{{ $item }} {{ $is('student.homeworks.*') ? $active : $idle }}">
                                <span>Devoirs</span><span class="opacity-60">-></span>
                            </a>
                            <a href="{{ route('profile.edit') }}" class="{{ $item }} {{ $route === 'profile.edit' ? $active : $idle }}">
                                <span>Mon profil</span><span class="opacity-60">-></span>
                            </a>
                        </nav>
                    </div>
                </aside>

                <main class="min-w-0 app-animate-fade">
                    @if(session('success'))
                        <div class="mb-4 rounded-2xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-emerald-900">
                            {{ session('success') }}
                        </div>
                    @endif

                    {{ $slot }}
                </main>
            </div>
        </div>
    </div>
</x-theme-shell>
</body>
</html>
