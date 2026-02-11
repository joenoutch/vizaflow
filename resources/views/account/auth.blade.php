@extends('frontend')

@section('title', $pageTitle ?? 'Mon espace VizaFlow')

@section('content')
    <div class="bg-gradient-to-b from-indigo-900 via-indigo-800 to-slate-950 py-12">
        <div class="max-w-5xl mx-auto px-4">
            {{-- Bandeau de bienvenue --}}
            <div class="mb-8 text-center text-indigo-100">
                <div class="inline-flex items-center gap-2 px-4 py-1 rounded-full bg-white/10 border border-emerald-400/40 shadow-glow mb-3">
                    <span class="h-2 w-2 rounded-full bg-emerald-400 animate-pulse"></span>
                    <span class="text-xs font-semibold tracking-wide uppercase">
                        Espace sécurisé VizaFlow – EMYO Facilitator
                    </span>
                </div>

                <h1 class="text-3xl md:text-4xl font-extrabold text-white leading-tight mb-2">
                    Créez et suivez vos demandes de visa
                </h1>
                <p class="text-sm md:text-base text-indigo-100/80 max-w-2xl mx-auto">
                    Votre espace VizaFlow centralise vos dossiers, vos alertes et la progression
                    de chaque demande. Un seul compte pour tous vos voyages.
                </p>
            </div>

            {{-- Messages de session --}}
            @if (session('success'))
                <div class="mb-4 rounded-xl bg-emerald-500/10 border border-emerald-400/40 text-emerald-100 px-4 py-3 text-sm flex items-start gap-3">
                    <span class="mt-0.5 text-lg">✅</span>
                    <p>{{ session('success') }}</p>
                </div>
            @endif

            {{-- Erreurs globales --}}
            @if ($errors->any())
                <div class="mb-4 rounded-xl bg-rose-500/10 border border-rose-400/40 text-rose-100 px-4 py-3 text-sm">
                    <p class="font-semibold mb-1">Certaines informations sont à corriger :</p>
                    <ul class="list-disc list-inside space-y-0.5">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="grid md:grid-cols-2 gap-6">
                {{-- Bloc inscription --}}
                <div class="bg-white rounded-2xl shadow-xl border border-indigo-100/70 p-6 md:p-7 relative overflow-hidden">
                    <div class="pointer-events-none absolute -top-16 -right-10 h-40 w-40 rounded-full bg-emerald-400/10 blur-3xl"></div>
                    <div class="pointer-events-none absolute -bottom-10 -left-10 h-32 w-32 rounded-full bg-indigo-500/10 blur-3xl"></div>

                    <h2 class="text-xl font-bold text-gray-900 mb-1 flex items-center gap-2">
                        Créer mon espace VizaFlow
                        <span class="inline-flex items-center text-[11px] font-semibold px-2 py-0.5 rounded-full bg-emerald-100 text-emerald-700">
                            Nouveau compte
                        </span>
                    </h2>
                    <p class="text-sm text-gray-600 mb-4">
                        Quelques informations suffisent pour activer votre tableau de bord et
                        démarrer vos demandes de visa.
                    </p>

                    <form method="POST" action="{{ route('account.register') }}" class="space-y-4">
                        @csrf

                        <div>
                            <label class="block text-xs font-semibold text-gray-700 mb-1">
                                Nom complet
                            </label>
                            <input
                                type="text"
                                name="name"
                                value="{{ old('name') }}"
                                required
                                class="w-full rounded-lg border border-gray-200 px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 bg-white/90"
                                placeholder="Ex. : Noutch Joel"
                            >
                        </div>

                        <div>
                            <label class="block text-xs font-semibold text-gray-700 mb-1">
                                Adresse e-mail
                            </label>
                            <input
                                type="email"
                                name="email"
                                value="{{ old('email') }}"
                                required
                                class="w-full rounded-lg border border-gray-200 px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 bg-white/90"
                                placeholder="vous@example.com"
                            >
                        </div>

                        <div>
                            <label class="block text-xs font-semibold text-gray-700 mb-1">
                                Numéro de téléphone (optionnel)
                            </label>
                            <input
                                type="text"
                                name="phone"
                                value="{{ old('phone') }}"
                                class="w-full rounded-lg border border-gray-200 px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 bg-white/90"
                                placeholder="+237 6 XX XX XX XX"
                            >
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                            <div>
                                <label class="block text-xs font-semibold text-gray-700 mb-1">
                                    Mot de passe
                                </label>
                                <input
                                    type="password"
                                    name="password"
                                    required
                                    class="w-full rounded-lg border border-gray-200 px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 bg-white/90"
                                    placeholder="●●●●●●●●"
                                >
                                <p class="mt-1 text-[11px] text-gray-500">
                                    Min. 8 caractères.
                                </p>
                            </div>

                            <div>
                                <label class="block text-xs font-semibold text-gray-700 mb-1">
                                    Confirmation du mot de passe
                                </label>
                                <input
                                    type="password"
                                    name="password_confirmation"
                                    required
                                    class="w-full rounded-lg border border-gray-200 px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 bg-white/90"
                                    placeholder="●●●●●●●●"
                                >
                            </div>
                        </div>

                        <div class="flex items-start gap-2 text-xs text-gray-600">
                            <input
                                id="accept_terms"
                                type="checkbox"
                                name="accept_terms"
                                value="1"
                                class="mt-0.5 h-4 w-4 rounded border-gray-300 text-emerald-600 focus:ring-emerald-500"
                                {{ old('accept_terms') ? 'checked' : '' }}
                            >
                            <label for="accept_terms">
                                J’accepte les <span class="font-semibold text-emerald-700">conditions d’utilisation</span>
                                et la <span class="font-semibold text-emerald-700">politique de confidentialité</span> de VizaFlow.
                            </label>
                        </div>

                        <button
                            type="submit"
                            class="w-full inline-flex items-center justify-center gap-2 rounded-lg bg-emerald-500 text-white text-sm font-semibold px-4 py-2.5 shadow-md hover:bg-emerald-600 hover:shadow-lg transition transform hover:-translate-y-0.5"
                        >
                            Activer mon espace
                            <span class="text-lg">→</span>
                        </button>

                        <p class="mt-2 text-[11px] text-gray-500">
                            Votre compte vous permet de créer plusieurs dossiers (France, Belgique, Canada…) et de suivre chaque étape en temps réel.
                        </p>
                    </form>
                </div>

                {{-- Bloc connexion --}}
                <div class="bg-slate-900/80 rounded-2xl shadow-xl border border-slate-700/70 p-6 md:p-7 text-slate-50 relative overflow-hidden">
                    <div class="pointer-events-none absolute -top-14 right-0 h-40 w-40 rounded-full bg-emerald-400/20 blur-3xl"></div>

                    <h2 class="text-xl font-bold mb-1 flex items-center gap-2">
                        Je me connecte
                        <span class="inline-flex items-center text-[11px] font-semibold px-2 py-0.5 rounded-full bg-slate-800 text-emerald-300 border border-emerald-500/40">
                            Déjà inscrit
                        </span>
                    </h2>
                    <p class="text-sm text-slate-200/80 mb-4">
                        Accédez à votre tableau de bord pour vérifier vos rendez-vous, les pièces manquantes
                        et la décision de l’ambassade.
                    </p>

                    <form method="POST" action="{{ route('account.login') }}" class="space-y-4">
                        @csrf

                        <div>
                            <label class="block text-xs font-semibold text-slate-200 mb-1">
                                Adresse e-mail
                            </label>
                            <input
                                type="email"
                                name="email"
                                value="{{ old('email') }}"
                                required
                                class="w-full rounded-lg border border-slate-600 px-3 py-2.5 text-sm bg-slate-900/70 text-slate-50 placeholder:text-slate-500 focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500"
                                placeholder="vous@example.com"
                            >
                        </div>

                        <div>
                            <label class="block text-xs font-semibold text-slate-200 mb-1">
                                Mot de passe
                            </label>
                            <input
                                type="password"
                                name="password"
                                required
                                class="w-full rounded-lg border border-slate-600 px-3 py-2.5 text-sm bg-slate-900/70 text-slate-50 placeholder:text-slate-500 focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500"
                                placeholder="●●●●●●●●"
                            >
                        </div>

                        <div class="flex items-center justify-between text-xs text-slate-300 mb-1">
                            <label class="inline-flex items-center gap-1">
                                <input
                                    type="checkbox"
                                    name="remember"
                                    value="1"
                                    class="h-4 w-4 rounded border-slate-500 bg-slate-900 text-emerald-500 focus:ring-emerald-500"
                                >
                                <span>Rester connecté sur cet appareil</span>
                            </label>

                            {{-- Si plus tard tu ajoutes un système de reset de mot de passe --}}
                            <a href="#" class="text-emerald-300 hover:text-emerald-200 underline underline-offset-2 text-[11px]">
                                Mot de passe oublié ?
                            </a>
                        </div>

                        <button
                            type="submit"
                            class="w-full inline-flex items-center justify-center gap-2 rounded-lg bg-indigo-500 text-white text-sm font-semibold px-4 py-2.5 shadow-md hover:bg-indigo-600 hover:shadow-lg transition transform hover:-translate-y-0.5"
                        >
                            Accéder à mon tableau de bord
                            <span class="text-lg">🔓</span>
                        </button>

                        <div class="mt-3 text-[11px] text-slate-300/80 space-y-1.5">
                            <p class="flex items-center gap-2">
                                <span class="h-5 w-5 rounded-full bg-emerald-500/15 flex items-center justify-center text-emerald-300 text-xs">
                                    ✓
                                </span>
                                Suivi des étapes (formulaire, rendez-vous, décision…)
                            </p>
                            <p class="flex items-center gap-2">
                                <span class="h-5 w-5 rounded-full bg-emerald-500/15 flex items-center justify-center text-emerald-300 text-xs">
                                    ✓
                                </span>
                                Alertes pour pièces manquantes et documents à jour
                            </p>
                            <p class="flex items-center gap-2">
                                <span class="h-5 w-5 rounded-full bg-emerald-500/15 flex items-center justify-center text-emerald-300 text-xs">
                                    ✓
                                </span>
                                Historique de vos demandes (France, Belgique, Canada…)
                            </p>
                        </div>
                    </form>
                </div>
            </div>

            {{-- Petit rappel en bas --}}
            <div class="mt-8 text-center text-xs text-indigo-100/70">
                VizaFlow ne remplace pas les décisions des ambassades. Les décisions restent du ressort exclusif
                des autorités consulaires. EMYO Facilitator vous aide à suivre vos démarches plus sereinement.
            </div>
        </div>
    </div>
@endsection
