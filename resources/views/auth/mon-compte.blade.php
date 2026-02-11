{{-- resources/views/auth/mon-compte.blade.php --}}
@extends('frontend')

@section('title', 'Mon compte – VizaFlow')

@section('hero')
<div class="flex flex-col md:flex-row items-center justify-between gap-6">
    <div>
        <h1 class="text-3xl md:text-4xl font-extrabold leading-tight">
            Mon compte VizaFlow
        </h1>
        <p class="mt-2 text-white/90 max-w-2xl">
            Connectez-vous pour accéder à votre espace, remplir vos formulaires et suivre l’avancement de vos demandes — comme sur TLScontact, mais en plus fluide.
        </p>

        <div class="mt-4 flex flex-wrap gap-2 text-xs">
            <span class="px-3 py-1 rounded-full bg-white/15 border border-white/20">🔒 Espace sécurisé</span>
            <span class="px-3 py-1 rounded-full bg-white/15 border border-white/20">⚡ Suivi en temps réel</span>
            <span class="px-3 py-1 rounded-full bg-white/15 border border-white/20">📄 Checklist intelligente</span>
        </div>
    </div>

    <div class="w-full md:w-[360px]">
        <div class="rounded-2xl bg-white/10 border border-white/20 p-4 backdrop-blur">
            <p class="text-sm font-semibold">Astuce</p>
            <p class="text-sm text-white/90 mt-1">
                Utilisez la même adresse e-mail que celle donnée lors de la prise de rendez-vous pour retrouver automatiquement vos dossiers.
            </p>
        </div>
    </div>
</div>
@endsection

@section('content')
@php
    // Si tu veux pré-sélectionner l’onglet via ?tab=register
    $tab = request('tab', 'login');
@endphp

<div class="grid lg:grid-cols-12 gap-8">
    {{-- Col gauche : “parcours” --}}
    <aside class="lg:col-span-5">
        <div class="rounded-2xl bg-white dark:bg-gray-900 border border-gray-200 dark:border-gray-800 shadow-sm overflow-hidden">
            <div class="p-6 border-b border-gray-200 dark:border-gray-800 bg-gradient-to-br from-indigo-50 to-white dark:from-gray-900 dark:to-gray-900">
                <h2 class="text-lg font-bold text-primary dark:text-secondary">Votre parcours en 4 étapes</h2>
                <p class="text-sm text-gray-600 dark:text-gray-300 mt-1">
                    Créez votre compte une seule fois, puis gérez tout depuis votre espace.
                </p>
            </div>

            <div class="p-6 space-y-4">
                @php
                    $steps = [
                        ['n' => 1, 't' => 'Créer / se connecter', 'd' => 'Accès au tableau de bord usager.'],
                        ['n' => 2, 't' => 'Remplir la demande', 'd' => 'Informations + documents requis.'],
                        ['n' => 3, 't' => 'Préparer & soumettre', 'd' => 'Checklist + contrôle de conformité.'],
                        ['n' => 4, 't' => 'Suivre la progression', 'd' => 'Statuts et notifications.'],
                    ];
                @endphp

                @foreach($steps as $s)
                    <div class="flex gap-3">
                        <div class="h-9 w-9 rounded-xl bg-primary text-white flex items-center justify-center font-bold shadow-sm">
                            {{ $s['n'] }}
                        </div>
                        <div>
                            <p class="font-semibold">{{ $s['t'] }}</p>
                            <p class="text-sm text-gray-600 dark:text-gray-300">{{ $s['d'] }}</p>
                        </div>
                    </div>
                @endforeach

                <div class="mt-6 rounded-xl bg-emerald-50 dark:bg-emerald-900/20 border border-emerald-200 dark:border-emerald-800 p-4">
                    <p class="text-sm font-semibold text-emerald-800 dark:text-emerald-200">✅ Pourquoi un compte ?</p>
                    <ul class="mt-2 text-sm text-emerald-800/90 dark:text-emerald-200/90 list-disc list-inside space-y-1">
                        <li>Historique de toutes vos demandes</li>
                        <li>Suivi des pièces manquantes</li>
                        <li>Traçabilité et notifications</li>
                    </ul>
                </div>
            </div>
        </div>
    </aside>

    {{-- Col droite : Auth card --}}
    <section class="lg:col-span-7">
        <div class="rounded-2xl bg-white dark:bg-gray-900 border border-gray-200 dark:border-gray-800 shadow-sm overflow-hidden">
            <div class="p-6 border-b border-gray-200 dark:border-gray-800">
                <div class="flex items-center justify-between gap-3">
                    <div>
                        <h2 class="text-xl font-extrabold">Accès à votre espace</h2>
                        <p class="text-sm text-gray-600 dark:text-gray-300 mt-1">
                            Connexion ou création de compte en moins d’une minute.
                        </p>
                    </div>
                    <div class="hidden sm:flex items-center gap-2 text-xs">
                        <span class="px-2.5 py-1 rounded-full bg-gray-100 dark:bg-gray-800 border border-gray-200 dark:border-gray-700">TLS-like UI ✅</span>
                        <span class="px-2.5 py-1 rounded-full bg-gray-100 dark:bg-gray-800 border border-gray-200 dark:border-gray-700">Mobile First 📱</span>
                    </div>
                </div>

                {{-- Onglets --}}
                <div class="mt-5 flex gap-2 bg-gray-100 dark:bg-gray-800 p-1.5 rounded-xl w-full sm:w-[360px]">
                    <a href="{{ url('/mon-compte?tab=login') }}"
                       class="flex-1 text-center text-sm font-semibold px-3 py-2 rounded-lg transition
                        {{ $tab === 'login' ? 'bg-white dark:bg-gray-900 shadow-sm' : 'text-gray-600 dark:text-gray-300 hover:text-gray-900 dark:hover:text-white' }}">
                        Connexion
                    </a>
                    <a href="{{ url('/mon-compte?tab=register') }}"
                       class="flex-1 text-center text-sm font-semibold px-3 py-2 rounded-lg transition
                        {{ $tab === 'register' ? 'bg-white dark:bg-gray-900 shadow-sm' : 'text-gray-600 dark:text-gray-300 hover:text-gray-900 dark:hover:text-white' }}">
                        Inscription
                    </a>
                </div>
            </div>

            <div class="p-6">
                @if($tab === 'register')
                    {{-- INSCRIPTION --}}
                    <form method="POST" action="{{ route('auth.register') }}" class="space-y-4">
                        @csrf

                        <div>
                            <label class="text-sm font-semibold">Nom complet</label>
                            <input name="name" value="{{ old('name') }}"
                                   class="mt-1 w-full rounded-xl border-gray-300 dark:border-gray-700 dark:bg-gray-950 focus:ring-2 focus:ring-secondary/40 focus:border-secondary"
                                   placeholder="Ex: Joel Noutch" required>
                        </div>

                        <div>
                            <label class="text-sm font-semibold">Adresse e-mail</label>
                            <input type="email" name="email" value="{{ old('email') }}"
                                   class="mt-1 w-full rounded-xl border-gray-300 dark:border-gray-700 dark:bg-gray-950 focus:ring-2 focus:ring-secondary/40 focus:border-secondary"
                                   placeholder="ex: vous@gmail.com" required>
                        </div>

                        <div class="grid sm:grid-cols-2 gap-3">
                            <div>
                                <label class="text-sm font-semibold">Mot de passe</label>
                                <input type="password" name="password"
                                       class="mt-1 w-full rounded-xl border-gray-300 dark:border-gray-700 dark:bg-gray-950 focus:ring-2 focus:ring-secondary/40 focus:border-secondary"
                                       placeholder="••••••••" required>
                                <p class="text-xs text-gray-500 dark:text-gray-400 mt-1">8 caractères minimum.</p>
                            </div>

                            <div>
                                <label class="text-sm font-semibold">Confirmation</label>
                                <input type="password" name="password_confirmation"
                                       class="mt-1 w-full rounded-xl border-gray-300 dark:border-gray-700 dark:bg-gray-950 focus:ring-2 focus:ring-secondary/40 focus:border-secondary"
                                       placeholder="••••••••" required>
                            </div>
                        </div>

                        <button type="submit"
                                class="w-full rounded-xl bg-secondary text-white font-bold py-3 shadow-glow hover:opacity-95 transition">
                            Créer mon compte
                        </button>

                        <p class="text-xs text-gray-500 dark:text-gray-400 text-center">
                            En créant un compte, vous acceptez les conditions d’utilisation de VizaFlow.
                        </p>
                    </form>
                @else
                    {{-- CONNEXION --}}
                    <form method="POST" action="{{ route('account.login') }}" class="space-y-4">
                        @csrf

                        <div>
                            <label class="text-sm font-semibold">Adresse e-mail</label>
                            <input type="email" name="email" value="{{ old('email') }}"
                                   class="mt-1 w-full rounded-xl border-gray-300 dark:border-gray-700 dark:bg-gray-950 focus:ring-2 focus:ring-secondary/40 focus:border-secondary"
                                   placeholder="ex: vous@gmail.com" required>
                        </div>

                        <div>
                            <label class="text-sm font-semibold">Mot de passe</label>
                            <input type="password" name="password"
                                   class="mt-1 w-full rounded-xl border-gray-300 dark:border-gray-700 dark:bg-gray-950 focus:ring-2 focus:ring-secondary/40 focus:border-secondary"
                                   placeholder="••••••••" required>
                        </div>

                        <div class="flex items-center justify-between">
                            <label class="inline-flex items-center gap-2 text-sm text-gray-600 dark:text-gray-300">
                                <input type="checkbox" name="remember" class="rounded border-gray-300 dark:border-gray-700">
                                Se souvenir de moi
                            </label>
                            <span class="text-xs text-gray-500 dark:text-gray-400">
                                (reset mdp : à ajouter)
                            </span>
                        </div>

                        <button type="submit"
                                class="w-full rounded-xl bg-primary text-white font-bold py-3 hover:opacity-95 transition shadow-sm">
                            Se connecter
                        </button>

                        <div class="rounded-xl border border-gray-200 dark:border-gray-800 bg-gray-50 dark:bg-gray-950 p-4 text-sm">
                            <p class="font-semibold">Vous n’avez pas encore de compte ?</p>
                            <p class="text-gray-600 dark:text-gray-300 mt-1">
                                Cliquez sur <a class="text-secondary font-semibold hover:underline" href="{{ url('/mon-compte?tab=register') }}">Inscription</a>
                                pour créer votre espace et suivre vos dossiers.
                            </p>
                        </div>
                    </form>
                @endif
            </div>
        </div>
    </section>
</div>
@endsection
