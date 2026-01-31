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
        .blob-anim{animation:floaty 12s ease-in-out infinite}
        .blob-anim2{animation:floaty 16s ease-in-out infinite}
        .blob-anim3{animation:floaty 20s ease-in-out infinite}
        html{scroll-behavior:smooth}
    </style>
</head>

<body class="bg-[#F6F7FB] text-slate-900">
    {{-- bg --}}
    <div class="pointer-events-none fixed inset-0 -z-10 overflow-hidden">
        <div class="blob-anim absolute -top-40 -left-44 h-[40rem] w-[40rem] rounded-full bg-gradient-to-br from-indigo-200/55 via-fuchsia-200/25 to-white/10 blur-3xl"></div>
        <div class="blob-anim2 absolute top-0 -right-56 h-[42rem] w-[42rem] rounded-full bg-gradient-to-br from-emerald-200/50 via-cyan-200/25 to-white/10 blur-3xl"></div>
        <div class="blob-anim3 absolute -bottom-52 left-1/4 h-[44rem] w-[44rem] rounded-full bg-gradient-to-br from-slate-200/40 via-white/10 to-white/0 blur-3xl"></div>
    </div>

    <div class="min-h-screen">
        {{-- Topbar --}}
        <header class="sticky top-0 z-40 border-b border-black/5 bg-white/70 backdrop-blur-xl">
            <div class="mx-auto max-w-[1500px] px-4 sm:px-6 lg:px-10">
                <div class="flex h-16 items-center justify-between">
                    <div class="flex items-center gap-3">
                        <div class="h-10 w-10 rounded-2xl bg-slate-900 text-white grid place-items-center shadow-sm shadow-black/10">
                            <span class="text-sm font-semibold">T</span>
                        </div>
                        <div class="leading-tight">
                            <div class="text-sm font-semibold">{{ $title }}</div>
                            <div class="text-xs text-slate-500">Cours • Notes • Absences</div>
                        </div>
                    </div>

                    <div class="flex items-center gap-3">
                        <div class="hidden sm:block text-right">
                            <div class="text-sm font-semibold">{{ $user?->name }}</div>
                            <div class="text-xs text-slate-500 capitalize">{{ $user?->role }}</div>
                        </div>

                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button class="rounded-2xl bg-slate-900 px-4 py-2 text-sm font-semibold text-white hover:bg-black">
                                Déconnexion
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </header>

        {{-- Body with sidebar --}}
        <div class="mx-auto max-w-[1500px] px-4 sm:px-6 lg:px-10">
            <div class="grid grid-cols-1 lg:grid-cols-[280px_1fr] gap-6 py-8">
                {{-- Sidebar --}}
                <aside class="lg:sticky lg:top-24 h-fit">
                    <div class="rounded-[28px] border border-black/5 bg-white/70 backdrop-blur-2xl p-4 shadow-[0_22px_60px_-40px_rgba(0,0,0,.50)]">
                        <div class="flex items-center gap-3 px-2 py-3">
                            <div class="h-11 w-11 rounded-2xl bg-gradient-to-br from-slate-900 to-slate-700 text-white grid place-items-center">
                                <span class="text-sm font-semibold">{{ strtoupper(substr($user?->name ?? 'T',0,1)) }}</span>
                            </div>
                            <div class="min-w-0">
                                <div class="truncate text-sm font-semibold text-slate-900">{{ $user?->name }}</div>
                                <div class="text-xs text-slate-500">Espace enseignant</div>
                            </div>
                        </div>

                        <div class="my-3 h-px bg-black/5"></div>

                        <nav class="space-y-1">
                            @foreach($nav as $item)
                                <a href="{{ route($item['route']) }}"
                                   class="group flex items-center justify-between rounded-2xl px-3 py-2.5 text-sm font-semibold transition
                                   {{ $item['active'] ? 'bg-slate-900 text-white' : 'text-slate-800 hover:bg-white' }}">
                                    <span>{{ $item['label'] }}</span>
                                    <span class="opacity-60 group-hover:opacity-100">→</span>
                                </a>
                            @endforeach
                        </nav>

                        <div class="mt-4 rounded-2xl border border-black/5 bg-white/60 p-4 text-xs text-slate-600">
                            Astuce : les notes/absences sont visibles par le directeur automatiquement.
                        </div>
                    </div>
                </aside>

                {{-- Main --}}
                <main>
                    @if(session('success'))
                        <div class="mb-5 rounded-3xl border border-emerald-200 bg-emerald-50 p-4 text-emerald-900">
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
