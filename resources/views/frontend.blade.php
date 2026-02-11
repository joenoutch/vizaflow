<!DOCTYPE html>
<html lang="fr" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <title>@yield('title', 'VizaFlow – Portail de gestion des visas')</title>
    <link rel="icon" type="image/png" href="{{ asset('logo.jpg') }}">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    {{-- SEO par défaut --}}
    @hasSection('meta')
        @yield('meta')
    @else
        <meta name="description" content="VizaFlow centralise la création, la préparation et le suivi de vos dossiers de visa pour plusieurs ambassades (France, Belgique, Canada, etc.).">
        <meta property="og:title" content="VizaFlow – Portail de gestion des visas">
        <meta property="og:description" content="Créez, préparez et suivez vos démarches de visa en toute sérénité.">
        <meta property="og:type" content="website">
        <meta property="og:image" content="{{ asset('logo.jpg') }}">
    @endif

    {{-- Tailwind CDN --}}
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            darkMode: 'class',
            theme: {
                extend: {
                    colors: {
                        primary: '#1E3A8A',   // Bleu Nuit (autorité)
                        secondary: '#10B981', // Vert Émeraude (succès)
                        accent: '#F59E0B',    // Ambre (alertes)
                    },
                    boxShadow: {
                        'glow': '0 0 18px rgba(16, 185, 129, 0.35)',
                    },
                },
            },
        }
    </script>

    {{-- Dark mode: applique au plus tôt pour éviter le "flash" --}}
    <script>
        (function () {
            const stored = localStorage.getItem('theme');
            const prefersDark = window.matchMedia && window.matchMedia('(prefers-color-scheme: dark)').matches;
            const isDark = stored === 'dark' || (!stored && prefersDark);
            if (isDark) document.documentElement.classList.add('dark');
        })();
    </script>

    <style>
        /* Petite qualité UX: focus visible */
        :focus-visible { outline: 2px solid rgba(16,185,129,.7); outline-offset: 2px; }
    </style>

    @stack('head')
</head>

<body class="bg-gray-50 text-gray-900 antialiased dark:bg-gray-900 dark:text-gray-100">
@php
    // Menu par défaut si $mainMenu n’est pas fourni par le contrôleur
    $menu = $mainMenu ?? [
        [
            'label' => 'Accueil',
            'url'   => route('front.home'),
            'children' => [],
        ],
        [
            'label' => 'Demande de visa',
            'url'   => route('front.visa.demande'),
            'children' => [
                ['label' => 'Court séjour',  'url' => url('/visa/types/court-sejour')],
                ['label' => 'Long séjour',   'url' => url('/visa/types/long-sejour')],
                ['label' => 'Visa famille / visite', 'url' => url('/visa/types/famille')],
            ],
        ],
        [
            'label' => 'Préparer mon dossier',
            'url'   => route('front.visa.preparer'),
            'children' => [],
        ],
        [
            'label' => 'Prendre rendez-vous',
            'url'   => route('front.appointments.reservation'),
            'children' => [],
        ],
        [
            'label' => 'Suivre ma demande',
            'url'   => route('front.applications.suivi'),
            'children' => [],
        ],
        [
            'label' => 'Centres partenaires',
            'url'   => Route::has('front.centres') ? route('front.centres') : url('/centres-partenaires'),
            'children' => [],
        ],
        [
            'label' => 'Aide & FAQ',
            'url'   => route('front.aide'),
            'children' => [],
        ],
        [
            'label' => 'Contact',
            'url'   => route('contact.show'),
            'children' => [],
        ],
    ];

    // Lien "Mon espace" robuste:
    // - si l’utilisateur est connecté => dashboard
    // - sinon => login (ou /mon-espace si tu gères un routeur custom)
    $spaceUrl = auth()->check()
        ? url('/mon-espace/dashboard')
        : url('/login'); // adapte si ton login est ailleurs

    // On l'injecte toujours dans le menu (évite disparition aléatoire selon pages)
    array_splice($menu, 7, 0, [[
        'label' => 'Mon espace',
        'url'   => $spaceUrl,
        'children' => [],
        'is_cta' => true,
    ]]);

    // Petite aide: URL actuelle
    $currentUrl = url()->current();
@endphp

<div class="min-h-screen flex flex-col">

    {{-- HEADER --}}
    <header class="sticky top-0 z-30 border-b border-primary/20 bg-white/90 dark:bg-gray-900/90 backdrop-blur shadow-sm">
        <div class="max-w-7xl mx-auto px-4 py-3 flex items-center justify-between gap-4">

            {{-- Brand --}}
            <a href="{{ route('front.home') }}" class="flex items-center gap-2 hover:scale-[1.01] transition" aria-label="Aller à l'accueil VizaFlow">
                <img src="{{ asset('logo.jpg') }}" alt="VizaFlow" class="h-10 w-10 rounded-full ring-1 ring-primary/10">
                <div class="leading-tight">
                    <div class="font-extrabold text-lg text-primary dark:text-secondary">VizaFlow</div>
                    <div class="text-xs text-gray-500 dark:text-gray-300">Portail de gestion des visas</div>
                </div>
            </a>

            {{-- NAV desktop --}}
            <nav class="hidden lg:flex items-center gap-1 text-sm font-medium whitespace-nowrap" aria-label="Menu principal">
				<div class="relative group">
					<a href="{{ route('front.home') }}" class=" px-3 py-2 rounded-lg transition hover:bg-gray-100 dark:hover:bg-gray-800 text-secondary whitespace-nowrap ">
						Accueil
					</a>
				</div>
				<div class="relative group">
					<a href="{{ route('front.visa.demande') }}" class=" px-3 py-2 rounded-lg transition hover:bg-gray-100 dark:hover:bg-gray-800 text-gray-700 dark:text-gray-200 whitespace-nowrap ">
						Demande de visa
					</a>
					<div class="absolute left-0 mt-2 w-60 rounded-xl bg-white dark:bg-gray-900 border border-gray-200 dark:border-gray-800 shadow-xl opacity-0 scale-95 translate-y-2 pointer-events-none group-hover:opacity-100 group-hover:scale-100 group-hover:translate-y-0 group-hover:pointer-events-auto transition duration-150">
						<div class="p-2">
							<a href="{{ route('front.visa.types.show', 'court-sejour') }}" class="block px-3 py-2 rounded-lg text-sm text-gray-700 dark:text-gray-200 hover:bg-secondary/10 dark:hover:bg-secondary/20 hover:text-secondary transition">
								Court séjour
							</a>
							<a href="{{ route('front.visa.types.show', 'long-sejour') }}" class="block px-3 py-2 rounded-lg text-sm text-gray-700 dark:text-gray-200 hover:bg-secondary/10 dark:hover:bg-secondary/20 hover:text-secondary transition">
								Long séjour
							</a>
							<a href="{{ route('front.visa.types.show', 'famille') }}" class="block px-3 py-2 rounded-lg text-sm text-gray-700 dark:text-gray-200 hover:bg-secondary/10 dark:hover:bg-secondary/20 hover:text-secondary transition">
								Visa famille / visite
							</a>
						</div>
					</div>
				</div>
				<div class="relative group">
					<a href="{{ route('front.visa.preparer') }}" class=" px-3 py-2 rounded-lg transition hover:bg-gray-100 dark:hover:bg-gray-800 text-gray-700 dark:text-gray-200 whitespace-nowrap ">
						Préparer mon dossier
					</a>
				</div>
				<div class="relative group">
					<a href="{{ route('front.appointments.reservation') }}" class=" px-3 py-2 rounded-lg transition hover:bg-gray-100 dark:hover:bg-gray-800 text-gray-700 dark:text-gray-200 whitespace-nowrap ">
						Prendre rendez-vous
					</a>
				</div>
				<div class="relative group">
					<a href="{{ route('front.applications.suivi') }}" class=" px-3 py-2 rounded-lg transition hover:bg-gray-100 dark:hover:bg-gray-800 text-gray-700 dark:text-gray-200 whitespace-nowrap ">
						Suivre ma demande
					</a>
				</div>
				<div class="relative group">
					<a href="{{ route('front.centres') }}" class=" px-3 py-2 rounded-lg transition hover:bg-gray-100 dark:hover:bg-gray-800 text-gray-700 dark:text-gray-200 whitespace-nowrap ">
						Centres partenaires
					</a>
				</div>
				<div class="relative group">
					<a href="{{ route('front.aide') }}" class=" px-3 py-2 rounded-lg transition hover:bg-gray-100 dark:hover:bg-gray-800 text-gray-700 dark:text-gray-200 whitespace-nowrap ">
						Aide &amp; FAQ
					</a>
				</div>
				<div class="relative group">
					<a href="{{ auth()->check() ? route('user.dashboard') : route('account.show') }}" class=" px-3 py-2 rounded-lg transition bg-secondary text-white hover:bg-secondary/90 shadow-glow text-gray-700 dark:text-gray-200 whitespace-nowrap ">
						Mon espace
					</a>
				</div>
				<div class="relative group">
					<a href="{{ route('contact.show') }}" class=" px-3 py-2 rounded-lg transition hover:bg-gray-100 dark:hover:bg-gray-800 text-gray-700 dark:text-gray-200 whitespace-nowrap ">
						Contact
					</a>
				</div>
				<button type="button" class="ml-2 px-3 py-2 rounded-lg border border-gray-200 dark:border-gray-800 hover:bg-gray-100 dark:hover:bg-gray-800 transition" onclick="toggleTheme()" aria-label="Basculer thème clair/sombre">
					<span class="text-xs">🌓</span>
				</button>
			</nav>

            {{-- Mobile controls --}}
            <div class="lg:hidden flex items-center gap-2">
				<button type="button" class="px-3 py-2 rounded-lg border border-gray-200 dark:border-gray-800 hover:bg-gray-100 dark:hover:bg-gray-800 transition" onclick="toggleTheme()" aria-label="Basculer thème clair/sombre">
					🌓
				</button>
				<button type="button" class="px-3 py-2 rounded-lg bg-primary text-white hover:bg-primary/90 transition" onclick="openMobileMenu()" aria-label="Ouvrir le menu">
					☰
				</button>
			</div>

			<!-- Overlay et panel mobile -->
			<div id="mobileMenuOverlay" class="hidden fixed inset-0 z-40 bg-black/40" onclick="closeMobileMenu()" aria-hidden="true"></div>
			<div id="mobileMenuPanel" class="hidden fixed top-0 right-0 z-50 h-full w-[85%] max-w-sm bg-white dark:bg-gray-900 border-l border-gray-200 dark:border-gray-800 shadow-2xl">
				<div class="p-4 flex items-center justify-between border-b border-gray-200 dark:border-gray-800">
					<div class="font-bold text-primary dark:text-secondary">Menu</div>
					<button type="button" class="px-3 py-2 rounded-lg hover:bg-gray-100 dark:hover:bg-gray-800" onclick="closeMobileMenu()" aria-label="Fermer le menu">✕</button>
				</div>
				<div class="p-3 space-y-1">
					<a href="{{ route('front.home') }}" class="block px-3 py-3 rounded-lg text-sm text-gray-800 dark:text-gray-100 hover:bg-gray-100 dark:hover:bg-gray-800"> Accueil </a>
					<a href="{{ route('front.visa.demande') }}" class="block px-3 py-3 rounded-lg text-sm text-gray-800 dark:text-gray-100 hover:bg-gray-100 dark:hover:bg-gray-800"> Demande de visa </a>
					<div class="ml-3 border-l border-gray-200 dark:border-gray-800 pl-3 pb-2">
						<a href="{{ route('front.visa.types.show', 'court-sejour') }}" class="block px-3 py-2 rounded-lg text-sm text-gray-700 dark:text-gray-200 hover:bg-secondary/10 dark:hover:bg-secondary/20 hover:text-secondary"> Court séjour </a>
						<a href="{{ route('front.visa.types.show', 'long-sejour') }}" class="block px-3 py-2 rounded-lg text-sm text-gray-700 dark:text-gray-200 hover:bg-secondary/10 dark:hover:bg-secondary/20 hover:text-secondary"> Long séjour </a>
						<a href="{{ route('front.visa.types.show', 'famille') }}" class="block px-3 py-2 rounded-lg text-sm text-gray-700 dark:text-gray-200 hover:bg-secondary/10 dark:hover:bg-secondary/20 hover:text-secondary"> Visa famille / visite </a>
					</div>
					<a href="{{ route('front.visa.preparer') }}" class="block px-3 py-3 rounded-lg text-sm text-gray-800 dark:text-gray-100 hover:bg-gray-100 dark:hover:bg-gray-800"> Préparer mon dossier </a>
					<a href="{{ route('front.appointments.reservation') }}" class="block px-3 py-3 rounded-lg text-sm text-gray-800 dark:text-gray-100 hover:bg-gray-100 dark:hover:bg-gray-800"> Prendre rendez-vous </a>
					<a href="{{ route('front.applications.suivi') }}" class="block px-3 py-3 rounded-lg text-sm text-gray-800 dark:text-gray-100 hover:bg-gray-100 dark:hover:bg-gray-800"> Suivre ma demande </a>
					<a href="{{ route('front.centres') }}" class="block px-3 py-3 rounded-lg text-sm text-gray-800 dark:text-gray-100 hover:bg-gray-100 dark:hover:bg-gray-800"> Centres partenaires </a>
					<a href="{{ route('front.aide') }}" class="block px-3 py-3 rounded-lg text-sm text-gray-800 dark:text-gray-100 hover:bg-gray-100 dark:hover:bg-gray-800"> Aide &amp; FAQ </a>
					<a href="{{ auth()->check() ? route('user.dashboard') : route('account.show') }}" class="block px-3 py-3 rounded-lg text-sm bg-secondary text-white"> Mon espace </a>
					<div class="pt-3 mt-3 border-t border-gray-200 dark:border-gray-800">
						@if (auth()->check())
							<div class="text-xs text-gray-500 dark:text-gray-300 px-3 mb-2">Connecté : {{ auth()->user()->name }}</div>
							<a href="{{ route('user.dashboard') }}" class="block px-3 py-3 rounded-lg bg-primary text-white text-sm">Aller au dashboard</a>
							<form method="POST" action="{{ route('logout') }}" class="mt-2">
								@csrf
								<button class="w-full text-left px-3 py-3 rounded-lg border border-gray-200 dark:border-gray-800 hover:bg-gray-100 dark:hover:bg-gray-800 text-sm"> Se déconnecter </button>
							</form>
						@else
							<a href="{{ route('account.show') }}" class="block px-3 py-3 rounded-lg bg-primary text-white text-sm">Se connecter</a>
							<a href="{{ route('account.show') }}" class="block px-3 py-3 rounded-lg border border-gray-200 dark:border-gray-800 hover:bg-gray-100 dark:hover:bg-gray-800 text-sm mt-2"> Créer un compte </a>
						@endif
					</div>
				</div>
			</div>
        </div>

        {{-- Mobile menu overlay --}}
        <div id="mobileMenuOverlay" class="hidden fixed inset-0 z-40 bg-black/40" onclick="closeMobileMenu()" aria-hidden="true"></div>

        {{-- Mobile menu panel --}}
        <div id="mobileMenuPanel"
             class="hidden fixed top-0 right-0 z-50 h-full w-[85%] max-w-sm bg-white dark:bg-gray-900 border-l border-gray-200 dark:border-gray-800 shadow-2xl">
            <div class="p-4 flex items-center justify-between border-b border-gray-200 dark:border-gray-800">
                <div class="font-bold text-primary dark:text-secondary">Menu</div>
                <button type="button" class="px-3 py-2 rounded-lg hover:bg-gray-100 dark:hover:bg-gray-800"
                        onclick="closeMobileMenu()" aria-label="Fermer le menu">✕</button>
            </div>

            <div class="p-3 space-y-1">
                @foreach ($menu as $item)
                    <a href="{{ $item['url'] }}"
                       class="block px-3 py-3 rounded-lg text-sm
                              {{ ($item['is_cta'] ?? false) ? 'bg-secondary text-white' : 'text-gray-800 dark:text-gray-100 hover:bg-gray-100 dark:hover:bg-gray-800' }}">
                        {{ $item['label'] }}
                    </a>

                    @if (!empty($item['children']))
                        <div class="ml-3 border-l border-gray-200 dark:border-gray-800 pl-3 pb-2">
                            @foreach ($item['children'] as $child)
                                <a href="{{ $child['url'] }}"
                                   class="block px-3 py-2 rounded-lg text-sm text-gray-700 dark:text-gray-200 hover:bg-secondary/10 dark:hover:bg-secondary/20 hover:text-secondary">
                                    {{ $child['label'] }}
                                </a>
                            @endforeach
                        </div>
                    @endif
                @endforeach

                {{-- Auth quick actions --}}
                <div class="pt-3 mt-3 border-t border-gray-200 dark:border-gray-800">
                    @auth
                        <div class="text-xs text-gray-500 dark:text-gray-300 px-3 mb-2">Connecté : {{ auth()->user()->name }}</div>
                        <a href="{{ $spaceUrl }}" class="block px-3 py-3 rounded-lg bg-primary text-white text-sm">Aller au dashboard</a>
                        <form method="POST" action="{{ url('/logout') }}" class="mt-2">
                            @csrf
                            <button class="w-full text-left px-3 py-3 rounded-lg border border-gray-200 dark:border-gray-800 hover:bg-gray-100 dark:hover:bg-gray-800 text-sm">
                                Se déconnecter
                            </button>
                        </form>
                    @else
                        <a href="{{ url('/login') }}" class="block px-3 py-3 rounded-lg bg-primary text-white text-sm">Se connecter</a>
                        <a href="{{ url('/register') }}" class="block px-3 py-3 rounded-lg border border-gray-200 dark:border-gray-800 hover:bg-gray-100 dark:hover:bg-gray-800 text-sm mt-2">
                            Créer un compte
                        </a>
                    @endauth
                </div>
            </div>
        </div>
    </header>

    {{-- HERO GLOBAL (si la page ne définit pas @section('hero'), on montre un hero par défaut) --}}
	<section class="border-b border-primary/10 bg-gradient-to-r from-indigo-700 via-indigo-600 to-blue-500 text-white">
		<div class="max-w-7xl mx-auto px-4 py-10">
			@hasSection('hero')
				@yield('hero')
			@else
				<div class="py-2">
					<div class="inline-flex items-center gap-2 text-xs bg-white/10 border border-white/15 rounded-full px-3 py-1">
						<span class="h-2 w-2 rounded-full bg-secondary shadow-glow"></span>
						<span>VizaFlow • Portail de gestion des visas</span>
					</div>

					<h1 class="mt-4 text-3xl md:text-4xl font-extrabold tracking-tight">
						@yield('page_title', 'VizaFlow')
					</h1>

					<p class="mt-3 text-base md:text-lg text-white/90 max-w-3xl">
						@yield('page_subtitle', 'Créez, préparez et suivez vos démarches de visa en toute sérénité.')
					</p>

					<div class="mt-6 flex flex-wrap gap-3">
						<a href="{{ route('front.visa.demande') }}"
						   class="inline-flex items-center justify-center rounded-lg bg-white text-indigo-700 font-semibold px-5 py-3 shadow hover:opacity-95">
							Commencer ma demande
						</a>
						<a href="{{ route('front.applications.suivi') }}"
						   class="inline-flex items-center justify-center rounded-lg border border-white/70 text-white font-semibold px-5 py-3 hover:bg-white/10">
							Suivre ma demande
						</a>
					</div>
				</div>
			@endif
		</div>
	</section>

    {{-- CONTENU --}}
    <main class="flex-1">
        <div class="max-w-7xl mx-auto px-4 py-8">

            {{-- Flash status --}}
            @if (session('status'))
                <div class="mb-4 rounded-xl border border-emerald-300 bg-emerald-50 text-emerald-800 px-4 py-3 text-sm shadow-sm">
                    {{ session('status') }}
                </div>
            @endif

            @if ($errors->any())
                <div class="mb-4 rounded-xl border border-red-300 bg-red-50 text-red-800 px-4 py-3 text-sm shadow-sm">
                    <p class="font-semibold mb-1">Merci de corriger les erreurs suivantes :</p>
                    <ul class="list-disc list-inside space-y-0.5">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif
			
            <main class="flex-1">
				<div class="max-w-7xl mx-auto px-4 py-10">
					{{-- flash + errors ici --}}

					<div class="grid lg:grid-cols-12 gap-6">
						{{-- Contenu principal --}}
						<div class="lg:col-span-8">
							<div class="bg-white dark:bg-gray-900/60 border border-gray-200 dark:border-gray-800 rounded-2xl shadow-sm p-6">
								@yield('content')
							</div>
						</div>

						{{-- Sidebar (wow + CTA) --}}
						<aside class="lg:col-span-4 space-y-4">
							<div class="bg-gradient-to-br from-secondary/15 to-primary/10 border border-gray-200 dark:border-gray-800 rounded-2xl p-5">
								<div class="font-semibold text-gray-900 dark:text-gray-100">Besoin d’un coup de main ?</div>
								<p class="mt-1 text-sm text-gray-600 dark:text-gray-300">
									Consultez la check-list ou suivez votre demande en un clic.
								</p>
								<div class="mt-4 flex flex-col gap-2">
									<a href="{{ route('front.visa.preparer') }}" class="px-4 py-2 rounded-lg bg-secondary text-white text-sm font-semibold hover:bg-secondary/90">
										Voir la check-list
									</a>
									<a href="{{ route('front.applications.suivi') }}" class="px-4 py-2 rounded-lg border border-gray-200 dark:border-gray-800 text-sm font-semibold hover:bg-gray-50 dark:hover:bg-gray-800">
										Suivre mon dossier
									</a>
								</div>
							</div>

							<div class="bg-white dark:bg-gray-900/60 border border-gray-200 dark:border-gray-800 rounded-2xl p-5">
								<div class="font-semibold">Centres partenaires</div>
								<p class="mt-1 text-sm text-gray-600 dark:text-gray-300">Trouvez le centre le plus proche.</p>
								<a href="{{ route('front.centres') }}" class="mt-3 inline-block text-sm font-semibold text-indigo-600 hover:text-secondary">
									Voir la liste →
								</a>
							</div>
						</aside>
					</div>
				</div>
			</main>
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
                <a href="{{ route('contact.show') }}" class="hover:text-secondary transition">Contact</a>
                <span class="mx-2 opacity-50">•</span>
                <a href="{{ url('/mentions-legales') }}" class="hover:text-secondary transition">Mentions légales</a>
            </div>
        </div>
    </footer>
</div>

{{-- Scripts --}}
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

    function openMobileMenu() {
        document.getElementById('mobileMenuOverlay').classList.remove('hidden');
        document.getElementById('mobileMenuPanel').classList.remove('hidden');
        document.body.classList.add('overflow-hidden');
    }

    function closeMobileMenu() {
        document.getElementById('mobileMenuOverlay').classList.add('hidden');
        document.getElementById('mobileMenuPanel').classList.add('hidden');
        document.body.classList.remove('overflow-hidden');
    }
</script>

@stack('scripts')
</body>
</html>
