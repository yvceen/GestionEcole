<!DOCTYPE html>
<html lang="{{ str_replace('_','-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <title>{{ config('app.name', 'YCK-AGENCY') }}</title>

    <style>
        /* Smooth scroll */
        html { scroll-behavior: smooth; }

        /* Floating blobs */
        @keyframes floaty { 0%,100% { transform: translateY(0) } 50% { transform: translateY(-14px) } }
        .floaty { animation: floaty 7s ease-in-out infinite; }

        @keyframes floatx { 0%,100% { transform: translateX(0) } 50% { transform: translateX(14px) } }
        .floatx { animation: floatx 10s ease-in-out infinite; }

        /* Gradient shimmer */
        @keyframes shimmer { 0% { background-position: 0% 50% } 100% { background-position: 100% 50% } }
        .shimmer { background-size: 200% 200%; animation: shimmer 6s linear infinite; }

        /* Reveal on scroll */
        .reveal {
            opacity: 0;
            transform: translateY(18px);
            transition: opacity .7s ease, transform .7s ease;
        }
        .reveal.is-visible {
            opacity: 1;
            transform: translateY(0);
        }

        /* Soft grid background */
        .grid-bg {
            background-image:
                radial-gradient(circle at 1px 1px, rgba(15,23,42,.06) 1px, transparent 0);
            background-size: 22px 22px;
        }
    </style>
</head>

<body class="min-h-screen bg-[#F6F7FB] text-slate-900 overflow-x-hidden">

{{-- Background blobs + grid --}}
<div class="pointer-events-none fixed inset-0 -z-10">
    <div class="absolute inset-0 grid-bg opacity-60"></div>

    <div class="absolute -top-24 -left-24 h-[34rem] w-[34rem] rounded-full bg-white/70 blur-3xl floaty"></div>
    <div class="absolute top-10 -right-24 h-[34rem] w-[34rem] rounded-full bg-white/60 blur-3xl floatx"></div>
    <div class="absolute bottom-0 left-1/4 h-[34rem] w-[34rem] rounded-full bg-white/50 blur-3xl floaty"></div>

    <div class="absolute top-40 left-10 h-28 w-28 rounded-full bg-indigo-500/20 blur-2xl"></div>
    <div class="absolute bottom-28 right-14 h-28 w-28 rounded-full bg-emerald-500/20 blur-2xl"></div>
</div>

{{-- Header --}}
<header class="sticky top-0 z-50">
    <div class="border-b border-black/5 bg-white/75 backdrop-blur-xl">
        <div class="mx-auto max-w-7xl px-4 sm:px-6">
            <div class="flex h-16 items-center justify-between gap-4">

                {{-- Brand --}}
                <a href="#" class="flex items-center gap-3">
                    <div class="h-10 w-10 rounded-2xl bg-slate-900 text-white grid place-items-center shadow-sm shadow-black/10">
                        <span class="text-sm font-semibold">YCK</span>
                    </div>
                    <div class="leading-tight">
                        <div class="text-sm font-semibold text-slate-900">
                            {{ config('app.name', 'YCK-AGENCY') }}
                        </div>
                        <div class="text-xs text-slate-500">
                            Plateforme de gestion d’école
                        </div>
                    </div>
                </a>

                {{-- Nav --}}
                <nav class="hidden md:flex items-center gap-7 text-sm font-semibold text-slate-700">
                    <a href="#modules" class="hover:text-slate-900 transition">Modules</a>
                    <a href="#avantages" class="hover:text-slate-900 transition">Avantages</a>
                    <a href="#interfaces" class="hover:text-slate-900 transition">Interfaces</a>
                    <a href="#contact" class="hover:text-slate-900 transition">Contact</a>
                </nav>

                {{-- CTA --}}
                <div class="flex items-center gap-2">
                    @if (Route::has('login'))
                        <a href="{{ route('login') }}"
                           class="rounded-2xl bg-slate-900 px-4 py-2 text-sm font-semibold text-white hover:bg-black transition shadow-sm">
                            Login
                        </a>
                    @endif
                    <a href="#contact"
                       class="hidden sm:inline-flex rounded-2xl border border-black/10 bg-white/70 px-4 py-2 text-sm font-semibold text-slate-800 hover:bg-white transition">
                        Contact
                    </a>
                </div>

            </div>
        </div>
    </div>
</header>

{{-- Hero --}}
<section class="pt-14 pb-12">
    <div class="mx-auto max-w-7xl px-4 sm:px-6">
        <div class="grid gap-10 lg:grid-cols-2 lg:items-center">

            <div class="reveal">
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
                    Centralisez la gestion des élèves, du personnel, des notes, des paiements et des documents.
                    Une expérience fluide pour l’administration, les enseignants et les parents.
                </p>

                <div class="mt-7 flex flex-wrap items-center gap-3">
                    <a href="{{ route('login') }}"
                       class="rounded-2xl bg-slate-900 px-6 py-3 text-sm font-semibold text-white hover:bg-black transition shadow-sm">
                        Accéder à la plateforme
                    </a>
                    <a href="#modules"
                       class="rounded-2xl border border-slate-200 bg-white/70 px-6 py-3 text-sm font-semibold text-slate-800 hover:bg-white transition">
                        Découvrir les modules
                    </a>
                </div>

                <div class="mt-8 grid grid-cols-1 sm:grid-cols-3 gap-3 max-w-xl">
                    <div class="rounded-3xl border border-black/5 bg-white/70 p-4 shadow-[0_18px_45px_-35px_rgba(0,0,0,.45)] hover:-translate-y-0.5 transition">
                        <div class="text-[11px] uppercase tracking-wider text-slate-500">Administration</div>
                        <div class="mt-1 text-lg font-semibold text-slate-900">Pilotage</div>
                        <div class="mt-1 text-xs text-slate-500">Structure + finance</div>
                    </div>
                    <div class="rounded-3xl border border-black/5 bg-white/70 p-4 shadow-[0_18px_45px_-35px_rgba(0,0,0,.45)] hover:-translate-y-0.5 transition">
                        <div class="text-[11px] uppercase tracking-wider text-slate-500">Enseignants</div>
                        <div class="mt-1 text-lg font-semibold text-slate-900">Pédagogie</div>
                        <div class="mt-1 text-xs text-slate-500">Cours + notes</div>
                    </div>
                    <div class="rounded-3xl border border-black/5 bg-white/70 p-4 shadow-[0_18px_45px_-35px_rgba(0,0,0,.45)] hover:-translate-y-0.5 transition">
                        <div class="text-[11px] uppercase tracking-wider text-slate-500">Parents</div>
                        <div class="mt-1 text-lg font-semibold text-slate-900">Suivi</div>
                        <div class="mt-1 text-xs text-slate-500">Infos enfants</div>
                    </div>
                </div>
            </div>

            {{-- Right visual card --}}
            <div class="relative reveal">
                <div class="floaty rounded-[36px] border border-black/5 bg-white/70 backdrop-blur-2xl p-6 shadow-[0_28px_70px_-50px_rgba(0,0,0,.55)]">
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
                        <div class="rounded-3xl border border-black/5 bg-white p-4 hover:-translate-y-0.5 transition">
                            <div class="text-xs text-slate-500">Tableau de bord</div>
                            <div class="mt-1 text-sm font-semibold text-slate-900">Indicateurs & alertes</div>
                        </div>
                        <div class="rounded-3xl border border-black/5 bg-white p-4 hover:-translate-y-0.5 transition">
                            <div class="text-xs text-slate-500">Élèves</div>
                            <div class="mt-1 text-sm font-semibold text-slate-900">Gestion & suivi par classe</div>
                        </div>
                        <div class="rounded-3xl border border-black/5 bg-white p-4 hover:-translate-y-0.5 transition">
                            <div class="text-xs text-slate-500">Enseignants</div>
                            <div class="mt-1 text-sm font-semibold text-slate-900">Cours, devoirs, notes</div>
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

{{-- Avantages --}}
<section id="avantages" class="py-14">
    <div class="mx-auto max-w-7xl px-4 sm:px-6">
        <div class="reveal text-center">
            <h2 class="text-2xl sm:text-3xl font-semibold tracking-tight text-slate-900">
                Des avantages concrets pour toute la communauté scolaire
            </h2>
            <div class="mx-auto mt-3 h-1 w-16 rounded-full bg-gradient-to-r from-indigo-500 to-emerald-500"></div>
            <p class="mt-4 text-sm text-slate-600 max-w-3xl mx-auto">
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
                <div class="reveal rounded-[28px] border border-black/5 bg-white p-6 shadow-[0_22px_60px_-45px_rgba(0,0,0,.45)] hover:-translate-y-1 transition">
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
            <h2 class="text-2xl sm:text-3xl font-semibold tracking-tight text-slate-900">
                Explorez les modules puissants de votre logiciel de gestion d’école
            </h2>
            <div class="mx-auto mt-3 h-1 w-16 rounded-full bg-gradient-to-r from-indigo-500 to-emerald-500"></div>
            <p class="mt-4 text-sm text-slate-600 max-w-3xl mx-auto">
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
                ['name' => 'Internat', 'desc' => 'Gestion des internes, activités et règles.', 'icon' => '🛏️'],
                ['name' => 'Transport', 'desc' => 'Circuits, élèves, points d’arrêt et suivi.', 'icon' => '🚌'],
                ['name' => 'Finance', 'desc' => 'Paiements, reçus, plans, impayés et exports.', 'icon' => '💰'],
                ['name' => 'Documents', 'desc' => 'Stockage & partage sécurisé (cours, fichiers, pièces).', 'icon' => '📄'],
            ];
        @endphp

        <div class="mt-10 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
            @foreach($modules as $m)
                <div class="reveal rounded-[28px] border border-black/5 bg-white p-6 shadow-[0_22px_60px_-45px_rgba(0,0,0,.45)] hover:-translate-y-1 transition group">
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
                    <div class="mt-4 h-px w-full bg-gradient-to-r from-indigo-200 via-slate-200 to-emerald-200"></div>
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
            <h2 class="text-2xl sm:text-3xl font-semibold tracking-tight text-slate-900">
                Interfaces par rôle
            </h2>
            <div class="mx-auto mt-3 h-1 w-16 rounded-full bg-gradient-to-r from-indigo-500 to-emerald-500"></div>
            <p class="mt-4 text-sm text-slate-600 max-w-3xl mx-auto">
                Une expérience adaptée à chaque profil : administration, enseignant, parent.
            </p>
        </div>

        <div class="mt-10 grid grid-cols-1 lg:grid-cols-3 gap-4">
            @php
                $screens = [
                    ['role' => 'Admin', 'img' => 'images/admin.png', 'hint' => 'Structure, utilisateurs, finance'],
                    ['role' => 'Enseignant', 'img' => 'images/teacher.png', 'hint' => 'Cours, devoirs, notes, présence'],
                    ['role' => 'Parent', 'img' => 'images/parent.png', 'hint' => 'Suivi enfant, documents, paiements'],
                ];
            @endphp

            @foreach($screens as $s)
                <div class="reveal overflow-hidden rounded-[28px] border border-black/5 bg-white shadow-[0_28px_70px_-55px_rgba(0,0,0,.55)] hover:-translate-y-1 transition">
                    <div class="p-5">
                        <div class="flex items-center justify-between">
                            <div class="text-sm font-semibold text-slate-900">{{ $s['role'] }}</div>
                            <span class="text-xs text-slate-500">{{ $s['hint'] }}</span>
                        </div>
                    </div>

                    {{-- Screenshot --}}
                    <div class="relative">
                        <div class="absolute inset-0 bg-gradient-to-t from-black/10 to-transparent pointer-events-none"></div>
                        <img
                            src="{{ asset($s['img']) }}"
                            onerror="this.src='https://dummyimage.com/1200x800/e2e8f0/0f172a&text=Ajoute+ta+capture+ici';"
                            alt="Interface {{ $s['role'] }}"
                            class="w-full object-cover aspect-[16/10]">
                    </div>
                </div>
            @endforeach
        </div>

        <div class="mt-8 flex justify-center reveal">
            <a href="{{ route('login') }}"
               class="rounded-2xl bg-slate-900 px-6 py-3 text-sm font-semibold text-white hover:bg-black transition shadow-sm">
                Tester la plateforme
            </a>
        </div>
    </div>
</section>

{{-- Contact --}}
<section id="contact" class="pb-16">
    <div class="mx-auto max-w-7xl px-4 sm:px-6">
        <div class="reveal relative overflow-hidden rounded-[36px] border border-slate-200 bg-gradient-to-tr from-slate-900 via-slate-800 to-black text-white shadow-[0_40px_100px_-50px_rgba(0,0,0,.8)]">

            <div class="pointer-events-none absolute -top-24 -left-24 h-96 w-96 rounded-full bg-indigo-500/25 blur-3xl"></div>
            <div class="pointer-events-none absolute -bottom-24 -right-24 h-96 w-96 rounded-full bg-emerald-500/25 blur-3xl"></div>

            <div class="relative grid gap-8 p-8 md:grid-cols-2 md:p-12">

                <div>
                    <div class="text-xs uppercase tracking-wider text-white/60">
                        Contact
                    </div>

                    <h3 class="mt-3 text-3xl font-semibold leading-tight">
                        Contactez-nous pour une démonstration
                    </h3>

                    <p class="mt-4 max-w-md text-sm text-white/80 leading-6">
                        Vous avez des questions ? Besoin d’une démo personnalisée ou d’un accompagnement pour votre établissement ?
                        Envoyez un message et je vous répondrai rapidement.
                    </p>

                    <div class="mt-6 space-y-3 text-sm">
                        <div class="flex items-center justify-between gap-3">
                            <span class="text-white/60">Email</span>
                            <span class="font-semibold">yvceen@gmail.com</span>
                        </div>
                        <div class="flex items-center justify-between gap-3">
                            <span class="text-white/60">Téléphone</span>
                            <span class="font-semibold">0703977652</span>
                        </div>
                        <div class="flex items-center justify-between gap-3">
                            <span class="text-white/60">Disponibilité</span>
                            <span class="font-semibold">Maroc (GMT+1)</span>
                        </div>
                    </div>

                    <div class="mt-6 flex flex-wrap gap-3">
                        <span class="inline-flex items-center rounded-full bg-white/10 px-4 py-2 text-sm font-semibold">
                            Installation VPS
                        </span>
                        <span class="inline-flex items-center rounded-full bg-white/10 px-4 py-2 text-sm font-semibold">
                            Multi-établissements
                        </span>
                        <span class="inline-flex items-center rounded-full bg-white/10 px-4 py-2 text-sm font-semibold">
                            Support
                        </span>
                    </div>
                </div>

                {{-- Form (front only) --}}
                <div class="rounded-[28px] border border-white/10 bg-white/5 p-6 backdrop-blur-xl">
                    <div class="text-lg font-semibold">Envoyez-nous un message</div>

                    <form class="mt-5 space-y-3" action="#" method="POST" onsubmit="return false;">
                        <div>
                            <label class="text-xs text-white/70">Nom complet</label>
                            <input class="mt-1 w-full rounded-2xl border border-white/10 bg-white/10 px-4 py-2.5 text-sm text-white placeholder-white/40 focus:outline-none focus:ring-2 focus:ring-emerald-400/60"
                                   placeholder="Ex: Ahmed El…">
                        </div>

                        <div>
                            <label class="text-xs text-white/70">Email</label>
                            <input type="email" class="mt-1 w-full rounded-2xl border border-white/10 bg-white/10 px-4 py-2.5 text-sm text-white placeholder-white/40 focus:outline-none focus:ring-2 focus:ring-emerald-400/60"
                                   placeholder="email@exemple.com">
                        </div>

                        <div>
                            <label class="text-xs text-white/70">Téléphone</label>
                            <input class="mt-1 w-full rounded-2xl border border-white/10 bg-white/10 px-4 py-2.5 text-sm text-white placeholder-white/40 focus:outline-none focus:ring-2 focus:ring-emerald-400/60"
                                   placeholder="+212 …">
                        </div>

                        <div>
                            <label class="text-xs text-white/70">Message</label>
                            <textarea rows="4" class="mt-1 w-full rounded-2xl border border-white/10 bg-white/10 px-4 py-2.5 text-sm text-white placeholder-white/40 focus:outline-none focus:ring-2 focus:ring-emerald-400/60"
                                      placeholder="Décrivez votre besoin…"></textarea>
                        </div>

                        <button class="mt-2 inline-flex w-full items-center justify-center rounded-2xl bg-white px-6 py-3 text-sm font-semibold text-slate-900 hover:bg-slate-100 transition">
                            Envoyer le message
                        </button>

                        <p class="text-xs text-white/50">
                            (Cette version est une maquette. Si tu veux, on la connecte à un controller + mail / WhatsApp.)
                        </p>
                    </form>
                </div>

            </div>
        </div>
    </div>
</section>

<footer class="py-10">
    <div class="mx-auto max-w-7xl px-4 sm:px-6">
        <div class="flex flex-col sm:flex-row items-center justify-between gap-3 text-sm text-slate-500">
            <div>© {{ date('Y') }} {{ config('app.name', 'SchoolApp') }}. Tous droits réservés.</div>
            <div class="flex items-center gap-4">
                <a href="#modules" class="font-semibold text-slate-700 hover:text-slate-900 transition">Modules</a>
                <a href="#contact" class="font-semibold text-slate-700 hover:text-slate-900 transition">Contact</a>
                <a href="{{ route('login') }}" class="font-semibold text-slate-700 hover:text-slate-900 transition">Login</a>
            </div>
        </div>
    </div>
</footer>

<script>
    // Reveal on scroll (simple + clean)
    const els = document.querySelectorAll('.reveal');
    const io = new IntersectionObserver((entries) => {
        entries.forEach(e => {
            if (e.isIntersecting) e.target.classList.add('is-visible');
        });
    }, { threshold: 0.12 });

    els.forEach(el => io.observe(el));
</script>

</body>
</html>