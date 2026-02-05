{{-- resources/views/components/teacher-layout.blade.php --}}
@props(['title' => 'Espace Enseignant'])

@php
    use Illuminate\Support\Facades\Route;

    $user  = auth()->user();
    $route = request()->route()?->getName() ?? '';
    $is    = fn($name) => str_starts_with($route, $name);

    $nav = [
        ['label' => 'Tableau de bord', 'route' => 'teacher.dashboard', 'active' => $route === 'teacher.dashboard'],

        // Existing
        ['label' => 'Cours', 'route' => 'teacher.courses.index', 'active' => $is('teacher.courses')],
    ];

    // ✅ New (only if routes exist)
    if (Route::has('teacher.grades.index')) {
        $nav[] = ['label' => 'Notes (saisie)', 'route' => 'teacher.grades.index', 'active' => $is('teacher.grades')];
    }
    if (Route::has('teacher.attendance.index')) {
        $nav[] = ['label' => 'Absences', 'route' => 'teacher.attendance.index', 'active' => $is('teacher.attendance')];
    }
    if (Route::has('teacher.assessments.index')) {
        $nav[] = ['label' => 'Évaluations / Examens', 'route' => 'teacher.assessments.index', 'active' => $is('teacher.assessments')];
    }

    // ✅ Messagerie (UI only, route optional)
    if (Route::has('teacher.messages.index')) {
        $nav[] = ['label' => 'Messagerie', 'route' => 'teacher.messages.index', 'active' => $is('teacher.messages')];
    } else {
        // fallback (doesn't break)
        // (we won't render a link if route missing, to avoid error)
    }
@endphp

<!doctype html>
<html lang="{{ str_replace('_','-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8"/>
    <meta name="viewport" content="width=device-width, initial-scale=1"/>
    <title>{{ $title }}</title>
    @vite(['resources/css/app.css','resources/js/app.js'])

    <style>
        @keyframes floaty { 0%{transform:translate3d(0,0,0)} 50%{transform:translate3d(10px,-12px,0)} 100%{transform:translate3d(0,0,0)} }
        @keyframes shimmer { 0%{ background-position: 0% 50%; } 100%{ background-position: 100% 50%; } }
        @keyframes pulseGlow { 0%,100%{ opacity:.35 } 50%{ opacity:.65 } }
        .blob-anim{animation:floaty 12s ease-in-out infinite}
        .blob-anim2{animation:floaty 16s ease-in-out infinite}
        .blob-anim3{animation:floaty 20s ease-in-out infinite}
        .shimmer { background-size: 200% 200%; animation: shimmer 6s linear infinite; }
        .glowPulse { animation: pulseGlow 5.5s ease-in-out infinite; }
        html{scroll-behavior:smooth}
    </style>
</head>

<body class="bg-[#F6F7FB] text-slate-900">
    {{-- bg --}}
    <div class="pointer-events-none fixed inset-0 -z-10 overflow-hidden">
        <div class="blob-anim absolute -top-40 -left-44 h-[40rem] w-[40rem] rounded-full bg-gradient-to-br from-indigo-200/60 via-fuchsia-200/25 to-white/10 blur-3xl"></div>
        <div class="blob-anim2 absolute top-0 -right-56 h-[42rem] w-[42rem] rounded-full bg-gradient-to-br from-emerald-200/55 via-cyan-200/25 to-white/10 blur-3xl"></div>
        <div class="blob-anim3 absolute -bottom-52 left-1/4 h-[44rem] w-[44rem] rounded-full bg-gradient-to-br from-slate-200/45 via-white/10 to-white/0 blur-3xl"></div>

        {{-- subtle grid --}}
        <div class="absolute inset-0 opacity-[0.06]"
             style="background-image: linear-gradient(to right, rgba(15,23,42,.25) 1px, transparent 1px), linear-gradient(to bottom, rgba(15,23,42,.25) 1px, transparent 1px); background-size: 44px 44px;"></div>
    </div>

    <div class="min-h-screen">
        {{-- Topbar --}}
        <header class="sticky top-0 z-40 border-b border-black/5 bg-white/70 backdrop-blur-xl">
            <div class="mx-auto max-w-[1500px] px-4 sm:px-6 lg:px-10">
                <div class="flex h-16 items-center justify-between">
                    <div class="flex items-center gap-3">
                        <div class="relative">
                            <div class="h-10 w-10 rounded-2xl bg-slate-900 text-white grid place-items-center shadow-sm shadow-black/10">
                                <span class="text-sm font-semibold">T</span>
                            </div>
                            <div class="glowPulse absolute -bottom-1 -right-1 h-3 w-3 rounded-full bg-emerald-500 ring-2 ring-white"></div>
                        </div>

                        <div class="leading-tight">
                            <div class="text-sm font-semibold">{{ $title }}</div>
                            <div class="text-xs text-slate-500">
                                <span class="text-transparent bg-clip-text bg-gradient-to-r from-slate-900 via-indigo-600 to-emerald-600 shimmer">
                                    Cours • Notes • Absences
                                </span>
                            </div>
                        </div>
                    </div>

                    <div class="flex items-center gap-3">
                        <div class="hidden sm:block text-right">
                            <div class="text-sm font-semibold">{{ $user?->name }}</div>
                            <div class="text-xs text-slate-500 capitalize">{{ $user?->role }}</div>
                        </div>

                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button class="rounded-2xl bg-slate-900 px-4 py-2 text-sm font-semibold text-white hover:bg-black transition shadow-sm">
                                Déconnexion
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </header>

        {{-- Body with sidebar --}}
        <div class="mx-auto max-w-[1500px] px-4 sm:px-6 lg:px-10">
            <div class="grid grid-cols-1 lg:grid-cols-[290px_1fr] gap-6 py-8">
                {{-- Sidebar --}}
                <aside class="lg:sticky lg:top-24 h-fit">
                    <div class="relative overflow-hidden rounded-[28px] border border-black/5 bg-white/70 backdrop-blur-2xl p-4 shadow-[0_22px_60px_-40px_rgba(0,0,0,.50)]">
                        {{-- mini blobs inside --}}
                        <div class="pointer-events-none absolute inset-0">
                            <div class="absolute -top-24 -right-24 h-64 w-64 rounded-full bg-indigo-500/10 blur-3xl"></div>
                            <div class="absolute -bottom-24 -left-24 h-64 w-64 rounded-full bg-emerald-500/10 blur-3xl"></div>
                        </div>

                        <div class="relative">
                            <div class="flex items-center gap-3 px-2 py-3">
                                <div class="h-11 w-11 rounded-2xl bg-gradient-to-br from-slate-900 to-slate-700 text-white grid place-items-center shadow-sm">
                                    <span class="text-sm font-semibold">{{ strtoupper(substr($user?->name ?? 'T',0,1)) }}</span>
                                </div>
                                <div class="min-w-0">
                                    <div class="truncate text-sm font-semibold text-slate-900">{{ $user?->name }}</div>
                                    <div class="text-xs text-slate-500">Espace enseignant</div>
                                </div>
                            </div>

                            <div class="my-3 h-px bg-black/5"></div>

                            @php
                                $item = "group flex items-center justify-between rounded-2xl px-3 py-2.5 text-sm font-semibold transition border";
                                $active = "bg-slate-900 text-white border-slate-900 shadow-[0_18px_45px_-30px_rgba(0,0,0,.55)]";
                                $idle   = "bg-white/70 text-slate-900 border-black/5 hover:bg-white hover:shadow-sm";
                            @endphp

                            <nav class="space-y-2">
                                @foreach($nav as $it)
                                    <a href="{{ route($it['route']) }}"
                                       class="{{ $item }} {{ $it['active'] ? $active : $idle }}">
                                        <span class="flex items-center gap-2">
                                            {{-- icon minimal (depends on label) --}}
                                            <span class="inline-flex h-8 w-8 items-center justify-center rounded-xl {{ $it['active'] ? 'bg-white/10' : 'bg-slate-900/5' }}">
                                                <svg class="h-4 w-4 {{ $it['active'] ? 'text-white' : 'text-slate-700' }}" viewBox="0 0 24 24" fill="none">
                                                    <path d="M4 7h16M4 12h16M4 17h10" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
                                                </svg>
                                            </span>
                                            <span>{{ $it['label'] }}</span>
                                        </span>
                                        <span class="opacity-70 group-hover:opacity-100">→</span>
                                    </a>
                                @endforeach

                                {{-- ✅ Messagerie link only if route exists (won't break anything) --}}
                                @if(\Illuminate\Support\Facades\Route::has('teacher.messages.index'))
                                    <a href="{{ route('teacher.messages.index') }}"
                                       class="{{ $item }} {{ $is('teacher.messages') ? $active : $idle }}">
                                        <span class="flex items-center gap-2">
                                            <span class="inline-flex h-8 w-8 items-center justify-center rounded-xl {{ $is('teacher.messages') ? 'bg-white/10' : 'bg-slate-900/5' }}">
                                                <svg class="h-4 w-4 {{ $is('teacher.messages') ? 'text-white' : 'text-slate-700' }}" viewBox="0 0 24 24" fill="none">
                                                    <path d="M4 6h16v10H7l-3 3V6z" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                                </svg>
                                            </span>
                                            <span>Messagerie</span>
                                        </span>
                                        <span class="opacity-70 group-hover:opacity-100">→</span>
                                    </a>
                                @endif
                            </nav>

                            <div class="mt-4 rounded-2xl border border-black/5 bg-white/60 p-4 text-xs text-slate-600">
                                Astuce : les notes/absences sont visibles par le directeur automatiquement.
                            </div>
                        </div>
                    </div>
                </aside>

                {{-- Main --}}
                <main class="min-w-0">
                    @if(session('success'))
                        <div class="mb-5 rounded-3xl border border-emerald-200 bg-emerald-50 p-4 text-emerald-900 shadow-sm">
                            {{ session('success') }}
                        </div>
                    @endif

                    {{ $slot }}
                </main>
            </div>
        </div>
    </div>
</body>
</html>