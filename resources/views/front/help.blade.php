<!DOCTYPE html>
<html lang="fr" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <title>Aide & FAQ – VizaFlow</title>
    <link rel="icon" type="image/png" href="{{ asset('logo.jpg') }}">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <meta name="description" content="Centre d’aide VizaFlow : questions fréquentes, check-list, rendez-vous, suivi de dossier et assistance.">
    <meta property="og:title" content="Aide & FAQ – VizaFlow">
    <meta property="og:description" content="Trouvez rapidement des réponses et des conseils pour réussir votre dossier de visa.">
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
                    },
                    boxShadow: {
                        glow: '0 0 18px rgba(16, 185, 129, 0.35)',
                    },
                },
            },
        }
    </script>

    <script>
        (function () {
            const stored = localStorage.getItem('theme');
            const prefersDark = window.matchMedia && window.matchMedia('(prefers-color-scheme: dark)').matches;
            const isDark = stored === 'dark' || (!stored && prefersDark);
            if (isDark) document.documentElement.classList.add('dark');
        })();
    </script>

    <style>
        :focus-visible { outline: 2px solid rgba(16,185,129,.7); outline-offset: 2px; }
    </style>
</head>

<body class="bg-gray-50 text-gray-900 antialiased dark:bg-gray-900 dark:text-gray-100">
<div class="min-h-screen flex flex-col">

    {{-- HEADER (reprend le style WOW de tes autres pages) --}}
    <header class="sticky top-0 z-30 border-b border-primary/20 bg-white/90 dark:bg-gray-900/90 backdrop-blur shadow-sm">
        <div class="max-w-7xl mx-auto px-4 py-3 flex items-center justify-between gap-4">
            <a href="{{ url('/') }}" class="flex items-center gap-2 hover:scale-[1.01] transition" aria-label="Aller à l'accueil VizaFlow">
                <img src="{{ asset('logo.jpg') }}" alt="VizaFlow" class="h-10 w-10 rounded-full ring-1 ring-primary/10">
                <div class="leading-tight">
                    <div class="font-extrabold text-lg text-primary dark:text-secondary">VizaFlow</div>
                    <div class="text-xs text-gray-500 dark:text-gray-300">Portail de gestion des visas</div>
                </div>
            </a>

            <nav class="hidden lg:flex items-center gap-1 text-sm font-medium whitespace-nowrap" aria-label="Menu principal">
                <a href="{{ url('/') }}" class="px-3 py-2 rounded-lg transition hover:bg-gray-100 dark:hover:bg-gray-800 text-gray-700 dark:text-gray-200">
                    Accueil
                </a>

                <div class="relative group">
                    <a href="{{ url('/visa/demande') }}" class="px-3 py-2 rounded-lg transition hover:bg-gray-100 dark:hover:bg-gray-800 text-gray-700 dark:text-gray-200">
                        Demande de visa
                    </a>
                    <div class="absolute left-0 mt-2 w-60 rounded-xl bg-white dark:bg-gray-900 border border-gray-200 dark:border-gray-800 shadow-xl
                                opacity-0 scale-95 translate-y-2 pointer-events-none
                                group-hover:opacity-100 group-hover:scale-100 group-hover:translate-y-0 group-hover:pointer-events-auto transition duration-150">
                        <div class="p-2">
                            <a href="{{ url('/visa/types/court-sejour') }}" class="block px-3 py-2 rounded-lg text-sm text-gray-700 dark:text-gray-200 hover:bg-secondary/10 dark:hover:bg-secondary/20 hover:text-secondary transition">
                                Court séjour
                            </a>
                            <a href="{{ url('/visa/types/long-sejour') }}" class="block px-3 py-2 rounded-lg text-sm text-gray-700 dark:text-gray-200 hover:bg-secondary/10 dark:hover:bg-secondary/20 hover:text-secondary transition">
                                Long séjour
                            </a>
                            <a href="{{ url('/visa/types/famille') }}" class="block px-3 py-2 rounded-lg text-sm text-gray-700 dark:text-gray-200 hover:bg-secondary/10 dark:hover:bg-secondary/20 hover:text-secondary transition">
                                Visa famille / visite
                            </a>
                        </div>
                    </div>
                </div>

                <a href="{{ url('/visa/preparer') }}" class="px-3 py-2 rounded-lg transition hover:bg-gray-100 dark:hover:bg-gray-800 text-gray-700 dark:text-gray-200">
                    Préparer mon dossier
                </a>
                <a href="{{ url('/appointments/reservation') }}" class="px-3 py-2 rounded-lg transition hover:bg-gray-100 dark:hover:bg-gray-800 text-gray-700 dark:text-gray-200">
                    Prendre rendez-vous
                </a>
                <a href="{{ url('/applications/suivi') }}" class="px-3 py-2 rounded-lg transition hover:bg-gray-100 dark:hover:bg-gray-800 text-gray-700 dark:text-gray-200">
                    Suivre ma demande
                </a>
                <a href="{{ url('/centres-partenaires') }}" class="px-3 py-2 rounded-lg transition hover:bg-gray-100 dark:hover:bg-gray-800 text-gray-700 dark:text-gray-200">
                    Centres partenaires
                </a>

                <a href="{{ url('/aide') }}" class="px-3 py-2 rounded-lg transition bg-secondary text-white hover:bg-secondary/90 shadow-glow">
                    Aide & FAQ
                </a>

                <a href="{{ url('/mon-espace/dashboard') }}" class="px-3 py-2 rounded-lg transition bg-primary text-white hover:bg-primary/90">
                    Mon espace
                </a>

                <button type="button"
                        class="ml-2 px-3 py-2 rounded-lg border border-gray-200 dark:border-gray-800 hover:bg-gray-100 dark:hover:bg-gray-800 transition"
                        onclick="toggleTheme()" aria-label="Basculer thème clair/sombre">
                    <span class="text-xs">🌓</span>
                </button>
            </nav>

            <div class="lg:hidden flex items-center gap-2">
                <button type="button"
                        class="px-3 py-2 rounded-lg border border-gray-200 dark:border-gray-800 hover:bg-gray-100 dark:hover:bg-gray-800 transition"
                        onclick="toggleTheme()" aria-label="Basculer thème clair/sombre">
                    🌓
                </button>
            </div>
        </div>
    </header>

    {{-- HERO --}}
    <section class="border-b border-primary/10 bg-gradient-to-r from-indigo-700 via-indigo-600 to-blue-500 text-white">
        <div class="max-w-7xl mx-auto px-4 py-10">
            <div class="inline-flex items-center gap-2 text-xs bg-white/10 border border-white/15 rounded-full px-3 py-1">
                <span class="h-2 w-2 rounded-full bg-secondary shadow-glow"></span>
                <span>Support VizaFlow • Assistance intelligente</span>
            </div>

            <h1 class="mt-4 text-3xl md:text-4xl font-extrabold tracking-tight">
                Aide & FAQ
            </h1>

            <p class="mt-3 text-base md:text-lg text-white/90 max-w-3xl">
                Réponses rapides, conseils pratiques, check-list, rendez-vous et suivi.
                Objectif : <span class="font-semibold">zéro stress</span>, dossier <span class="font-semibold">complet</span>.
            </p>

            <div class="mt-6 flex flex-wrap gap-3">
                <a href="{{ url('/visa/preparer') }}"
                   class="inline-flex items-center justify-center rounded-lg bg-white text-indigo-700 font-semibold px-5 py-3 shadow hover:opacity-95">
                    Voir la check-list
                </a>
                <a href="{{ url('/visa/demande') }}"
                   class="inline-flex items-center justify-center rounded-lg border border-white/70 text-white font-semibold px-5 py-3 hover:bg-white/10">
                    Commencer ma demande
                </a>
            </div>
        </div>
    </section>

    {{-- CONTENT --}}
    <main class="flex-1">
        <div class="max-w-7xl mx-auto px-4 py-10">
            <div class="grid lg:grid-cols-12 gap-6">

                {{-- MAIN --}}
                <div class="lg:col-span-8 space-y-6">

                    {{-- Search --}}
                    <div class="bg-white dark:bg-gray-900/60 border border-gray-200 dark:border-gray-800 rounded-2xl shadow-sm p-6">
                        <div class="flex items-center justify-between gap-4 flex-wrap">
                            <div>
                                <div class="text-lg font-extrabold">Trouver une réponse</div>
                                <p class="mt-1 text-sm text-gray-600 dark:text-gray-300">
                                    Tape un mot-clé : passeport, rendez-vous, photo, délais, paiement…
                                </p>
                            </div>
                        </div>
                        <div class="mt-4">
                            <input id="faqSearch" type="text"
                                   class="w-full rounded-xl border border-gray-200 dark:border-gray-800 bg-white/80 dark:bg-gray-950/30 px-4 py-3
                                          focus:ring-2 focus:ring-secondary/40"
                                   placeholder="Ex: photo, invitation, assurance, biométrie…"
                                   oninput="filterFaq(this.value)">
                        </div>
                    </div>

                    {{-- FAQ --}}
                    <div class="bg-white dark:bg-gray-900/60 border border-gray-200 dark:border-gray-800 rounded-2xl shadow-sm p-6">
                        <div class="flex items-center justify-between">
                            <div>
                                <div class="text-lg font-extrabold">Questions fréquentes</div>
                                <p class="mt-1 text-sm text-gray-600 dark:text-gray-300">
                                    Les réponses ci-dessous couvrent 80% des blocages.
                                </p>
                            </div>
                            <span class="px-3 py-1 rounded-full text-xs bg-secondary/10 text-secondary border border-secondary/20">
                                Mis à jour 2026
                            </span>
                        </div>

                        <div class="mt-5 space-y-3" id="faqList">

                            {{-- Item --}}
                            <details class="faq-item group rounded-xl border border-gray-200 dark:border-gray-800 p-4">
                                <summary class="cursor-pointer list-none flex items-center justify-between gap-3">
                                    <span class="font-semibold">Quels documents sont généralement obligatoires ?</span>
                                    <span class="text-secondary group-open:rotate-45 transition">＋</span>
                                </summary>
                                <div class="mt-3 text-sm text-gray-600 dark:text-gray-300 leading-relaxed">
                                    Passeport valide, photos conformes, formulaire, justificatifs de ressources,
                                    assurance (selon pays), réservation/hébergement, invitation (si applicable).
                                    La check-list VizaFlow s’adapte automatiquement au pays et au type de visa.
                                </div>
                            </details>

                            <details class="faq-item group rounded-xl border border-gray-200 dark:border-gray-800 p-4">
                                <summary class="cursor-pointer list-none flex items-center justify-between gap-3">
                                    <span class="font-semibold">Pourquoi mon dossier est “en cours” longtemps ?</span>
                                    <span class="text-secondary group-open:rotate-45 transition">＋</span>
                                </summary>
                                <div class="mt-3 text-sm text-gray-600 dark:text-gray-300 leading-relaxed">
                                    “En cours” peut vouloir dire : vérification des pièces, attente d’un complément,
                                    backlog au centre, ou traitement consulaire. Dans VizaFlow, la progression et les commentaires
                                    aident à comprendre ce qui bloque.
                                </div>
                            </details>

                            <details class="faq-item group rounded-xl border border-gray-200 dark:border-gray-800 p-4">
                                <summary class="cursor-pointer list-none flex items-center justify-between gap-3">
                                    <span class="font-semibold">Comment prendre rendez-vous ?</span>
                                    <span class="text-secondary group-open:rotate-45 transition">＋</span>
                                </summary>
                                <div class="mt-3 text-sm text-gray-600 dark:text-gray-300 leading-relaxed">
                                    Va sur “Prendre rendez-vous”, choisis le centre, sélectionne un créneau disponible
                                    et confirme. Tu reçois une confirmation et tu peux retrouver l’historique dans ton espace.
                                </div>
                            </details>

                            <details class="faq-item group rounded-xl border border-gray-200 dark:border-gray-800 p-4">
                                <summary class="cursor-pointer list-none flex items-center justify-between gap-3">
                                    <span class="font-semibold">Quelle photo est acceptée ?</span>
                                    <span class="text-secondary group-open:rotate-45 transition">＋</span>
                                </summary>
                                <div class="mt-3 text-sm text-gray-600 dark:text-gray-300 leading-relaxed">
                                    En général : fond clair, visage net, pas d’ombre, format conforme (35x45 ou selon pays).
                                    VizaFlow te donne le format exact en fonction du pays + type de visa.
                                </div>
                            </details>

                            <details class="faq-item group rounded-xl border border-gray-200 dark:border-gray-800 p-4">
                                <summary class="cursor-pointer list-none flex items-center justify-between gap-3">
                                    <span class="font-semibold">Où suivre ma demande ?</span>
                                    <span class="text-secondary group-open:rotate-45 transition">＋</span>
                                </summary>
                                <div class="mt-3 text-sm text-gray-600 dark:text-gray-300 leading-relaxed">
                                    Menu “Suivre ma demande”. Si tu es connecté, tu verras aussi le suivi détaillé dans ton espace.
                                </div>
                            </details>

                        </div>
                    </div>
                </div>

                {{-- ASIDE --}}
                <aside class="lg:col-span-4 space-y-4">
                    <div class="bg-gradient-to-br from-secondary/15 to-primary/10 border border-gray-200 dark:border-gray-800 rounded-2xl p-5">
                        <div class="font-semibold text-gray-900 dark:text-gray-100">Actions rapides</div>
                        <p class="mt-1 text-sm text-gray-600 dark:text-gray-300">
                            Les raccourcis les plus utilisés.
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

                    <div class="bg-white dark:bg-gray-900/60 border border-gray-200 dark:border-gray-800 rounded-2xl p-5">
                        <div class="font-semibold">Centres partenaires</div>
                        <p class="mt-1 text-sm text-gray-600 dark:text-gray-300">
                            Trouve le centre le plus proche et prépare ta visite.
                        </p>
                        <a href="{{ url('/centres-partenaires') }}"
                           class="mt-3 inline-block text-sm font-semibold text-indigo-600 hover:text-secondary">
                            Voir la liste →
                        </a>
                    </div>

                    <div class="bg-white dark:bg-gray-900/60 border border-gray-200 dark:border-gray-800 rounded-2xl p-5">
                        <div class="font-semibold">Besoin d’assistance ?</div>
                        <p class="mt-1 text-sm text-gray-600 dark:text-gray-300">
                            Écris-nous et on te guide.
                        </p>
                        <a href="{{ url('/contact') }}"
                           class="mt-3 inline-flex items-center justify-center px-4 py-2 rounded-lg bg-primary text-white text-sm font-semibold hover:bg-primary/90">
                            Contacter le support
                        </a>
                    </div>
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
                <p>© 2026 VizaFlow. Tous droits réservés.</p>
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

<script>
    function toggleTheme() {
        const root = document.documentElement;
        const isDark = root.classList.contains('dark');
        if (isDark) {
            root.classList.remove('dark');
            localStorage.setItem('theme', 'light');
        } else {
            root.classList.add('dark');
            localStorage.setItem('theme', 'dark');
        }
    }

    function filterFaq(query) {
        query = (query || '').toLowerCase().trim();
        const items = document.querySelectorAll('.faq-item');
        items.forEach(item => {
            const text = item.innerText.toLowerCase();
            item.style.display = text.includes(query) ? '' : 'none';
        });
    }
</script>
</body>
</html>