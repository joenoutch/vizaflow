{{-- resources/views/contact.blade.php --}}
@extends('frontend')

@section('title', 'Contact – VizaFlow')

@section('content')
    <div class="bg-gradient-to-b from-indigo-50 via-slate-50 to-white py-12">
        <div class="max-w-6xl mx-auto px-4 space-y-10">

            {{-- Fil d’ariane --}}
            <nav class="text-xs text-gray-500 flex items-center gap-2">
                <a href="{{ route('front.home') }}" class="hover:text-indigo-600">Accueil</a>
                <span>/</span>
                <span class="font-semibold text-gray-700">Contact</span>
            </nav>

            {{-- Titre + intro --}}
            <section class="grid md:grid-cols-2 gap-8 items-start">
                <div class="space-y-4">
                    <span class="inline-flex items-center gap-2 rounded-full bg-indigo-100 text-indigo-700 px-3 py-1 text-xs font-semibold">
                        <span class="h-2 w-2 rounded-full bg-emerald-500 animate-pulse"></span>
                        Assistance VizaFlow
                    </span>

                    <h1 class="text-3xl md:text-4xl font-extrabold text-gray-900 leading-tight">
                        Une question sur votre demande de visa&nbsp;?
                        <span class="block text-indigo-600">L’équipe VizaFlow est là pour vous.</span>
                    </h1>

                    <p class="text-sm md:text-base text-gray-600 max-w-xl">
                        Utilisez ce formulaire pour nous écrire à propos de votre dossier, d’une difficulté
                        sur la plateforme ou d’une demande d’information générale.  
                        Nous vous répondrons dans les meilleurs délais.
                    </p>

                    {{-- Points forts --}}
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-xs md:text-sm">
                        <div class="flex items-start gap-3">
                            <div class="h-8 w-8 rounded-full bg-emerald-100 flex items-center justify-center text-emerald-600 text-lg">
                                ✓
                            </div>
                            <div>
                                <p class="font-semibold text-gray-800">Suivi centralisé</p>
                                <p class="text-gray-600">Mentionnez votre numéro de dossier VizaFlow pour un traitement rapide.</p>
                            </div>
                        </div>
                        <div class="flex items-start gap-3">
                            <div class="h-8 w-8 rounded-full bg-amber-100 flex items-center justify-center text-amber-500 text-lg">
                                ⚠
                            </div>
                            <div>
                                <p class="font-semibold text-gray-800">Pas une ambassade</p>
                                <p class="text-gray-600">Les décisions restent du ressort exclusif des autorités consulaires.</p>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Carte infos de contact --}}
                <div class="bg-white rounded-2xl shadow-lg border border-indigo-50 p-6 md:p-7 space-y-5">
                    <h2 class="text-lg font-bold text-gray-900 mb-1">Coordonnées support</h2>
                    <p class="text-sm text-gray-600">
                        Pour toute question urgente, vous pouvez également nous joindre via les canaux suivants.
                    </p>

                    <div class="space-y-3 text-sm">
                        <div class="flex items-start gap-3">
                            <span class="h-8 w-8 rounded-full bg-indigo-100 flex items-center justify-center text-indigo-700">✉</span>
                            <div>
                                <p class="font-semibold text-gray-800">Support e-mail</p>
                                <p class="text-gray-600">support@vizaflow.com</p>
                            </div>
                        </div>
                        <div class="flex items-start gap-3">
                            <span class="h-8 w-8 rounded-full bg-emerald-100 flex items-center justify-center text-emerald-700">☎</span>
                            <div>
                                <p class="font-semibold text-gray-800">Assistance téléphonique</p>
                                <p class="text-gray-600">Du lundi au vendredi, 9h–17h (heure de Yaoundé).</p>
                            </div>
                        </div>
                        <div class="flex items-start gap-3">
                            <span class="h-8 w-8 rounded-full bg-amber-100 flex items-center justify-center text-amber-600">ⓘ</span>
                            <div>
                                <p class="font-semibold text-gray-800">Dossiers en cours</p>
                                <p class="text-gray-600">
                                    Pour une question liée à un dossier, pensez à indiquer l’<strong>ID dossier VizaFlow</strong>.
                                </p>
                            </div>
                        </div>
                    </div>

                    <div class="rounded-xl border border-indigo-100 bg-indigo-50/70 px-4 py-3 text-xs text-indigo-900">
                        <p class="font-semibold mb-1">Important</p>
                        <p>
                            VizaFlow est un portail d’accompagnement opéré par
                            <span class="font-semibold">EMYO Facilitator</span>.  
                            Nous ne pouvons pas accélérer ni modifier une décision officielle de l’ambassade.
                        </p>
                    </div>
                </div>
            </section>

            {{-- Message de succès --}}
            @if (session('success'))
                <div class="rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800 flex items-start gap-3 shadow-sm">
                    <span class="mt-0.5 text-lg">✅</span>
                    <div>
                        <p class="font-semibold">Message envoyé</p>
                        <p>{{ session('success') }}</p>
                    </div>
                </div>
            @endif

            {{-- Formulaire de contact --}}
            <section class="bg-white rounded-2xl shadow-xl border border-gray-100 p-6 md:p-8">
                <div class="flex items-center justify-between mb-6">
                    <div>
                        <h2 class="text-xl md:text-2xl font-bold text-gray-900">Envoyer un message</h2>
                        <p class="text-sm text-gray-600">
                            Remplissez ce formulaire avec des informations précises pour que nous puissions vous aider efficacement.
                        </p>
                    </div>
                    <div class="hidden md:flex items-center gap-2 text-xs bg-indigo-50 text-indigo-700 px-3 py-1 rounded-full">
                        <span class="h-2 w-2 rounded-full bg-emerald-500 animate-pulse"></span>
                        Formulaire sécurisé
                    </div>
                </div>

                {{-- Affichage des erreurs de validation --}}
                @if ($errors->any())
                    <div class="mb-5 rounded-xl border border-amber-200 bg-amber-50 px-4 py-3 text-xs text-amber-800">
                        <p class="font-semibold mb-1">Veuillez corriger les champs suivants :</p>
                        <ul class="list-disc list-inside space-y-0.5">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form
                    action="{{ route('contact.submit') }}"
                    method="POST"
                    class="grid md:grid-cols-2 gap-6"
                >
                    @csrf

                    {{-- Colonne 1 : infos demandeur --}}
                    <div class="space-y-4">
                        <div>
                            <label for="full_name" class="block text-xs font-semibold text-gray-700 mb-1 uppercase tracking-wide">
                                Nom complet
                            </label>
                            <input
                                type="text"
                                id="full_name"
                                name="full_name"
                                value="{{ old('full_name') }}"
                                required
                                class="w-full rounded-lg border border-gray-200 px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500"
                                placeholder="Ex. : Noutch Joel"
                            >
                        </div>

                        <div>
                            <label for="email" class="block text-xs font-semibold text-gray-700 mb-1 uppercase tracking-wide">
                                Adresse e-mail
                            </label>
                            <input
                                type="email"
                                id="email"
                                name="email"
                                value="{{ old('email') }}"
                                required
                                class="w-full rounded-lg border border-gray-200 px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500"
                                placeholder="vous@example.com"
                            >
                        </div>

                        <div>
                            <label for="phone" class="block text-xs font-semibold text-gray-700 mb-1 uppercase tracking-wide">
                                Téléphone (optionnel)
                            </label>
                            <input
                                type="text"
                                id="phone"
                                name="phone"
                                value="{{ old('phone') }}"
                                class="w-full rounded-lg border border-gray-200 px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500"
                                placeholder="+237 6XX XXX XXX"
                            >
                        </div>

                        <div>
                            <label for="subject" class="block text-xs font-semibold text-gray-700 mb-1 uppercase tracking-wide">
                                Sujet du message
                            </label>
                            <select
                                id="subject"
                                name="subject"
                                class="w-full rounded-lg border border-gray-200 px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 bg-white"
                            >
                                <option value="">Sélectionner un sujet…</option>
                                <option value="question-generale" @selected(old('subject') === 'question-generale')>
                                    Question générale sur VizaFlow
                                </option>
                                <option value="probleme-technique" @selected(old('subject') === 'probleme-technique')>
                                    Problème technique sur la plateforme
                                </option>
                                <option value="suivi-dossier" @selected(old('subject') === 'suivi-dossier')>
                                    Question sur le suivi de mon dossier
                                </option>
                                <option value="autre" @selected(old('subject') === 'autre')>
                                    Autre demande
                                </option>
                            </select>
                        </div>

                        <div>
                            <label for="application_reference" class="block text-xs font-semibold text-gray-700 mb-1 uppercase tracking-wide">
                                Référence dossier VizaFlow (si disponible)
                            </label>
                            <input
                                type="text"
                                id="application_reference"
                                name="application_reference"
                                value="{{ old('application_reference') }}"
                                class="w-full rounded-lg border border-gray-200 px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500"
                                placeholder="Ex. : VF-2026-000123"
                            >
                        </div>
                    </div>

                    {{-- Colonne 2 : message --}}
                    <div class="space-y-4">
                        <div class="h-full flex flex-col">
                            <label for="message" class="block text-xs font-semibold text-gray-700 mb-1 uppercase tracking-wide">
                                Votre message
                            </label>
                            <textarea
                                id="message"
                                name="message"
                                rows="10"
                                required
                                class="flex-1 rounded-lg border border-gray-200 px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 resize-none"
                                placeholder="Décrivez votre demande le plus clairement possible : type de visa, pays concerné, date de rendez-vous, etc."
                            >{{ old('message') }}</textarea>

                            <div class="mt-4 flex flex-col sm:flex-row items-start sm:items-center justify-between gap-3">
                                <p class="text-[11px] text-gray-500">
                                    En envoyant ce message, vous acceptez que VizaFlow traite vos données dans le cadre de votre demande d’assistance.
                                </p>
                                <button
                                    type="submit"
                                    class="inline-flex items-center justify-center gap-2 bg-indigo-600 text-white text-sm font-semibold px-6 py-2.5 rounded-lg shadow-md hover:bg-indigo-700 hover:shadow-lg hover:-translate-y-0.5 transition"
                                >
                                    Envoyer le message
                                    <span class="text-lg">→</span>
                                </button>
                            </div>
                        </div>
                    </div>
                </form>
            </section>

            {{-- Bloc FAQ rapide --}}
            <section class="rounded-2xl border border-gray-200 bg-gray-50 px-6 py-7 md:px-8 md:py-8">
                <div class="grid md:grid-cols-3 gap-6 text-sm">
                    <div>
                        <p class="text-xs font-semibold text-indigo-700 uppercase tracking-wide mb-1">Avant d’écrire…</p>
                        <h2 class="text-lg font-bold text-gray-900 mb-2">Avez-vous consulté la FAQ&nbsp;?</h2>
                        <p class="text-gray-600">
                            De nombreuses questions fréquentes ont déjà une réponse détaillée dans la rubrique
                            <strong>Aide &amp; FAQ</strong>.
                        </p>
                    </div>
                    <div class="md:col-span-2 grid md:grid-cols-2 gap-4">
                        <div class="rounded-xl bg-white border border-gray-200 px-4 py-3">
                            <p class="font-semibold text-gray-900 mb-1 text-sm">Délais moyens de traitement</p>
                            <p class="text-[13px] text-gray-600">
                                Les délais varient selon l’ambassade et la période de l’année. VizaFlow ne peut pas garantir un délai fixe.
                            </p>
                        </div>
                        <div class="rounded-xl bg-white border border-gray-200 px-4 py-3">
                            <p class="font-semibold text-gray-900 mb-1 text-sm">Modification du dossier</p>
                            <p class="text-[13px] text-gray-600">
                                Après dépôt en centre, toute modification dépend des règles de l’ambassade concernée.
                            </p>
                        </div>
                        <a
                            href="{{ route('front.aide') }}"
                            class="inline-flex items-center justify-center mt-1 text-sm font-semibold text-indigo-700 hover:text-indigo-900"
                        >
                            Consulter la FAQ complète
                            <span class="ml-1 text-base">→</span>
                        </a>
                    </div>
                </div>
            </section>
        </div>
    </div>
@endsection
