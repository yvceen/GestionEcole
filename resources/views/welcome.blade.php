<!DOCTYPE html>
<html lang="{{ str_replace('_','-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>{{ config('schoolApp', 'SchoolApp') }}</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        @keyframes floaty { 0%,100%{ transform: translateY(0);} 50%{ transform: translateY(-10px);} }
        @keyframes shimmer { 0%{ background-position: 0% 50%; } 100%{ background-position: 100% 50%; } }
        .floaty { animation: floaty 6s ease-in-out infinite; }
        .shimmer { background-size: 200% 200%; animation: shimmer 6s linear infinite; }
    </style>
</head>
<body class="min-h-screen bg-[#F6F7FB] text-slate-900 overflow-x-hidden">

{{-- Background --}}
<div class="pointer-events-none fixed inset-0 -z-10">
    <div class="absolute -top-24 -left-24 h-[34rem] w-[34rem] rounded-full bg-white/70 blur-3xl"></div>
    <div class="absolute top-16 -right-24 h-[34rem] w-[34rem] rounded-full bg-white/60 blur-3xl"></div>
    <div class="absolute bottom-0 left-1/4 h-[34rem] w-[34rem] rounded-full bg-white/50 blur-3xl"></div>
</div>

{{-- Header --}}
<header class="sticky top-0 z-40">
    <div class="border-b border-black/5 bg-white/70 backdrop-blur-xl">
        <div class="mx-auto max-w-6xl px-4 sm:px-6">
            <div class="flex h-16 items-center justify-between gap-4">

                {{-- Brand --}}
                <div class="flex items-center gap-3">
                    <div class="h-10 w-10 rounded-2xl bg-black text-white grid place-items-center shadow-sm shadow-black/10">
                        <span class="text-sm font-semibold">SA</span>
                    </div>
                    <div class="leading-tight">
                        <div class="text-sm font-semibold text-slate-900">
                            {{ config('SchoolApp', 'SchoolApp') }}
                        </div>
                        <div class="text-xs text-slate-500">
                            Plateforme de gestion scolaire
                        </div>
                    </div>
                </div>

                {{-- Nav --}}
                <nav class="hidden md:flex items-center gap-6 text-sm font-semibold text-slate-700">
                    <a href="#features" class="hover:text-slate-900 transition">Fonctionnalités</a>
                    <a href="#how" class="hover:text-slate-900 transition">Comment ça marche</a>
                    <a href="#contact" class="hover:text-slate-900 transition">Contact</a>
                </nav>

                {{-- CTA --}}
                <div class="flex items-center gap-2">
                    <a href="{{ route('login') }}"
                       class="rounded-2xl bg-black px-4 py-2 text-sm font-semibold text-white hover:bg-slate-900 transition shadow-sm">
                        Login
                    </a>
                </div>

            </div>
        </div>
    </div>
</header>

{{-- Hero --}}
<section class="pt-14 pb-10">
    <div class="mx-auto max-w-6xl px-4 sm:px-6">
        <div class="grid gap-10 lg:grid-cols-2 lg:items-center">

            <div>
                <div class="inline-flex items-center gap-2 rounded-full border border-black/5 bg-white/70 px-4 py-2 text-xs font-semibold text-slate-700 shadow-sm">
                    <span class="h-2 w-2 rounded-full bg-emerald-500"></span>
                    Rapide • Clair • Moderne
                </div>

                <h1 class="mt-5 text-4xl sm:text-5xl font-semibold tracking-tight text-slate-900 leading-tight">
                    Gérez votre établissement
                    <span class="block text-transparent bg-clip-text bg-gradient-to-r from-slate-900 via-indigo-600 to-emerald-600 shimmer">
                        en toute simplicité.
                    </span>
                </h1>

                <p class="mt-5 text-base sm:text-lg text-slate-600 leading-7 max-w-xl">
                    Une interface moderne pour gérer la structure scolaire, les élèves, les utilisateurs et le suivi.
                    Tout est organisé par établissement, avec une expérience fluide.
                </p>

                <div class="mt-7 flex flex-wrap items-center gap-3">
                    <a href="{{ route('login') }}"
                       class="rounded-2xl bg-black px-6 py-3 text-sm font-semibold text-white hover:bg-slate-900 transition shadow-sm">
                        Login
                    </a>

                    <a href="#features"
                       class="rounded-2xl border border-slate-200 bg-white/70 px-6 py-3 text-sm font-semibold text-slate-800 hover:bg-white transition">
                        Voir les fonctionnalités
                    </a>
                </div>

                <div class="mt-8 grid grid-cols-3 gap-3 max-w-xl">
                    <div class="rounded-3xl border border-black/5 bg-white/70 p-4 shadow-[0_18px_45px_-35px_rgba(0,0,0,.45)]">
                        <div class="text-[11px] uppercase tracking-wider text-slate-500">Élèves</div>
                        <div class="mt-1 text-2xl font-semibold text-slate-900">—</div>
                        <div class="mt-1 text-xs text-slate-500">Suivi</div>
                    </div>
                    <div class="rounded-3xl border border-black/5 bg-white/70 p-4 shadow-[0_18px_45px_-35px_rgba(0,0,0,.45)]">
                        <div class="text-[11px] uppercase tracking-wider text-slate-500">Classes</div>
                        <div class="mt-1 text-2xl font-semibold text-slate-900">—</div>
                        <div class="mt-1 text-xs text-slate-500">Organisation</div>
                    </div>
                    <div class="rounded-3xl border border-black/5 bg-white/70 p-4 shadow-[0_18px_45px_-35px_rgba(0,0,0,.45)]">
                        <div class="text-[11px] uppercase tracking-wider text-slate-500">Parents</div>
                        <div class="mt-1 text-2xl font-semibold text-slate-900">—</div>
                        <div class="mt-1 text-xs text-slate-500">Espace dédié</div>
                    </div>
                </div>
            </div>

            {{-- Right visual --}}
            <div class="relative">
                <div class="floaty rounded-[36px] border border-black/5 bg-white/70 backdrop-blur-2xl p-6 shadow-[0_28px_70px_-50px_rgba(0,0,0,.55)]">
                    <div class="flex items-center justify-between">
                        <div>
                            <div class="text-sm font-semibold text-slate-900">Aperçu</div>
                            <div class="mt-1 text-xs text-slate-500">Interface moderne</div>
                        </div>
                        <div class="h-10 w-10 rounded-2xl bg-slate-900/5 grid place-items-center">
                            <svg class="h-5 w-5 text-slate-700" viewBox="0 0 24 24" fill="none">
                                <path d="M4 7h16M4 12h16M4 17h10" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
                            </svg>
                        </div>
                    </div>

                    <div class="mt-6 grid gap-3">
                        <div class="rounded-3xl border border-black/5 bg-white p-4">
                            <div class="text-xs text-slate-500">Tableau de bord</div>
                            <div class="mt-1 text-sm font-semibold text-slate-900">Vue rapide des indicateurs</div>
                        </div>
                        <div class="rounded-3xl border border-black/5 bg-white p-4">
                            <div class="text-xs text-slate-500">Élèves</div>
                            <div class="mt-1 text-sm font-semibold text-slate-900">Gestion & suivi par classe</div>
                        </div>
                        <div class="rounded-3xl border border-black/5 bg-white p-4">
                            <div class="text-xs text-slate-500">Parents</div>
                            <div class="mt-1 text-sm font-semibold text-slate-900">Accès aux infos des enfants</div>
                        </div>
                    </div>

                    <div class="mt-6 flex items-center justify-between rounded-3xl bg-gradient-to-r from-slate-900 via-slate-800 to-black px-5 py-4 text-white">
                        <div>
                            <div class="text-xs text-white/70">Accès</div>
                            <div class="text-sm font-semibold">Connexion sécurisée</div>
                        </div>
                        <a href="{{ route('login') }}"
                           class="rounded-2xl bg-white px-4 py-2 text-sm font-semibold text-slate-900 hover:bg-slate-100 transition">
                            Login
                        </a>
                    </div>
                </div>

                <div class="pointer-events-none absolute -bottom-6 -left-6 h-28 w-28 rounded-full bg-indigo-500/20 blur-2xl"></div>
                <div class="pointer-events-none absolute -top-6 -right-6 h-28 w-28 rounded-full bg-emerald-500/20 blur-2xl"></div>
            </div>

        </div>
    </div>
</section>

{{-- Features --}}
<section id="features" class="py-14">
    <div class="mx-auto max-w-6xl px-4 sm:px-6">
        <div class="flex items-end justify-between gap-6">
            <div>
                <h2 class="text-2xl sm:text-3xl font-semibold tracking-tight text-slate-900">
                    Fonctionnalités principales
                </h2>
                <p class="mt-2 text-sm text-slate-600 max-w-2xl">
                    Une base solide pour gérer l’école au quotidien, avec une interface claire et rapide.
                </p>
            </div>
            <a href="{{ route('login') }}"
               class="hidden sm:inline-flex rounded-2xl bg-black px-5 py-2.5 text-sm font-semibold text-white hover:bg-slate-900 transition">
                Login
            </a>
        </div>

        <div class="mt-8 grid grid-cols-1 md:grid-cols-3 gap-4">
            <div class="rounded-[28px] border border-black/5 bg-white p-6 shadow-[0_22px_60px_-45px_rgba(0,0,0,.45)]">
                <div class="h-12 w-12 rounded-2xl bg-slate-900/5 grid place-items-center">
                    <svg class="h-6 w-6 text-slate-800" viewBox="0 0 24 24" fill="none">
                        <path d="M4 19V5a2 2 0 012-2h8l6 6v10a2 2 0 01-2 2H6a2 2 0 01-2-2z" stroke="currentColor" stroke-width="2"/>
                    </svg>
                </div>
                <div class="mt-4 text-base font-semibold text-slate-900">Structure scolaire</div>
                <div class="mt-1 text-sm text-slate-600">Niveaux, classes, organisation propre.</div>
            </div>

            <div class="rounded-[28px] border border-black/5 bg-white p-6 shadow-[0_22px_60px_-45px_rgba(0,0,0,.45)]">
                <div class="h-12 w-12 rounded-2xl bg-slate-900/5 grid place-items-center">
                    <svg class="h-6 w-6 text-slate-800" viewBox="0 0 24 24" fill="none">
                        <path d="M16 11a4 4 0 10-8 0 4 4 0 008 0zM4 21a8 8 0 0116 0" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
                    </svg>
                </div>
                <div class="mt-4 text-base font-semibold text-slate-900">Élèves & parents</div>
                <div class="mt-1 text-sm text-slate-600">Gestion des profils et liens parent/enfants.</div>
            </div>

            <div class="rounded-[28px] border border-black/5 bg-white p-6 shadow-[0_22px_60px_-45px_rgba(0,0,0,.45)]">
                <div class="h-12 w-12 rounded-2xl bg-slate-900/5 grid place-items-center">
                    <svg class="h-6 w-6 text-slate-800" viewBox="0 0 24 24" fill="none">
                        <path d="M12 8v4l3 3" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
                        <path d="M21 12a9 9 0 11-18 0 9 9 0 0118 0z" stroke="currentColor" stroke-width="2"/>
                    </svg>
                </div>
                <div class="mt-4 text-base font-semibold text-slate-900">Suivi</div>
                <div class="mt-1 text-sm text-slate-600">Vue claire et accès rapide aux informations.</div>
            </div>
        </div>
    </div>
</section>

{{-- How --}}
<section id="how" class="py-14">
    <div class="mx-auto max-w-6xl px-4 sm:px-6">
        <div class="rounded-[36px] border border-black/5 bg-white/70 backdrop-blur-2xl p-8 shadow-[0_28px_70px_-55px_rgba(0,0,0,.55)]">
            <h2 class="text-2xl sm:text-3xl font-semibold tracking-tight text-slate-900">Comment ça marche</h2>

            <div class="mt-6 grid grid-cols-1 md:grid-cols-3 gap-4">
                <div class="rounded-3xl border border-black/5 bg-white p-5">
                    <div class="text-xs text-slate-500">Étape 1</div>
                    <div class="mt-1 text-sm font-semibold text-slate-900">Connexion</div>
                    <div class="mt-1 text-sm text-slate-600">Accès sécurisé selon le rôle.</div>
                </div>
                <div class="rounded-3xl border border-black/5 bg-white p-5">
                    <div class="text-xs text-slate-500">Étape 2</div>
                    <div class="mt-1 text-sm font-semibold text-slate-900">Gestion</div>
                    <div class="mt-1 text-sm text-slate-600">Structure, élèves et utilisateurs.</div>
                </div>
                <div class="rounded-3xl border border-black/5 bg-white p-5">
                    <div class="text-xs text-slate-500">Étape 3</div>
                    <div class="mt-1 text-sm font-semibold text-slate-900">Suivi</div>
                    <div class="mt-1 text-sm text-slate-600">Informations à jour par établissement.</div>
                </div>
            </div>

            <div class="mt-7 flex justify-end">
                <a href="{{ route('login') }}"
                   class="rounded-2xl bg-black px-6 py-3 text-sm font-semibold text-white hover:bg-slate-900 transition">
                    Login
                </a>
            </div>
        </div>
    </div>
</section>

{{-- Contact --}}
<section id="contact" class="pb-16">
    <div class="mx-auto max-w-6xl px-4 sm:px-6">
        <div class="relative overflow-hidden rounded-[36px] border border-slate-200 bg-gradient-to-tr from-slate-900 via-slate-800 to-black text-white shadow-[0_40px_100px_-50px_rgba(0,0,0,.8)]">

            <div class="pointer-events-none absolute -top-24 -left-24 h-96 w-96 rounded-full bg-indigo-500/25 blur-3xl"></div>
            <div class="pointer-events-none absolute -bottom-24 -right-24 h-96 w-96 rounded-full bg-emerald-500/25 blur-3xl"></div>

            <div class="relative grid gap-8 p-8 md:grid-cols-2 md:p-12">

                <div>
                    <div class="text-xs uppercase tracking-wider text-white/60">
                        Contact
                    </div>

                    <h3 class="mt-3 text-3xl font-semibold leading-tight">
                        Besoin d’informations ?
                    </h3>

                    <p class="mt-4 max-w-md text-sm text-white/80 leading-6">
                        Pour une démonstration, une installation, ou un accompagnement,
                        vous pouvez me contacter directement.
                    </p>

                    <div class="mt-6 flex flex-wrap gap-3">
                        <span class="inline-flex items-center rounded-full bg-white/10 px-4 py-2 text-sm font-semibold">
                            Interface moderne
                        </span>
                        <span class="inline-flex items-center rounded-full bg-white/10 px-4 py-2 text-sm font-semibold">
                            Multi-établissements
                        </span>
                        <span class="inline-flex items-center rounded-full bg-white/10 px-4 py-2 text-sm font-semibold">
                            Sécurisé
                        </span>
                    </div>
                </div>

                <div class="rounded-[28px] border border-white/10 bg-white/5 p-6 backdrop-blur-xl">
                    <div class="flex items-center gap-4">
                        <div class="h-14 w-14 rounded-2xl bg-white/10 grid place-items-center text-lg font-semibold">
                            YT
                        </div>
                        <div>
                            <div class="text-lg font-semibold">Yassine Tourabi</div>
                            <div class="text-sm text-white/60">Developer</div>
                        </div>
                    </div>

                    <div class="mt-6 space-y-3 text-sm">
                        <div class="flex items-center justify-between gap-3">
                            <span class="text-white/60">Email</span>
                            <span class="font-semibold">yvceen@gmail.com</span>
                        </div>
                        <div class="flex items-center justify-between gap-3">
                            <span class="text-white/60">Téléphone</span>
                            <span class="font-semibold">0703977652</span>
                        </div>
                    </div>

                    <div class="mt-6">
                        <a href="{{ route('login') }}"
                           class="inline-flex w-full items-center justify-center rounded-2xl bg-white px-6 py-3 text-sm font-semibold text-slate-900 hover:bg-slate-100 transition">
                            Login
                        </a>
                    </div>
                </div>

            </div>
        </div>
    </div>
</section>

<footer class="py-10">
    <div class="mx-auto max-w-6xl px-4 sm:px-6">
        <div class="flex flex-col sm:flex-row items-center justify-between gap-3 text-sm text-slate-500">
            <div>© {{ date('Y') }} {{ config('app.name', 'SchoolApp') }}. Tous droits réservés.</div>
            <div class="flex items-center gap-4">
                <a href="{{ route('login') }}" class="font-semibold text-slate-700 hover:text-slate-900 transition">Login</a>
            </div>
        </div>
    </div>
</footer>

</body>
</html>
