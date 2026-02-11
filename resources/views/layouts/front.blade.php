<!DOCTYPE html>
<html lang="fr" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <title>@yield('title', 'VizaFlow')</title>
    <link rel="icon" type="image/png" href="{{ asset('logo.jpg') }}">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <meta name="description" content="@yield('meta_description', 'VizaFlow centralise la création, la préparation et le suivi de vos dossiers de visa.')">
    <meta property="og:title" content="@yield('og_title', 'VizaFlow – Portail de gestion des visas')">
    <meta property="og:description" content="@yield('og_description', 'Créez, préparez et suivez vos démarches de visa en toute sérénité.')">
    <meta property="og:type" content="website">
    <meta property="og:image" content="{{ asset('logo.jpg') }}">

    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            darkMode: 'class',
            theme: {
                extend: {
                    colors: {
                        primary: '#1E3A8A',
                        secondary: '#10B981',
                        accent: '#F59E0B',
                        ink: '#0B1220',
                    },
                    boxShadow: {
                        glow: '0 0 22px rgba(16, 185, 129, 0.35)',
                        soft: '0 10px 30px rgba(15, 23, 42, 0.12)'
                    }
                }
            }
        }
    </script>

    <script>
        (function () {
            const stored = localStorage.getItem('theme');
            const prefersDark = window.matchMedia && window.matchMedia('(prefers-color-scheme: dark)').matches;
            const isDark = stored === 'dark' || (!stored && prefersDark);
            if (isDark) document.documentElement.classList.add('dark');
        })();
        function toggleTheme() {
            const root = document.documentElement;
            const isDark = root.classList.contains('dark');
            root.classList.toggle('dark', !isDark);
            localStorage.setItem('theme', isDark ? 'light' : 'dark');
        }
    </script>

    <style>
        :focus-visible { outline: 2px solid rgba(16,185,129,.7); outline-offset: 2px; }
        .grid-bg{
            background-image:
              radial-gradient(circle at 1px 1px, rgba(148,163,184,.25) 1px, transparent 0);
            background-size: 28px 28px;
        }
    </style>

    @stack('head')
</head>

<body class="bg-gray-50 text-gray-900 antialiased dark:bg-gray-900 dark:text-gray-100">
<div class="min-h-screen flex flex-col">

    {{-- HEADER --}}
    <header class="sticky top-0 z-30 border-b border-primary/20 bg-white/85 dark:bg-gray-900/85 backdrop-blur shadow-sm">
        <div class="max-w-7xl mx-auto px-4 py-3 flex items-center justify-between gap-4">
            <a href="{{ url('/') }}" class="flex items-center gap-2 hover:scale-[1.01] transition" aria-label="Accueil VizaFlow">
                <img src="{{ asset('logo.jpg') }}" alt="VizaFlow" class="h-10 w-10 rounded-full ring-1 ring-primary/10">
                <div class="leading-tight">
                    <div class="font-extrabold text-lg text-primary dark:text-secondary">VizaFlow</div>
                    <div class="text-xs text-gray-500 dark:text-gray-300">Portail de gestion des visas</div>
                </div>
            </a>

            <nav class="hidden lg:flex items-center gap-1 text-sm font-medium whitespace-nowrap">
                <a href="{{ url('/') }}" class="px-3 py-2 rounded-lg hover:bg-gray-100 dark:hover:bg-gray-800 transition">Accueil</a>

                <div class="relative group">
                    <a href="{{ url('/visa/demande') }}" class="px-3 py-2 rounded-lg hover:bg-gray-100 dark:hover:bg-gray-800 transition">
                        Demande de visa
                    </a>
                    <div class="absolute left-0 mt-2 w-64 rounded-xl bg-white dark:bg-gray-900 border border-gray-200 dark:border-gray-800 shadow-xl
                                opacity-0 scale-95 translate-y-2 pointer-events-none
                                group-hover:opacity-100 group-hover:scale-100 group-hover:translate-y-0 group-hover:pointer-events-auto transition duration-150">
                        <div class="p-2">
                            <a href="{{ url('/visa/types/court-sejour') }}" class="block px-3 py-2 rounded-lg hover:bg-secondary/10 dark:hover:bg-secondary/20 hover:text-secondary transition">
                                Court séjour
                            </a>
                            <a href="{{ url('/visa/types/long-sejour') }}" class="block px-3 py-2 rounded-lg hover:bg-secondary/10 dark:hover:bg-secondary/20 hover:text-secondary transition">
                                Long séjour
                            </a>
                            <a href="{{ url('/visa/types/famille') }}" class="block px-3 py-2 rounded-lg hover:bg-secondary/10 dark:hover:bg-secondary/20 hover:text-secondary transition">
                                Visa famille / visite
                            </a>
                        </div>
                    </div>
                </div>

                <a href="{{ url('/visa/preparer') }}" class="px-3 py-2 rounded-lg hover:bg-gray-100 dark:hover:bg-gray-800 transition">Préparer mon dossier</a>
                <a href="{{ url('/appointments/reservation') }}" class="px-3 py-2 rounded-lg hover:bg-gray-100 dark:hover:bg-gray-800 transition">Prendre rendez-vous</a>
                <a href="{{ url('/applications/suivi') }}" class="px-3 py-2 rounded-lg hover:bg-gray-100 dark:hover:bg-gray-800 transition">Suivre ma demande</a>
                <a href="{{ url('/centres-partenaires') }}" class="px-3 py-2 rounded-lg hover:bg-gray-100 dark:hover:bg-gray-800 transition">Centres partenaires</a>
                <a href="{{ url('/aide') }}" class="px-3 py-2 rounded-lg hover:bg-gray-100 dark:hover:bg-gray-800 transition">Aide & FAQ</a>

                <a href="{{ url('/mon-espace/dashboard') }}" class="px-3 py-2 rounded-lg bg-secondary text-white hover:bg-secondary/90 shadow-glow transition">
                    Mon espace
                </a>

                <button type="button" class="ml-2 px-3 py-2 rounded-lg border border-gray-200 dark:border-gray-800 hover:bg-gray-100 dark:hover:bg-gray-800 transition"
                        onclick="toggleTheme()" aria-label="Basculer thème">
                    🌓
                </button>
            </nav>

            <div class="lg:hidden flex items-center gap-2">
                <button type="button" class="px-3 py-2 rounded-lg border border-gray-200 dark:border-gray-800" onclick="toggleTheme()">🌓</button>
            </div>
        </div>
    </header>

    {{-- HERO --}}
    <section class="relative overflow-hidden">
        <div class="absolute inset-0 bg-gradient-to-r from-indigo-800 via-indigo-700 to-blue-600"></div>
        <div class="absolute inset-0 opacity-30 grid-bg"></div>
        <div class="relative max-w-7xl mx-auto px-4 py-10 text-white">
            <div class="inline-flex items-center gap-2 text-xs bg-white/10 border border-white/15 rounded-full px-3 py-1">
                <span class="h-2 w-2 rounded-full bg-secondary shadow-glow"></span>
                <span>@yield('hero_badge', 'VizaFlow • Portail de gestion des visas')</span>
            </div>
            <h1 class="mt-4 text-3xl md:text-4xl font-extrabold tracking-tight">@yield('hero_title')</h1>
            <p class="mt-3 text-base md:text-lg text-white/90 max-w-3xl">@yield('hero_subtitle')</p>

            <div class="mt-6 flex flex-wrap gap-3">
                @yield('hero_cta')
            </div>
        </div>
    </section>

    {{-- CONTENT --}}
    <main class="flex-1">
        <div class="max-w-7xl mx-auto px-4 py-10">
            <div class="grid lg:grid-cols-12 gap-6">
                <div class="lg:col-span-8">
                    <div class="bg-white dark:bg-gray-900/60 border border-gray-200 dark:border-gray-800 rounded-2xl shadow-soft p-6">
                        @yield('content')
                    </div>
                </div>

                <aside class="lg:col-span-4 space-y-4">
                    <div class="bg-gradient-to-br from-secondary/15 to-primary/10 border border-gray-200 dark:border-gray-800 rounded-2xl p-5">
                        <div class="font-semibold text-gray-900 dark:text-gray-100">Besoin d’un coup de main ?</div>
                        <p class="mt-1 text-sm text-gray-600 dark:text-gray-300">
                            Consultez la check-list, prenez RDV, ou suivez votre dossier.
                        </p>
                        <div class="mt-4 flex flex-col gap-2">
                            <a href="{{ url('/visa/preparer') }}" class="px-4 py-2 rounded-lg bg-secondary text-white text-sm font-semibold hover:bg-secondary/90">
                                Voir la check-list
                            </a>
                            <a href="{{ url('/appointments/reservation') }}" class="px-4 py-2 rounded-lg border border-gray-200 dark:border-gray-800 text-sm font-semibold hover:bg-gray-50 dark:hover:bg-gray-800">
                                Prendre rendez-vous
                            </a>
                            <a href="{{ url('/applications/suivi') }}" class="px-4 py-2 rounded-lg border border-gray-200 dark:border-gray-800 text-sm font-semibold hover:bg-gray-50 dark:hover:bg-gray-800">
                                Suivre mon dossier
                            </a>
                        </div>
                    </div>

                    @yield('aside')
                </aside>
            </div>
        </div>
    </main>

    {{-- FOOTER --}}
    <footer class="border-t border-gray-200 dark:border-gray-800 bg-white dark:bg-gray-900">
        <div class="max-w-7xl mx-auto px-4 py-8 grid gap-4 md:grid-cols-3 text-sm text-gray-600 dark:text-gray-300">
            <div>
                <div class="font-semibold text-gray-800 dark:text-gray-100">VizaFlow</div>
                <p class="mt-1 text-xs">
                    Plateforme moderne pour centraliser la création, la préparation et le suivi des dossiers de visa.
                </p>
            </div>
            <div class="md:text-center">
                <p>© {{ date('Y') }} VizaFlow. Tous droits réservés.</p>
                <p class="mt-1">Produit par <span class="font-semibold text-accent">EMYO Facilitator</span>.</p>
            </div>
            <div class="md:text-right">
                <a href="{{ url('/contact') }}" class="hover:text-secondary transition">Contact</a>
                <span class="mx-2 opacity-50">•</span>
                <a href="{{ url('/mentions-legales') }}" class="hover:text-secondary transition">Mentions légales</a>
            </div>
        </div>
    </footer>
</div>

@stack('scripts')
</body>
</html>