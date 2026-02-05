{{-- resources/views/components/parent-layout.blade.php --}}
@props([
    'title' => 'Espace Parent',
])

@php
    $user = auth()->user();

    // routes exist in your app
    $rDashboard = route('parent.dashboard');
    $rCourses   = route('parent.courses.index');
    $rHomeworks = route('parent.homeworks.index');

    $isActive = function (string $name) {
        return request()->routeIs($name);
    };
@endphp

<!DOCTYPE html>
<html lang="{{ str_replace('_','-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title }}</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        @keyframes floaty { 0%{transform:translate3d(0,0,0) scale(1)} 50%{transform:translate3d(10px,-12px,0) scale(1.03)} 100%{transform:translate3d(0,0,0) scale(1)} }
        @keyframes shimmer { 0%{transform:translateX(-40%)} 100%{transform:translateX(140%)} }
        @keyframes pulseGlow { 0%,100%{ opacity:.35 } 50%{ opacity:.65 } }
        .blob-anim{animation:floaty 10s ease-in-out infinite}
        .blob-anim2{animation:floaty 13s ease-in-out infinite}
        .blob-anim3{animation:floaty 16s ease-in-out infinite}
        .glowPulse { animation: pulseGlow 5.5s ease-in-out infinite; }
        .shimmer::after{
            content:""; position:absolute; inset:-2px;
            background:linear-gradient(115deg, transparent 0%, rgba(255,255,255,.55) 45%, transparent 60%);
            transform:translateX(-40%);
            animation:shimmer 2.8s ease-in-out infinite;
            opacity:.35;
            pointer-events:none;
        }
        html{scroll-behavior:smooth}
    </style>
</head>

<body class="bg-[#F6F7FB] text-slate-900">

    {{-- Background --}}
    <div class="pointer-events-none fixed inset-0 -z-10 overflow-hidden">
        <div class="blob-anim absolute -top-32 -left-40 h-[36rem] w-[36rem] rounded-full bg-gradient-to-br from-indigo-200/60 via-fuchsia-200/30 to-white/10 blur-3xl"></div>
        <div class="blob-anim2 absolute top-10 -right-48 h-[38rem] w-[38rem] rounded-full bg-gradient-to-br from-emerald-200/55 via-cyan-200/25 to-white/10 blur-3xl"></div>
        <div class="blob-anim3 absolute -bottom-40 left-1/4 h-[40rem] w-[40rem] rounded-full bg-gradient-to-br from-slate-200/45 via-white/10 to-white/0 blur-3xl"></div>

        <div class="absolute inset-0 opacity-[0.06]"
             style="background-image: linear-gradient(to right, rgba(15,23,42,.25) 1px, transparent 1px), linear-gradient(to bottom, rgba(15,23,42,.25) 1px, transparent 1px); background-size: 44px 44px;"></div>
    </div>

    {{-- Mobile overlay --}}
    <div id="sidebarOverlay" class="fixed inset-0 z-40 hidden bg-black/30 backdrop-blur-sm"></div>

    {{-- Layout wrapper --}}
    <div class="min-h-screen">

        {{-- Topbar --}}
        <header class="sticky top-0 z-50">
            <div class="border-b border-black/5 bg-white/70 backdrop-blur-xl">
                <div class="mx-auto max-w-[1600px] px-4 sm:px-6 lg:px-8">
                    <div class="flex h-16 items-center justify-between gap-3">

                        <div class="flex items-center gap-3">
                            {{-- Mobile menu btn --}}
                            <button id="openSidebar"
                                class="lg:hidden inline-flex h-10 w-10 items-center justify-center rounded-2xl border border-black/10 bg-white/80 hover:bg-white transition shadow-sm"
                                aria-label="Open menu">
                                <svg class="h-5 w-5 text-slate-700" viewBox="0 0 24 24" fill="none">
                                    <path d="M4 7h16M4 12h16M4 17h16" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
                                </svg>
                            </button>

                            {{-- Brand --}}
                            <div class="flex items-center gap-3">
                                <div class="relative">
                                    <div class="h-10 w-10 rounded-2xl bg-slate-900 text-white grid place-items-center shadow-sm shadow-black/10">
                                        <span class="text-sm font-semibold">P</span>
                                    </div>
                                    <div class="glowPulse absolute -bottom-1 -right-1 h-3 w-3 rounded-full bg-emerald-500 ring-2 ring-white"></div>
                                </div>
                                <div class="leading-tight">
                                    <div class="text-sm font-semibold text-slate-900">{{ $title }}</div>
                                    <div class="text-xs text-slate-500">Suivi • Cours • Devoirs</div>
                                </div>
                            </div>
                        </div>

                        {{-- Quick actions --}}
                        <div class="hidden md:flex items-center gap-2">
                            <a href="{{ $rCourses }}"
                               class="relative overflow-hidden rounded-2xl border border-black/10 bg-white/70 px-4 py-2 text-sm font-semibold text-slate-900 hover:bg-white transition shadow-sm">
                                Mes cours
                            </a>
                            <a href="{{ $rHomeworks }}"
                               class="relative overflow-hidden rounded-2xl border border-black/10 bg-white/70 px-4 py-2 text-sm font-semibold text-slate-900 hover:bg-white transition shadow-sm">
                                Devoirs
                            </a>

                            {{-- ✅ Messagerie (only if route exists, no crash) --}}
                            @if(\Illuminate\Support\Facades\Route::has('parent.messages.index'))
                                <a href="{{ route('parent.messages.index') }}"
                                   class="relative overflow-hidden rounded-2xl border border-black/10 bg-white/70 px-4 py-2 text-sm font-semibold text-slate-900 hover:bg-white transition shadow-sm">
                                    Messagerie
                                </a>
                            @endif
                        </div>

                        {{-- Account --}}
                        <div class="flex items-center gap-2">
                            <div class="hidden sm:block text-right">
                                <div class="text-sm font-semibold text-slate-900">{{ $user?->name }}</div>
                                <div class="text-xs text-slate-500 capitalize">{{ $user?->role }}</div>
                            </div>

                            <div class="flex items-center gap-2 rounded-2xl border border-black/5 bg-white px-3 py-2 shadow-[0_10px_25px_-18px_rgba(0,0,0,.35)]">
                                <span class="h-9 w-9 rounded-2xl bg-slate-900 text-white grid place-items-center text-xs font-semibold">
                                    {{ strtoupper(substr($user?->name ?? 'P', 0, 1)) }}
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

        {{-- Content area with sidebar --}}
        <div class="mx-auto max-w-[1600px] px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-[300px_1fr] gap-6 py-8">

                {{-- Sidebar --}}
                <aside id="sidebar"
                    class="fixed lg:static z-50 lg:z-auto top-16 left-0 h-[calc(100vh-4rem)] lg:h-auto w-[86vw] max-w-[320px] lg:w-auto
                           -translate-x-full lg:translate-x-0 transition-transform duration-200 ease-out
                           lg:rounded-[28px] rounded-r-[28px]
                           border border-black/5 bg-white/70 backdrop-blur-2xl shadow-[0_22px_70px_-55px_rgba(0,0,0,.60)] lg:shadow-[0_18px_55px_-45px_rgba(0,0,0,.50)]
                           overflow-hidden">

                    <div class="relative p-5">
                        <div class="absolute inset-0 pointer-events-none">
                            <div class="absolute -top-16 -right-20 h-56 w-56 rounded-full bg-gradient-to-br from-indigo-200/55 to-white/10 blur-3xl"></div>
                            <div class="absolute -bottom-20 -left-20 h-56 w-56 rounded-full bg-gradient-to-tr from-emerald-200/45 to-white/10 blur-3xl"></div>
                        </div>

                        <div class="relative">
                            <div class="flex items-center justify-between">
                                <div>
                                    <div class="text-xs font-semibold uppercase tracking-wider text-slate-500">Navigation</div>
                                    <div class="mt-1 text-sm font-semibold text-slate-900">Espace Parent</div>
                                </div>

                                <button id="closeSidebar"
                                    class="lg:hidden inline-flex h-10 w-10 items-center justify-center rounded-2xl border border-black/10 bg-white/80 hover:bg-white transition shadow-sm"
                                    aria-label="Close menu">
                                    <svg class="h-5 w-5 text-slate-700" viewBox="0 0 24 24" fill="none">
                                        <path d="M6 6l12 12M18 6L6 18" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
                                    </svg>
                                </button>
                            </div>

                            <div class="mt-4 space-y-2">
                                @php
                                    $item = "group flex items-center justify-between rounded-2xl px-4 py-3 text-sm font-semibold transition border";
                                    $active = "bg-slate-900 text-white border-slate-900 shadow-[0_18px_45px_-30px_rgba(0,0,0,.55)]";
                                    $idle   = "bg-white/70 text-slate-900 border-black/5 hover:bg-white";
                                @endphp

                                <a href="{{ $rDashboard }}"
                                   class="{{ $item }} {{ $isActive('parent.dashboard') ? $active : $idle }}">
                                    <span class="flex items-center gap-2">
                                        <svg class="h-5 w-5 opacity-90" viewBox="0 0 24 24" fill="none">
                                            <path d="M4 10.5l8-7 8 7V20a1.5 1.5 0 01-1.5 1.5H5.5A1.5 1.5 0 014 20v-9.5z" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
                                        </svg>
                                        Dashboard
                                    </span>
                                    <span class="opacity-70">→</span>
                                </a>

                                <a href="{{ $rCourses }}"
                                   class="{{ $item }} {{ $isActive('parent.courses.index') ? $active : $idle }}">
                                    <span class="flex items-center gap-2">
                                        <svg class="h-5 w-5 opacity-90" viewBox="0 0 24 24" fill="none">
                                            <path d="M4 19V6a2 2 0 012-2h12a2 2 0 012 2v13" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
                                            <path d="M7 8h10M7 12h10M7 16h6" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
                                        </svg>
                                        Cours
                                    </span>
                                    <span class="opacity-70">→</span>
                                </a>

                                <a href="{{ $rHomeworks }}"
                                   class="{{ $item }} {{ $isActive('parent.homeworks.index') ? $active : $idle }}">
                                    <span class="flex items-center gap-2">
                                        <svg class="h-5 w-5 opacity-90" viewBox="0 0 24 24" fill="none">
                                            <path d="M8 7V5a2 2 0 012-2h4a2 2 0 012 2v2" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
                                            <path d="M6 7h12v14H6V7z" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
                                            <path d="M9 11h6M9 15h6" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
                                        </svg>
                                        Devoirs
                                    </span>
                                    <span class="opacity-70">→</span>
                                </a>

                                {{-- ✅ Messagerie link only if route exists --}}
                                @if(\Illuminate\Support\Facades\Route::has('parent.messages.index'))
                                    <a href="{{ route('parent.messages.index') }}"
                                       class="{{ $item }} {{ request()->routeIs('parent.messages*') ? $active : $idle }}">
                                        <span class="flex items-center gap-2">
                                            <svg class="h-5 w-5 opacity-90" viewBox="0 0 24 24" fill="none">
                                                <path d="M4 6h16v10H7l-3 3V6z" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                            </svg>
                                            Messagerie
                                        </span>
                                        <span class="opacity-70">→</span>
                                    </a>
                                @endif
                            </div>

                            <div class="mt-5 rounded-[22px] border border-black/5 bg-white/60 p-4">
                                <div class="text-xs font-semibold uppercase tracking-wider text-slate-500">Astuce</div>
                                <div class="mt-1 text-sm font-semibold text-slate-900">Téléchargements sécurisés</div>
                                <p class="mt-1 text-xs text-slate-600 leading-relaxed">
                                    Vous voyez uniquement les cours/devoirs liés aux classes de vos enfants.
                                </p>
                            </div>

                        </div>
                    </div>
                </aside>

                {{-- Main --}}
                <main class="min-w-0">
                    {{ $slot }}
                </main>

            </div>
        </div>
    </div>

    <script>
        (function () {
            const sidebar = document.getElementById('sidebar');
            const overlay = document.getElementById('sidebarOverlay');
            const openBtn = document.getElementById('openSidebar');
            const closeBtn = document.getElementById('closeSidebar');

            const open = () => {
                sidebar.classList.remove('-translate-x-full');
                overlay.classList.remove('hidden');
            };
            const close = () => {
                sidebar.classList.add('-translate-x-full');
                overlay.classList.add('hidden');
            };

            openBtn?.addEventListener('click', open);
            closeBtn?.addEventListener('click', close);
            overlay?.addEventListener('click', close);

            document.addEventListener('keydown', (e) => {
                if (e.key === 'Escape') close();
            });
        })();
    </script>
</body>
</html>