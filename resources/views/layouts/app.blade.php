<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'My-Edu') }}</title>

    {{-- Favicon --}}
    <link rel="icon" href="{{ asset('images/edulogo.jpg') }}">
    <link rel="shortcut icon" href="{{ asset('images/edulogo.jpg') }}">
    <link rel="apple-touch-icon" href="{{ asset('images/edulogo.jpg') }}">

    {{-- Fonts --}}
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700&display=swap" rel="stylesheet" />

    {{-- Scripts --}}
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="app-shell-body font-sans antialiased text-slate-900">
    <x-theme-shell>
        <div class="min-h-screen">
            @include('layouts.navigation')

            @isset($header)
                <header class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 pt-6">
                    <div class="app-card px-6 py-5">
                        {{ $header }}
                    </div>
                </header>
            @endisset

            <main class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 py-6">
                <div class="app-card p-4 sm:p-6">
                    {{ $slot }}
                </div>
            </main>
        </div>
    </x-theme-shell>
</body>
</html>
