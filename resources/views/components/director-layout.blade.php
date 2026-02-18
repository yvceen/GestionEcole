@props(['title' => 'Espace Directeur'])

@php
    use Illuminate\Support\Facades\Route;

    $user  = auth()->user();
    $route = request()->route()?->getName() ?? '';
    $is    = fn($name) => str_starts_with($route, $name);

    $nav = [
        ['label' => 'Tableau de bord', 'route' => 'director.dashboard', 'active' => $route === 'director.dashboard'],
        ['label' => 'Monitoring', 'route' => 'director.monitoring', 'active' => $route === 'director.monitoring'],
        ['label' => 'Enseignants', 'route' => 'director.teachers.index', 'active' => $is('director.teachers')],
        ['label' => 'Élèves', 'route' => 'director.students.index', 'active' => $is('director.students')],
        ['label' => 'Parents', 'route' => 'director.parents.index', 'active' => $is('director.parents')],
    ];

    // ✅ New (only if routes exist)
    if (Route::has('director.results.index')) {
        $nav[] = ['label' => 'Résultats & analyses', 'route' => 'director.results.index', 'active' => $is('director.results')];
    }
    if (Route::has('director.support.index')) {
        $nav[] = ['label' => 'Élèves en difficulté', 'route' => 'director.support.index', 'active' => $is('director.support')];
    }
    if (Route::has('director.councils.index')) {
        $nav[] = ['label' => 'Conseils de classe', 'route' => 'director.councils.index', 'active' => $is('director.councils')];
    }
    if (Route::has('director.reports.index')) {
        $nav[] = ['label' => 'Rapports pédagogiques', 'route' => 'director.reports.index', 'active' => $is('director.reports')];
    }

    $directorAnnouncements = [
        [
            'title' => 'Points rouges hebdo',
            'text' => '9 classes ont moins de 2 cours publiés cette semaine, plan d’accompagnement lancé.',
            'timestamp' => '07/02/2026',
            'tag' => 'Monitoring',
            'recipients' => ['Direction', 'Enseignants'],
            'notify' => true,
        ],
        [
            'title' => 'Parents en attente',
            'text' => 'Les parents des 2AC reçoivent aujourd’hui les bulletins numériques avec les liens de rendez-vous.',
            'timestamp' => 'Aujourd’hui 11h20',
            'tag' => 'Communications',
            'recipients' => ['Parents'],
            'notify' => false,
        ],
    ];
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
                    <x-school-logo :size="44" class="shadow-sm" />
                    <div class="leading-tight">
                            <div class="text-sm font-semibold">{{ $title }}</div>
                            <div class="text-xs text-slate-500">Suivi pédagogique</div>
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
                                <span class="text-sm font-semibold">{{ strtoupper(substr($user?->name ?? 'D',0,1)) }}</span>
                            </div>
                            <div class="min-w-0">
                                <div class="truncate text-sm font-semibold text-slate-900">{{ $user?->name }}</div>
                                <div class="text-xs text-slate-500">Espace directeur</div>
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
                            Astuce : consultez le monitoring pour repérer les classes sans cours/évaluations cette semaine.
                        </div>

                        @if(\Illuminate\Support\Facades\Route::has('director.exports.monthly_csv'))
                            <div class="mt-3">
                                <a href="{{ route('director.exports.monthly_csv') }}"
                                   class="inline-flex w-full items-center justify-between rounded-2xl border border-black/10 bg-white px-3 py-2.5 text-sm font-semibold text-slate-900 hover:bg-white/80">
                                    Export mensuel (CSV)
                                    <span>↓</span>
                                </a>
                            </div>
                        @endif
                    </div>
                </aside>

                {{-- Main --}}
                <main>
                    <div class="mb-6">
                        <x-announcements-panel
                            title="Actualités direction"
                            lead="Synthèse des alertes et communications importantes"
                            badge="Direction"
                            accent="from-fuchsia-500 to-indigo-500"
                            :announcements="$directorAnnouncements"
                        />
                    </div>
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
