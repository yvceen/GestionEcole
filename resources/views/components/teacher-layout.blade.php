@props(['title' => 'Espace Enseignant'])

@php
    $user = auth()->user();
@endphp

<!DOCTYPE html>
<html lang="{{ str_replace('_','-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-[#F6F7FB] text-slate-900">
    {{-- soft bg --}}
    <div class="pointer-events-none fixed inset-0 -z-10">
        <div class="absolute -top-24 -left-24 h-[34rem] w-[34rem] rounded-full bg-white/70 blur-3xl"></div>
        <div class="absolute top-24 -right-24 h-[34rem] w-[34rem] rounded-full bg-white/60 blur-3xl"></div>
        <div class="absolute bottom-0 left-1/4 h-[34rem] w-[34rem] rounded-full bg-white/50 blur-3xl"></div>
    </div>

    {{-- topbar --}}
    <header class="sticky top-0 z-40">
        <div class="border-b border-black/5 bg-white/70 backdrop-blur-xl">
            <div class="mx-auto max-w-[1400px] px-4 sm:px-6 lg:px-10">
                <div class="flex h-16 items-center justify-between gap-4">
                    <div class="flex items-center gap-3">
                        <div class="h-10 w-10 rounded-2xl bg-black text-white grid place-items-center shadow-sm">
                            <span class="text-sm font-semibold">T</span>
                        </div>
                        <div class="leading-tight">
                            <div class="text-sm font-semibold text-slate-900">{{ $title }}</div>
                            <div class="text-xs text-slate-500">Cours & supports</div>
                        </div>
                    </div>

                    <div class="flex items-center gap-3">
                        <div class="hidden sm:block text-right">
                            <div class="text-sm font-semibold text-slate-900">{{ $user?->name }}</div>
                            <div class="text-xs text-slate-500 capitalize">{{ $user?->role }}</div>
                        </div>

                        <div class="flex items-center gap-2 rounded-2xl border border-black/5 bg-white px-3 py-2 shadow-[0_10px_25px_-18px_rgba(0,0,0,.35)]">
                            <span class="h-9 w-9 rounded-2xl bg-slate-900 text-white grid place-items-center text-xs font-semibold">
                                {{ strtoupper(substr($user?->name ?? 'T', 0, 1)) }}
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

    <div class="mx-auto max-w-[1400px] px-4 sm:px-6 lg:px-10">
        <div class="grid grid-cols-12 gap-6 py-8">
            {{-- sidebar --}}
            <aside class="col-span-12 lg:col-span-3 xl:col-span-2">
                <div class="lg:sticky lg:top-24 space-y-4">
                    <div class="rounded-[28px] border border-black/5 bg-white p-5 shadow-[0_18px_45px_-30px_rgba(0,0,0,.45)]">
                        @php
                            $linkBase = "flex items-center justify-between rounded-2xl px-3 py-2.5 text-sm font-semibold transition";
                            $inactive = "text-slate-700 hover:bg-slate-900/5";
                            $active = "bg-black text-white shadow-sm";
                        @endphp

                        <a href="{{ route('teacher.dashboard') }}" class="{{ $linkBase }} {{ request()->is('teacher') ? $active : $inactive }}">
                            <span>Dashboard</span><span class="opacity-70">→</span>
                        </a>

                        <a href="{{ route('teacher.courses.index') }}" class="{{ $linkBase }} {{ request()->is('teacher/courses*') ? $active : $inactive }}">
                            <span>Cours</span><span class="opacity-70">→</span>
                        </a>

                        <div class="mt-2 text-xs text-slate-500">
                            Devoirs: bientôt (بعد ما نكملو teacher).
                        </div>
                    </div>

                    <div class="rounded-[28px] bg-black text-white p-5 shadow-[0_20px_55px_-35px_rgba(0,0,0,.55)]">
                        <div class="text-xs uppercase tracking-wider text-white/70">Astuce</div>
                        <div class="mt-2 text-sm font-semibold">PDF • Images • Docs</div>
                        <div class="mt-3 text-xs text-white/70">
                            Publiez un cours → le parent le verra حسب classe ديال ولدو.
                        </div>
                    </div>
                </div>
            </aside>

            {{-- content --}}
            <main class="col-span-12 lg:col-span-9 xl:col-span-10">
                <div class="rounded-[32px] border border-black/5 bg-white shadow-[0_22px_60px_-40px_rgba(0,0,0,.50)] overflow-hidden">
                    <div class="px-6 py-5 sm:px-8 sm:py-6 border-b border-black/5">
                        <div class="text-sm font-semibold text-slate-900">{{ $header ?? '' }}</div>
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
