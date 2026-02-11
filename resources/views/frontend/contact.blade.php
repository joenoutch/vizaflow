<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <title>{{ $currentTitle ?? 'Contact – VizaFlow' }}</title>
    <link rel="icon" type="image/png" href="{{ url('logo.jpg') }}">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    {{-- Tailwind --}}
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: '#1E3A8A',   // Bleu Nuit (autorité)
                        secondary: '#10B981', // Vert Émeraude (succès)
                        accent: '#F59E0B',    // Ambre (alertes)
                    },
                    boxShadow: {
                        'glow': '0 0 15px rgba(16, 185, 129, 0.3)', // Glow vert pour hover
                    },
                    transitionProperty: {
                        'scale-opacity': 'transform, opacity',
                    },
                },
            },
        }
    </script>
    <script>
        // Dark mode simple
        if (localStorage.theme === 'dark'
            || (!('theme' in localStorage)
                && window.matchMedia('(prefers-color-scheme: dark)').matches)) {
            document.documentElement.classList.add('dark');
        } else {
            document.documentElement.classList.remove('dark');
        }
    </script>
</head>
<body class="bg-gray-50 text-gray-900 antialiased">

<div class="min-h-screen flex flex-col">

    {{-- Header (copié de la home pour garder la cohérence visuelle) --}}
    <header class="border-b border-primary/20 bg-white/95 backdrop-blur sticky top-0 z-20 shadow-sm">
        <div class="max-w-7xl mx-auto px-4 py-4 flex items-center justify-between">
            <a href="{{ url('/') }}" class="flex items-center gap-2 transition-transform hover:scale-105 hover:shadow-glow">
                <img src="{{ url('logo.jpg') }}" alt="VizaFlow" class="h-10 w-auto rounded-full">
                <span class="font-bold text-xl text-primary">VizaFlow</span>
            </a>

            <nav class="hidden md:flex gap-6 text-sm font-medium">
                <div class="relative group">
                    <a href="{{ url('/') }}" class="text-gray-700 hover:text-secondary transition">
                        Accueil
                    </a>
                </div>

                <div class="relative group">
                    <a href="{{ url('/visa/demande') }}" class="text-gray-700 hover:text-secondary transition">
                        Demande de visa
                    </a>
                    <div class="absolute left-0 mt-2 w-48 rounded-lg bg-white border border-gray-200 shadow-lg opacity-0 scale-95 translate-y-2 group-hover:opacity-100 group-hover:scale-100 group-hover:translate-y-0 transition duration-200">
                        <a href="{{ url('/visa/types/court-sejour') }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-secondary/10 hover:text-secondary">
                            Court séjour
                        </a>
                        <a href="{{ url('/visa/types/long-sejour') }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-secondary/10 hover:text-secondary">
                            Long séjour
                        </a>
                        <a href="{{ url('/visa/types/famille') }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-secondary/10 hover:text-secondary">
                            Visa famille / visite
                        </a>
                    </div>
                </div>

                <div class="relative group">
                    <a href="{{ url('/visa/preparer') }}" class="text-gray-700 hover:text-secondary transition">
                        Préparer mon dossier
                    </a>
                </div>

                <div class="relative group">
                    <a href="{{ url('/appointments/reservation') }}" class="text-gray-700 hover:text-secondary transition">
                        Prendre rendez-vous
                    </a>
                </div>

                <div class="relative group">
                    <a href="{{ url('/applications/suivi') }}" class="text-gray-700 hover:text-secondary transition">
                        Suivre ma demande
                    </a>
                </div>

                <div class="relative group">
                    <a href="{{ url('/centres') }}" class="text-gray-700 hover:text-secondary transition">
                        Centres partenaires
                    </a>
                </div>

                <div class="relative group">
                    <a href="{{ url('/aide') }}" class="text-gray-700 hover:text-secondary transition">
                        Aide & FAQ
                    </a>
                </div>

                <div class="relative group">
                    <a href="{{ url('/contact') }}" class="text-primary font-semibold border-b-2 border-secondary">
                        Contact
                    </a>
                </div>
            </nav>
        </div>
    </header>

    {{-- Contenu principal --}}
    <main class="flex-1">
        <div class="max-w-7xl mx-auto px-4 py-10 md:py-14 space-y-10">

            {{-- Bandeau top + breadcrumb léger --}}
            <section class="rounded-2xl border border-primary/10 bg-gradient-to-r from-indigo-700 via-indigo-600 to-blue-500 text-white px-6 py-8 md:px-10 md:py-10 shadow-xl">
                <div class="flex flex-col md:flex-row items-start md:items-center justify-between gap-6">
                    <div class="space-y-3">
                        <div class="inline-flex items-center gap-2 rounded-full bg-white/10 px-3 py-1 text-xs font-medium shadow-glow">
                            <span class="h-2 w-2 rounded-full bg-emerald-400 animate-pulse"></span>
                            Support VizaFlow & EMYO Facilitator
                        </div>
                        <h1 class="text-2xl md:text-3xl font-extrabold leading-tight">
                            Une question sur votre visa&nbsp;?<br>
                            <span class="text-emerald-200">Contactez notre équipe en toute confiance.</span>
                        </h1>
                        <p class="text-sm md:text-base text-indigo-50/90 max-w-2xl">
                            Expliquez-nous votre situation (type de visa, pays, étape actuelle).
                            Nous vous répondons avec des indications claires pour utiliser VizaFlow
                            dans les meilleures conditions.
                        </p>
                    </div>
                    <div class="space-y-2 text-sm text-indigo-50/90">
                        <p class="font-semibold text-emerald-100 text-right">Horaires d’assistance</p>
                        <p class="text-right">
                            Lundi – Vendredi : 09h00 – 18h00 (heure du Cameroun)<br>
                            Délai moyen de réponse : <span class="font-semibold">24h ouvrées</span>
                        </p>
                    </div>
                </div>
            </section>

            {{-- Messages de statut / erreurs --}}
            @if (session('status'))
                <div class="rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800 shadow-sm">
                    {{ session('status') }}
                </div>
            @endif

            @if ($errors->any())
                <div class="rounded-xl border border-amber-200 bg-amber-50 px-4 py-3 text-sm text-amber-800 shadow-sm">
                    <p class="font-semibold mb-1">Merci de corriger les erreurs suivantes :</p>
                    <ul class="list-disc list-inside space-y-0.5">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            {{-- Bloc principal : Infos + Formulaire --}}
            <section class="grid md:grid-cols-2 gap-8 items-start">

                {{-- Colonne gauche : infos de contact / confiance --}}
                <div class="space-y-5">
                    <h2 class="text-xl md:text-2xl font-bold text-gray-900">
                        Comment pouvons-nous vous aider&nbsp;?
                    </h2>
                    <p class="text-sm text-gray-700">
                        Utilisez ce formulaire pour toute question liée à l’utilisation de VizaFlow,
                        à la préparation de votre dossier ou au suivi de vos demandes de visa
                        (France, Belgique, Canada, etc.).
                    </p>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-sm">
                        <div class="rounded-xl border border-gray-200 bg-white p-4 shadow-sm">
                            <p class="text-xs font-semibold text-gray-500 uppercase tracking-wide mb-1">Email support</p>
                            <p class="font-semibold text-gray-900">support@emyofacilitator.com</p>
                            <p class="text-[12px] text-gray-600 mt-1">
                                Pour les demandes détaillées, joignez votre numéro de dossier VizaFlow.
                            </p>
                        </div>
                        <div class="rounded-xl border border-gray-200 bg-white p-4 shadow-sm">
                            <p class="text-xs font-semibold text-gray-500 uppercase tracking-wide mb-1">Téléphone (support)</p>
                            <p class="font-semibold text-gray-900">+237 6XX XX XX XX</p>
                            <p class="text-[12px] text-gray-600 mt-1">
                                Ligne disponible aux heures d’ouverture indiquées ci-dessus.
                            </p>
                        </div>
                    </div>

                    <div class="rounded-2xl border border-primary/15 bg-primary/5 px-4 py-3 flex gap-3 items-start">
                        <span class="mt-0.5 text-primary text-xl">ℹ</span>
                        <p class="text-xs text-gray-800 leading-relaxed">
                            <span class="font-semibold">Important :</span> VizaFlow ne remplace pas les ambassades
                            ni les consulats. Les décisions finales (accord, refus, délais) relèvent exclusivement
                            des autorités consulaires. Notre rôle est de vous accompagner dans la préparation
                            et le suivi de vos démarches.
                        </p>
                    </div>
                </div>

                {{-- Colonne droite : formulaire --}}
                <div class="bg-white rounded-2xl border border-gray-200 shadow-lg p-6 md:p-7">
                    <h2 class="text-lg md:text-xl font-bold text-gray-900 mb-1">
                        Envoyer un message à l’équipe VizaFlow
                    </h2>
                    <p class="text-xs text-gray-600 mb-5">
                        Tous les champs marqués d’un <span class="text-red-500">*</span> sont obligatoires.
                    </p>

                    <form method="POST" action="{{ route('front.contact.submit') }}" class="space-y-4">
                        @csrf

                        <div>
                            <label for="full_name" class="block text-xs font-semibold text-gray-700 mb-1">
                                Nom complet <span class="text-red-500">*</span>
                            </label>
                            <input
                                type="text"
                                id="full_name"
                                name="full_name"
                                value="{{ old('full_name') }}"
                                class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-secondary focus:border-secondary"
                                placeholder="Ex : Noutch Joel"
                                required
                            >
                        </div>

                        <div>
                            <label for="email" class="block text-xs font-semibold text-gray-700 mb-1">
                                Adresse e-mail <span class="text-red-500">*</span>
                            </label>
                            <input
                                type="email"
                                id="email"
                                name="email"
                                value="{{ old('email') }}"
                                class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-secondary focus:border-secondary"
                                placeholder="vous@example.com"
                                required
                            >
                        </div>

                        <div>
                            <label for="subject" class="block text-xs font-semibold text-gray-700 mb-1">
                                Sujet de votre demande <span class="text-red-500">*</span>
                            </label>
                            <input
                                type="text"
                                id="subject"
                                name="subject"
                                value="{{ old('subject') }}"
                                class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-secondary focus:border-secondary"
                                placeholder="Ex : Question sur le visa court séjour pour la Belgique"
                                required
                            >
                        </div>

                        <div>
                            <label for="message" class="block text-xs font-semibold text-gray-700 mb-1">
                                Votre message détaillé <span class="text-red-500">*</span>
                            </label>
                            <textarea
                                id="message"
                                name="message"
                                rows="5"
                                class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-secondary focus:border-secondary"
                                placeholder="Expliquez votre situation : pays concerné, type de visa, étape actuelle, n° de dossier VizaFlow si disponible…"
                                required
                            >{{ old('message') }}</textarea>
                        </div>

                        <div class="flex items-center justify-between pt-2">
                            <p class="text-[11px] text-gray-500 max-w-xs">
                                En cliquant sur “Envoyer”, vous acceptez que VizaFlow traite vos informations
                                uniquement dans le cadre de votre demande d’assistance.
                            </p>
                            <button
                                type="submit"
                                class="inline-flex items-center gap-2 bg-secondary text-white font-semibold px-5 py-2.5 rounded-lg shadow-md hover:shadow-glow hover:-translate-y-0.5 transition"
                            >
                                Envoyer le message
                                <span class="text-lg">→</span>
                            </button>
                        </div>
                    </form>
                </div>
            </section>

        </div>
    </main>

    {{-- Footer --}}
    <footer class="border-t border-gray-200 bg-white py-6">
        <div class="max-w-7xl mx-auto px-4 flex flex-col md:flex-row items-center justify-between text-sm text-gray-600">
            <p>© 2026 VizaFlow. Tous droits réservés.</p>
            <p>Produit par <span class="font-semibold text-accent">EMYO Facilitator</span>.</p>
        </div>
    </footer>

</div>

</body>
</html>