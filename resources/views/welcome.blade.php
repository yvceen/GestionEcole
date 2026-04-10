<!DOCTYPE html>
<html lang="{{ str_replace('_','-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>MyEdu</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="app-shell-body text-white">
<x-theme-shell>
    <div class="min-h-screen relative overflow-hidden">
        <div class="fixed inset-0 -z-30 bg-gradient-to-br from-indigo-500 via-purple-500 to-blue-500"></div>
        <div class="hero-video-poster fixed inset-0 -z-20" style="background-image: url('{{ asset('icon.jpg') }}');"></div>
        <video
            autoplay
            muted
            loop
            playsinline
            preload="metadata"
            poster="{{ asset('icon.jpg') }}"
            class="hero-bg-video fixed inset-0 -z-20 h-full w-full object-cover"
            style="object-position: center 35%;"
            aria-hidden="true"
        >
            <source src="{{ asset('myedubg.mp4') }}" type="video/mp4" />
        </video>
        <div class="hero-bg-overlay fixed inset-0 -z-10 bg-gradient-to-br from-black/70 via-indigo-900/60 to-blue-900/60"></div>
        <div class="pointer-events-none fixed inset-0 -z-10">
            <div class="absolute -top-40 -left-40 h-[28rem] w-[28rem] rounded-full bg-cyan-400/30 blur-3xl"></div>
            <div class="absolute top-10 -right-40 h-[32rem] w-[32rem] rounded-full bg-purple-400/30 blur-3xl"></div>
            <div class="absolute -bottom-32 left-1/3 h-[30rem] w-[30rem] rounded-full bg-indigo-400/30 blur-3xl"></div>
        </div>

        <header x-data="{ open: false }" class="sticky top-0 z-50 border-b border-white/20 bg-white/10 backdrop-blur-xl shadow-lg">
            <div class="mx-auto max-w-7xl px-4 sm:px-6">
                <div class="flex h-16 items-center justify-between gap-4">
                    <a href="{{ url('/') }}" class="flex items-center gap-3">
                        <div class="h-10 w-10 rounded-2xl bg-white/90 ring-1 ring-white/30 shadow-lg overflow-hidden">
                            <img src="{{ asset('images/edulogo.jpg') }}" alt="My Edu logo" class="h-full w-full object-cover">
                        </div>
                        <div class="leading-tight">
                            <div class="text-sm font-semibold text-white">{{ config('app.name', 'My Edu') }}</div>
                            <div class="text-xs text-white/70">Gestion scolaire premium</div>
                        </div>
                    </a>

                    <nav class="hidden md:flex items-center gap-7 text-sm font-semibold text-white/80">
                        <a href="#modules" class="hover:text-white hover:scale-[1.03] transition">Modules</a>
                        <a href="#avantages" class="hover:text-white hover:scale-[1.03] transition">Avantages</a>
                        <a href="#interfaces" class="hover:text-white hover:scale-[1.03] transition">Interfaces</a>
                        <a href="#contact" class="hover:text-white hover:scale-[1.03] transition">Contact</a>
                    </nav>

                    <div class="hidden md:flex items-center gap-2">
                        @if (Route::has('login'))
                            <a href="{{ route('login') }}"
                               class="rounded-2xl border border-white/30 bg-white/10 px-4 py-2 text-sm font-semibold text-white hover:bg-white/20 transition shadow-lg">
                                Login
                            </a>
                        @endif
                        <a href="#contact"
                           class="hidden sm:inline-flex items-center justify-center rounded-2xl bg-gradient-to-r from-indigo-500 to-blue-500 px-4 py-2 text-sm font-semibold text-white shadow-lg shadow-indigo-500/30 transition hover:scale-[1.03] hover:shadow-indigo-500/50">
                            Contact
                        </a>
                    </div>

                    <button @click="open = ! open" class="inline-flex items-center justify-center rounded-xl p-2 text-white/80 hover:text-white hover:bg-white/10 transition md:hidden">
                        <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                            <path :class="{'hidden': open, 'inline-flex': ! open }" class="inline-flex" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                            <path :class="{'hidden': ! open, 'inline-flex': open }" class="hidden" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>
            </div>

            <div :class="{'block': open, 'hidden': ! open}" class="hidden md:hidden border-t border-white/20 bg-white/10 backdrop-blur-xl">
                <div class="px-4 py-3 space-y-1 text-sm font-semibold text-white/90">
                    <a href="#modules" class="block rounded-xl px-3 py-2 hover:bg-white/10 transition">Modules</a>
                    <a href="#avantages" class="block rounded-xl px-3 py-2 hover:bg-white/10 transition">Avantages</a>
                    <a href="#interfaces" class="block rounded-xl px-3 py-2 hover:bg-white/10 transition">Interfaces</a>
                    <a href="#contact" class="block rounded-xl px-3 py-2 hover:bg-white/10 transition">Contact</a>
                </div>
                <div class="border-t border-white/20 px-4 py-3 flex items-center gap-2">
                    @if (Route::has('login'))
                        <a href="{{ route('login') }}"
                           class="rounded-2xl border border-white/30 bg-white/10 px-4 py-2 text-sm font-semibold text-white hover:bg-white/20 transition shadow-lg">
                            Login
                        </a>
                    @endif
                    <a href="#contact"
                       class="inline-flex items-center justify-center rounded-2xl bg-gradient-to-r from-indigo-500 to-blue-500 px-4 py-2 text-sm font-semibold text-white shadow-lg shadow-indigo-500/30 transition hover:scale-[1.02] hover:shadow-indigo-500/50">
                        Contact
                    </a>
                </div>
            </div>
        </header>

        <main class="welcome-no-bg relative z-10">

{{-- Hero --}}
<section class="pt-14 pb-12">
    <div class="mx-auto max-w-7xl px-4 sm:px-6">
        <div class="grid gap-10 lg:grid-cols-2 lg:items-center">

            <div class="reveal">
                <div class="rounded-2xl border border-white/15 bg-black/30 backdrop-blur-xl p-8 shadow-2xl">
                    <div class="inline-flex items-center gap-2 rounded-full border border-white/20 bg-white/10 px-4 py-2 text-xs font-semibold text-white/80 shadow-sm">
                        <span class="h-2 w-2 rounded-full bg-cyan-400"></span>
                        Rapide • Clair • Moderne
                    </div>

                    <h1 class="mt-5 text-4xl sm:text-5xl font-extrabold tracking-tight text-white leading-tight">
                        Gérez votre établissement
                        <span class="block text-transparent bg-clip-text bg-gradient-to-r from-cyan-300 via-indigo-200 to-blue-200">
                            en toute simplicité.
                        </span>
                    </h1>

                    <p class="mt-5 text-base sm:text-lg text-white/80 leading-7 max-w-xl">
                        Centralisez la gestion des élèves, du personnel, des notes, des paiements et des documents.
                        Une expérience fluide pour l’administration, les enseignants et les parents.
                    </p>

                    <div class="mt-7 flex flex-wrap items-center gap-3">
                        <a href="{{ route('login') }}"
                           class="rounded-2xl bg-gradient-to-r from-indigo-500 to-blue-500 px-6 py-3 text-sm font-semibold text-white shadow-lg shadow-indigo-500/30 transition hover:scale-[1.03] hover:shadow-indigo-500/50">
                            Accéder à la plateforme
                        </a>
                        <a href="#modules"
                           class="rounded-2xl border border-white/25 bg-white/10 px-6 py-3 text-sm font-semibold text-white hover:bg-white/20 transition">
                            Découvrir les modules
                        </a>
                    </div>
                    <div class="mt-6">
                        <a href="{{ asset('download/myedu.apk') }}" download
                           class="inline-flex items-center justify-center gap-2 px-6 py-3 rounded-xl
                                  bg-gradient-to-r from-indigo-500 to-blue-500 text-white font-semibold shadow-lg shadow-indigo-500/30
                                  hover:scale-[1.03] hover:shadow-indigo-500/50 transition">
                            Télécharger l'application
                        </a>
                        <p class="mt-2 text-sm text-white/70">
                             Version récente
                        </p>
                    </div>

                    <div class="mt-8 grid grid-cols-1 sm:grid-cols-3 gap-3 max-w-xl">
                        <div class="rounded-2xl border border-white/40 bg-white/80 backdrop-blur-xl p-4 shadow-xl text-slate-900 hover:-translate-y-1 hover:shadow-2xl transition duration-300">
                            <div class="text-[11px] uppercase tracking-wider text-slate-500">Administration</div>
                            <div class="mt-1 text-lg font-semibold text-slate-900">Pilotage</div>
                            <div class="mt-1 text-xs text-slate-600">Structure + finance</div>
                        </div>
                        <div class="rounded-2xl border border-white/40 bg-white/80 backdrop-blur-xl p-4 shadow-xl text-slate-900 hover:-translate-y-1 hover:shadow-2xl transition duration-300">
                            <div class="text-[11px] uppercase tracking-wider text-slate-500">Enseignants</div>
                            <div class="mt-1 text-lg font-semibold text-slate-900">Pédagogie</div>
                            <div class="mt-1 text-xs text-slate-600">Cours + notes + documents + transport</div>
                        </div>
                        <div class="rounded-2xl border border-white/40 bg-white/80 backdrop-blur-xl p-4 shadow-xl text-slate-900 hover:-translate-y-1 hover:shadow-2xl transition duration-300">
                            <div class="text-[11px] uppercase tracking-wider text-slate-500">Parents</div>
                            <div class="mt-1 text-lg font-semibold text-slate-900">Suivi</div>
                            <div class="mt-1 text-xs text-slate-600">Infos enfants</div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="relative reveal">
                <div class="floaty rounded-[36px] border border-white/40 bg-white/85 backdrop-blur-2xl p-6 shadow-[0_28px_70px_-50px_rgba(0,0,0,.55)] text-slate-900">
                    <div class="flex items-center justify-between">
                        <div>
                            <div class="text-sm font-semibold text-slate-900">Aperçu</div>
                            <div class="mt-1 text-xs text-slate-500">Interface moderne & structurée</div>
                        </div>
                        <div class="h-10 w-10 rounded-2xl bg-slate-900/5 grid place-items-center">
                            <svg class="h-5 w-5 text-slate-700" viewBox="0 0 24 24" fill="none">
                                <path d="M4 7h16M4 12h16M4 17h10" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
                            </svg>
                        </div>
                    </div>

                    <div class="mt-6 grid gap-3">
                        <div class="rounded-2xl border border-white/50 bg-white/90 p-4 hover:-translate-y-1 hover:shadow-lg transition duration-300">
                            <div class="text-xs text-slate-500">Tableau de bord</div>
                            <div class="mt-1 text-sm font-semibold text-slate-900">Indicateurs & alertes</div>
                        </div>
                        <div class="rounded-2xl border border-white/50 bg-white/90 p-4 hover:-translate-y-1 hover:shadow-lg transition duration-300">
                            <div class="text-xs text-slate-500">Élèves</div>
                            <div class="mt-1 text-sm font-semibold text-slate-900">Gestion & suivi par classe</div>
                        </div>
                        <div class="rounded-2xl border border-white/50 bg-white/90 p-4 hover:-translate-y-1 hover:shadow-lg transition duration-300">
                            <div class="text-xs text-slate-500">Enseignants</div>
                            <div class="mt-1 text-sm font-semibold text-slate-900">Cours, devoirs, notes</div>
                        </div>
                    </div>

                    <div class="mt-6 flex items-center justify-between rounded-2xl bg-gradient-to-r from-indigo-600 via-purple-600 to-blue-600 px-5 py-4 text-white shadow-lg">
                        <div>
                            <div class="text-xs text-white/80">Accès</div>
                            <div class="text-sm font-semibold">Connexion sécurisée</div>
                        </div>
                        <a href="{{ route('login') }}"
                           class="rounded-2xl bg-white px-4 py-2 text-sm font-semibold text-slate-900 hover:bg-slate-100 transition">
                            Login
                        </a>
                    </div>
                </div>

                <div class="pointer-events-none absolute -bottom-6 -left-6 h-28 w-28 rounded-full bg-indigo-500/30 blur-2xl"></div>
                <div class="pointer-events-none absolute -top-6 -right-6 h-28 w-28 rounded-full bg-cyan-400/30 blur-2xl"></div>
            </div>

        </div>
    </div>
</section>

{{-- Avantages --}}
<section id="avantages" class="py-14">
    <div class="mx-auto max-w-7xl px-4 sm:px-6">
        <div class="reveal text-center">
            <h2 class="text-2xl sm:text-3xl font-semibold tracking-tight text-white">
                Des avantages concrets pour toute la communauté scolaire
            </h2>
            <div class="mx-auto mt-3 h-1 w-16 rounded-full bg-gradient-to-r from-indigo-500 to-cyan-400"></div>
            <p class="mt-4 text-sm text-white/80 max-w-3xl mx-auto">
                Chaque rôle a son espace dédié : administration, enseignants, parents.
                Objectif : gagner du temps, réduire les erreurs et améliorer la communication.
            </p>
        </div>

        <div class="mt-8 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
            @php
                $cards = [
                    ['title' => "Pour l'administration", 'desc' => "Structure, utilisateurs, finances et rapports en un seul endroit.", 'icon' => '⚙️'],
                    ['title' => "Pour les enseignants", 'desc' => "Cours, devoirs, évaluations, notes et présence.", 'icon' => '🧑‍🏫'],
                    ['title' => "Pour les élèves", 'desc' => "Accès aux supports, devoirs et résultats (selon autorisation).", 'icon' => '🎓'],
                    ['title' => "Pour les parents", 'desc' => "Suivi du parcours, paiements, documents et notifications.", 'icon' => '👪'],
                ];
            @endphp

            @foreach($cards as $c)
                <div class="reveal rounded-2xl border border-white/40 bg-white/80 backdrop-blur-xl p-6 shadow-xl text-slate-900 hover:-translate-y-1 hover:shadow-2xl transition duration-300">
                    <div class="h-12 w-12 rounded-2xl bg-slate-900/5 grid place-items-center text-xl">
                        {{ $c['icon'] }}
                    </div>
                    <div class="mt-4 text-base font-semibold text-slate-900">{{ $c['title'] }}</div>
                    <div class="mt-1 text-sm text-slate-600 leading-6">{{ $c['desc'] }}</div>
                </div>
            @endforeach
        </div>
    </div>
</section>

{{-- Modules --}}
<section id="modules" class="py-14">
    <div class="mx-auto max-w-7xl px-4 sm:px-6">
        <div class="reveal text-center">
            <h2 class="text-2xl sm:text-3xl font-semibold tracking-tight text-white">
                Explorez les modules puissants de votre logiciel de gestion d’école
            </h2>
            <div class="mx-auto mt-3 h-1 w-16 rounded-full bg-gradient-to-r from-indigo-500 to-cyan-400"></div>
            <p class="mt-4 text-sm text-white/80 max-w-3xl mx-auto">
                Choisissez une base solide dès le départ, et ajoutez des fonctionnalités au fur et à mesure.
            </p>
        </div>

        @php
            $modules = [
                ['name' => 'Gestion des élèves', 'desc' => 'Dossiers, inscriptions, suivi par niveau/classe.', 'icon' => '🎒'],
                ['name' => 'Gestion du personnel', 'desc' => 'Enseignants, affectations, profils et rôles.', 'icon' => '👥'],
                ['name' => 'Notes & matières', 'desc' => 'Évaluations, notes, bulletins et relevés.', 'icon' => '📘'],
                ['name' => 'Horaires', 'desc' => 'Emplois du temps simplifiés pour classes/enseignants.', 'icon' => '🗓️'],
                ['name' => 'Présence', 'desc' => 'Suivi quotidien, absences, rapports et alertes.', 'icon' => '✅'],
                ['name' => 'Transport', 'desc' => 'Circuits, élèves, points d’arrêt et suivi.', 'icon' => '🚌'],
                ['name' => 'Finance', 'desc' => 'Paiements, reçus, plans, impayés et exports.', 'icon' => '💰'],
                ['name' => 'Documents', 'desc' => 'Stockage & partage sécurisé (cours, fichiers, pièces).', 'icon' => '📄'],
            ];
        @endphp

        <div class="mt-10 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
            @foreach($modules as $m)
                <div class="reveal rounded-2xl border border-white/40 bg-white/80 backdrop-blur-xl p-6 shadow-xl text-slate-900 hover:-translate-y-1 hover:shadow-2xl transition duration-300 group">
                    <div class="flex items-start gap-3">
                        <div class="h-12 w-12 rounded-2xl bg-slate-900/5 grid place-items-center text-xl">
                            {{ $m['icon'] }}
                        </div>
                        <div class="flex-1">
                            <div class="text-base font-semibold text-slate-900 group-hover:text-indigo-700 transition">
                                {{ $m['name'] }}
                            </div>
                            <div class="mt-1 text-sm text-slate-600 leading-6">
                                {{ $m['desc'] }}
                            </div>
                        </div>
                    </div>
                    <div class="mt-4 h-px w-full bg-gradient-to-r from-indigo-200 via-purple-200 to-cyan-200"></div>
                    <div class="mt-4 flex items-center justify-between text-xs text-slate-500">
                        <span>Module</span>
                        <span class="font-semibold text-slate-800">Activable</span>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>

{{-- Interfaces --}}
<section id="interfaces" class="py-14">
    <div class="mx-auto max-w-7xl px-4 sm:px-6">
        <div class="reveal text-center">
            <h2 class="text-2xl sm:text-3xl font-semibold tracking-tight text-white">
                Interfaces par rôle
            </h2>
            <div class="mx-auto mt-3 h-1 w-16 rounded-full bg-gradient-to-r from-indigo-500 to-cyan-400"></div>
            <p class="mt-4 text-sm text-white/80 max-w-3xl mx-auto">
                Une expérience adaptée à chaque profil : administration, enseignant, parent.
            </p>
        </div>
    </div>
</section>

{{-- Contact --}}
<section id="contact" class="pb-16">
    <div class="mx-auto max-w-7xl px-4 sm:px-6">
        <div class="reveal relative overflow-hidden rounded-[36px] border border-white/20 bg-white/10 backdrop-blur-xl text-white shadow-[0_40px_100px_-50px_rgba(0,0,0,.8)]">

            <div class="pointer-events-none absolute -top-24 -left-24 h-96 w-96 rounded-full bg-indigo-500/25 blur-3xl"></div>
            <div class="pointer-events-none absolute -bottom-24 -right-24 h-96 w-96 rounded-full bg-cyan-400/25 blur-3xl"></div>

            <div class="relative grid gap-8 p-8 md:grid-cols-2 md:p-12">

                <div>
                    <div class="text-xs uppercase tracking-wider text-white/70">
                        Contact
                    </div>

                    <h3 class="mt-3 text-3xl font-semibold leading-tight">
                        Contactez-nous pour une démonstration
                    </h3>

                    <div class="mt-6 space-y-3 text-sm">
                        <div class="flex items-center justify-between gap-3">
                            <span class="text-white/70">Email</span>
                            <span class="font-semibold">yassine@myedu.school</span>
                        </div>
                        <div class="flex items-center justify-between gap-3">
                            <span class="text-white/70">Téléphone</span>
                            <span class="font-semibold">0641612016</span>
                        </div>
                        <div class="flex items-center justify-between gap-3">
                            <span class="text-white/70">Disponibilité</span>
                            <span class="font-semibold">Maroc (GMT+1)</span>
                        </div>
                    </div>

                    <div class="mt-6 flex flex-wrap gap-3">
                        <span class="inline-flex items-center rounded-full bg-white/10 px-4 py-2 text-sm font-semibold">
                            Support
                        </span>
                    </div>
                </div>

                <div x-data="{ toastOpen: {{ session('success') ? 'true' : 'false' }} }" class="rounded-[28px] border border-white/20 bg-white/10 p-6 backdrop-blur-xl">
                    <div class="text-lg font-semibold">Envoyez-nous un message</div>

                    @if(session('success'))
                        <div x-show="toastOpen" x-transition class="mt-4 rounded-3xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm font-semibold text-emerald-900 shadow-sm">
                            Message envoye
                        </div>
                    @endif

                    @if($errors->has('contact'))
                        <div class="mt-4 rounded-3xl border border-red-200 bg-red-50 px-4 py-3 text-sm font-semibold text-red-900 shadow-sm">
                            {{ $errors->first('contact') }}
                        </div>
                    @endif

                    <form class="mt-5 space-y-3" action="{{ route('contact.send') }}" method="POST">
                        @csrf
                        <input type="text" name="website" class="hidden" tabindex="-1" autocomplete="off">
                        <div>
                            <label class="text-xs text-white/70">Nom complet</label>
                            <input name="name" value="{{ old('name') }}"
                                   class="mt-1 w-full rounded-2xl border border-white/20 bg-white/10 px-4 py-2.5 text-sm text-white placeholder-white/40 focus:outline-none focus:ring-2 focus:ring-cyan-300/60"
                                   placeholder="Ex: Ahmed El…">
                            @error('name')
                                <p class="mt-1 text-xs text-red-200">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label class="text-xs text-white/70">Email</label>
                            <input type="email" name="email" value="{{ old('email') }}"
                                   class="mt-1 w-full rounded-2xl border border-white/20 bg-white/10 px-4 py-2.5 text-sm text-white placeholder-white/40 focus:outline-none focus:ring-2 focus:ring-cyan-300/60"
                                   placeholder="email@exemple.com">
                            @error('email')
                                <p class="mt-1 text-xs text-red-200">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label class="text-xs text-white/70">Objet</label>
                            <input type="text" name="subject" value="{{ old('subject') }}"
                                   class="mt-1 w-full rounded-2xl border border-white/20 bg-white/10 px-4 py-2.5 text-sm text-white placeholder-white/40 focus:outline-none focus:ring-2 focus:ring-cyan-300/60"
                                   placeholder="Objet de votre message">
                            @error('subject')
                                <p class="mt-1 text-xs text-red-200">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label class="text-xs text-white/70">Téléphone</label>
                            <input name="phone" value="{{ old('phone') }}"
                                   class="mt-1 w-full rounded-2xl border border-white/20 bg-white/10 px-4 py-2.5 text-sm text-white placeholder-white/40 focus:outline-none focus:ring-2 focus:ring-cyan-300/60"
                                   placeholder="+212 …">
                        </div>

                        <div>
                            <label class="text-xs text-white/70">Message</label>
                            <textarea name="message" rows="4"
                                      class="mt-1 w-full rounded-2xl border border-white/20 bg-white/10 px-4 py-2.5 text-sm text-white placeholder-white/40 focus:outline-none focus:ring-2 focus:ring-cyan-300/60"
                                      placeholder="Décrivez votre besoin…">{{ old('message') }}</textarea>
                            @error('message')
                                <p class="mt-1 text-xs text-red-200">{{ $message }}</p>
                            @enderror
                        </div>

                        <button class="mt-2 inline-flex w-full items-center justify-center rounded-2xl bg-gradient-to-r from-indigo-500 to-blue-500 px-6 py-3 text-sm font-semibold text-white shadow-lg shadow-indigo-500/30 transition hover:scale-[1.02] hover:shadow-indigo-500/50">
                            Envoyer le message
                        </button>
                    </form>
                </div>

            </div>
        </div>
    </div>
</section>

            </div>
        </main>

<footer class="py-10">
    <div class="mx-auto max-w-7xl px-4 sm:px-6">
        <div class="flex flex-col sm:flex-row items-center justify-between gap-3 text-sm text-white/70">
            <div>© {{ date('Y') }} {{ config('app.name', 'SchoolApp') }}. Tous droits réservés.</div>
            <div class="flex items-center gap-4">
                <a href="#modules" class="font-semibold text-white/80 hover:text-white transition">Modules</a>
                <a href="#contact" class="font-semibold text-white/80 hover:text-white transition">Contact</a>
                <a href="{{ route('login') }}" class="font-semibold text-white/80 hover:text-white transition">Login</a>
            </div>
        </div>
    </div>
</footer>

<script>
    const els = document.querySelectorAll('.reveal');
    const io = new IntersectionObserver((entries) => {
        entries.forEach(e => {
            if (e.isIntersecting) e.target.classList.add('is-visible');
        });
    }, { threshold: 0.12 });

    els.forEach(el => io.observe(el));
</script>

    </div>
</x-theme-shell>
</body>
</html>
