@props([
    'title' => 'Administration',
])

@php
    $user = auth()->user();
@endphp

<!DOCTYPE html>
<html lang="{{ str_replace('_','-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>{{ $title }}</title>

    {{-- Tailwind / Vite --}}
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-[#F6F7FB] text-slate-900">
    {{-- Soft background blobs --}}
    <div class="pointer-events-none fixed inset-0 -z-10">
        <div class="absolute -top-28 -left-28 h-[34rem] w-[34rem] rounded-full bg-white/70 blur-3xl"></div>
        <div class="absolute top-24 -right-28 h-[34rem] w-[34rem] rounded-full bg-white/60 blur-3xl"></div>
        <div class="absolute bottom-0 left-1/4 h-[34rem] w-[34rem] rounded-full bg-white/50 blur-3xl"></div>
    </div>

    {{-- ADMIN TOPBAR (custom, not Laravel) --}}
    <header class="sticky top-0 z-40">
        <div class="border-b border-black/5 bg-white/70 backdrop-blur-xl">
            <div class="mx-auto max-w-[1400px] px-4 sm:px-6 lg:px-10">
                <div class="flex h-16 items-center justify-between gap-4">
                    {{-- Brand --}}
                    <div class="flex items-center gap-3">
                        <div class="relative">
                            <div class="h-10 w-10 rounded-2xl bg-black text-white grid place-items-center shadow-sm shadow-black/10">
                                <span class="text-sm font-semibold">AR</span>
                            </div>
                            <div class="absolute -bottom-1 -right-1 h-3 w-3 rounded-full bg-emerald-500 ring-2 ring-white"></div>
                        </div>

                        <div class="leading-tight">
                        @php
                        $schoolId = app()->bound('current_school_id') ? app('current_school_id') : null;

    $currentSchool = $schoolId ? \App\Models\School::find($schoolId) : null;
@endphp

<div class="text-sm font-semibold text-slate-900">
    {{ $currentSchool?->name ?? 'École' }}
</div>
<div class="text-xs text-slate-500">
    {{ $currentSchool?->slug ?? 'Panneau d’administration' }}
</div>

                            <div class="text-xs text-slate-500">Panneau d’administration</div>
                        </div>
                    </div>

                    {{-- Search (optional) --}}
                    <div class="hidden lg:block w-[520px]">
                        <div class="flex items-center gap-2 rounded-2xl border border-black/5 bg-white px-3 py-2 shadow-[0_10px_25px_-18px_rgba(0,0,0,.35)]">
                            <svg class="h-4 w-4 text-slate-400" viewBox="0 0 24 24" fill="none">
                                <path d="M21 21l-4.3-4.3m1.8-5.2a7 7 0 11-14 0 7 7 0 0114 0z" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
                            </svg>
                            <input class="w-full border-0 bg-transparent p-0 text-sm text-slate-700 placeholder:text-slate-400 focus:ring-0"
                                   placeholder="Recherche… (bientôt)" disabled />
                            <span class="text-xs text-slate-400">⌘K</span>
                        </div>
                    </div>

                    {{-- Account --}}
                    <div class="flex items-center gap-3">
                        <div class="hidden sm:block text-right">
                            <div class="text-sm font-semibold text-slate-900">{{ $user?->name }}</div>
                            <div class="text-xs text-slate-500 capitalize">{{ $user?->role }}</div>
                        </div>

                        <div class="flex items-center gap-2 rounded-2xl border border-black/5 bg-white px-3 py-2 shadow-[0_10px_25px_-18px_rgba(0,0,0,.35)]">
                            <span class="h-9 w-9 rounded-2xl bg-slate-900 text-white grid place-items-center text-xs font-semibold">
                                {{ strtoupper(substr($user?->name ?? 'A', 0, 1)) }}
                            </span>

                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="text-sm font-semibold text-slate-800 hover:underline">
                                    Déconnexion
                                </button>
                            </form>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </header>

    {{-- Layout --}}
    <div class="mx-auto max-w-[1400px] px-4 sm:px-6 lg:px-10">
        <div class="grid grid-cols-12 gap-6 py-8">
            {{-- Sidebar (smaller) --}}
            <aside class="col-span-12 lg:col-span-3 xl:col-span-2">
                <div class="lg:sticky lg:top-24 space-y-4">
                    <div class="rounded-[28px] border border-black/5 bg-white p-5 shadow-[0_18px_45px_-30px_rgba(0,0,0,.45)]">
                        <div class="flex items-start justify-between gap-3">
                            <div>
                                <div class="text-sm font-semibold text-slate-900">{{ $title }}</div>
                                <div class="mt-1 text-xs text-slate-500">Gestion des opérations</div>
                            </div>
                            <div class="h-10 w-10 rounded-2xl bg-slate-900/5 grid place-items-center">
                                <svg class="h-5 w-5 text-slate-700" viewBox="0 0 24 24" fill="none">
                                    <path d="M4 7h16M4 12h16M4 17h10" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
                                </svg>
                            </div>
                        </div>

                        <div class="mt-5 space-y-2">
                            @php
                                $linkBase = "flex items-center justify-between rounded-2xl px-3 py-2.5 text-sm font-semibold transition";
                                $inactive = "text-slate-700 hover:bg-slate-900/5";
                                $active = "bg-black text-white shadow-sm";
                            @endphp

                            <a href="/admin" class="{{ $linkBase }} {{ request()->is('admin') ? $active : $inactive }}">
                                <span>Tableau de bord</span><span class="opacity-70">→</span>
                            </a>

                            <a href="{{ route('admin.structure.index') }}" class="{{ $linkBase }} {{ request()->is('admin/structure*') ? $active : $inactive }}">
                                <span>Structure scolaire</span><span class="opacity-70">→</span>
                            </a>

                            <a href="/admin/users" class="{{ $linkBase }} {{ request()->is('admin/users*') ? $active : $inactive }}">
                                <span>Utilisateurs</span><span class="opacity-70">→</span>
                            </a>

                            <a href="/admin/students" class="{{ $linkBase }} {{ request()->is('admin/students*') ? $active : $inactive }}">
                                <span>Élèves</span><span class="opacity-70">→</span>
                            </a>

                            <a href="/admin/finance" class="{{ $linkBase }} {{ request()->is('admin/finance*') ? $active : $inactive }}">
                                <span>Finance</span><span class="opacity-70">→</span>
                            </a>

                            <a href="/admin/messages" class="{{ $linkBase }} {{ request()->is('admin/messages*') ? $active : $inactive }}">
                                <span>Messages</span><span class="opacity-70">→</span>
                            </a>
                        </div>
                    </div>

                    <div class="rounded-[28px] bg-black text-white p-5 shadow-[0_20px_55px_-35px_rgba(0,0,0,.55)]">
                        <div class="text-xs uppercase tracking-wider text-white/70">Astuce</div>
                        <div class="mt-2 text-sm font-semibold">Élèves → Frais → Paiements → Reçus</div>
                        <div class="mt-3 text-xs text-white/70">
                            Gardez les données cohérentes et suivez l’historique.
                        </div>
                    </div>
                </div>
            </aside>

            {{-- Main content (bigger) --}}
            <main class="col-span-12 lg:col-span-9 xl:col-span-10">
                <div class="rounded-[32px] border border-black/5 bg-white shadow-[0_22px_60px_-40px_rgba(0,0,0,.50)] overflow-hidden">
                    <div class="px-6 py-5 sm:px-8 sm:py-6 border-b border-black/5">
                        <div class="flex items-center justify-between gap-3">
                            <div class="text-sm font-semibold text-slate-900">{{ $header ?? '' }}</div>
                        </div>
                    </div>

                    <div class="p-6 sm:p-8">
                        {{ $slot }}
                    </div>
                </div>
            </main>
        </div>
    </div>
</body>
</html>
