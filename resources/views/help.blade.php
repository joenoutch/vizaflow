{{-- resources/views/help.blade.php --}}
@extends('frontend')

@section('title', 'Aide & FAQ – VizaFlow')

@section('page_title')
    Aide & FAQ
@endsection

@section('page_subtitle')
    Réponses rapides, guides essentiels et assistance humaine si besoin — tout au même endroit.
@endsection

@section('content')
<div class="grid lg:grid-cols-12 gap-6">

    {{-- CONTENU PRINCIPAL --}}
    <div class="lg:col-span-8 space-y-6">

        {{-- Barre de recherche FAQ --}}
        <div class="bg-white dark:bg-gray-900/60 border border-gray-200 dark:border-gray-800 rounded-2xl shadow-sm p-6">
            <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
                <div>
                    <h2 class="text-xl font-extrabold text-gray-900 dark:text-gray-100">
                        Trouver une réponse en 10 secondes
                    </h2>
                    <p class="mt-1 text-sm text-gray-600 dark:text-gray-300">
                        Tape un mot-clé (ex: “passeport”, “rendez-vous”, “paiement”, “documents”).
                    </p>
                </div>

                <div class="w-full md:w-80">
                    <input id="faqSearch"
                           type="text"
                           placeholder="Rechercher dans l’aide…"
                           class="w-full rounded-xl border border-gray-200 dark:border-gray-800 bg-gray-50 dark:bg-gray-900 px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-secondary/60">
                </div>
            </div>
        </div>

        {{-- Guides express --}}
        <div class="grid md:grid-cols-2 gap-6">
            <div class="bg-gradient-to-br from-secondary/15 to-primary/10 border border-gray-200 dark:border-gray-800 rounded-2xl p-6">
                <div class="flex items-start gap-3">
                    <div class="h-10 w-10 rounded-xl bg-secondary/20 flex items-center justify-center">✅</div>
                    <div>
                        <h3 class="font-extrabold text-gray-900 dark:text-gray-100">Check-list intelligente</h3>
                        <p class="mt-1 text-sm text-gray-600 dark:text-gray-300">
                            VizaFlow adapte les pièces à fournir selon le pays et le type de visa.
                        </p>
                        <a href="{{ route('front.visa.preparer') }}"
                           class="mt-3 inline-flex items-center gap-2 text-sm font-semibold text-indigo-700 dark:text-secondary hover:opacity-90">
                            Voir “Préparer mon dossier” →
                        </a>
                    </div>
                </div>
            </div>

            <div class="bg-gradient-to-br from-primary/15 to-secondary/10 border border-gray-200 dark:border-gray-800 rounded-2xl p-6">
                <div class="flex items-start gap-3">
                    <div class="h-10 w-10 rounded-xl bg-primary/20 flex items-center justify-center">🗓️</div>
                    <div>
                        <h3 class="font-extrabold text-gray-900 dark:text-gray-100">Rendez-vous en 1 minute</h3>
                        <p class="mt-1 text-sm text-gray-600 dark:text-gray-300">
                            Choisis ton centre, ta date, et reçois la confirmation.
                        </p>
                        <a href="{{ route('front.appointments.reservation') }}"
                           class="mt-3 inline-flex items-center gap-2 text-sm font-semibold text-indigo-700 dark:text-secondary hover:opacity-90">
                            Prendre rendez-vous →
                        </a>
                    </div>
                </div>
            </div>
        </div>

        {{-- FAQ (accordéon) --}}
        <div class="bg-white dark:bg-gray-900/60 border border-gray-200 dark:border-gray-800 rounded-2xl shadow-sm p-6">
            <h2 class="text-xl font-extrabold text-gray-900 dark:text-gray-100">Questions fréquentes</h2>
            <p class="mt-1 text-sm text-gray-600 dark:text-gray-300">
                Clique sur une question pour afficher la réponse.
            </p>

            <div class="mt-6 space-y-3" id="faqList">

                @php
                    $faqs = [
                        [
                            'q' => "Quels documents sont généralement obligatoires ?",
                            'a' => "Passeport valide, photos conformes, justificatifs financiers, réservation/hébergement, assurance voyage selon le pays. VizaFlow te donne la liste exacte selon ton visa."
                        ],
                        [
                            'q' => "Pourquoi ma page “Type de visa” affiche 404 ?",
                            'a' => "Soit la route n’existe pas, soit la section CMS (slug) n’existe pas en base. Avec la nouvelle config, tes slugs doivent être: court-sejour, long-sejour, famille."
                        ],
                        [
                            'q' => "Comment suivre l’évolution de mon dossier ?",
                            'a' => "Va dans “Suivre ma demande”. Tu verras l’état, les pièces manquantes, et les prochaines étapes."
                        ],
                        [
                            'q' => "Quels paiements seront disponibles ?",
                            'a' => "Tu as choisi CamPay (Mobile Money). On mettra une architecture propre: Intent de paiement, transaction, callback, webhook signé, et état de paiement synchronisé."
                        ],
                        [
                            'q' => "Est-ce que VizaFlow remplace l’ambassade ?",
                            'a' => "Non. VizaFlow t’aide à préparer et suivre ton dossier. La décision finale reste l’autorité consulaire."
                        ],
                    ];
                @endphp

                @foreach($faqs as $index => $item)
                    <div class="faq-item border border-gray-200 dark:border-gray-800 rounded-xl overflow-hidden">
                        <button type="button"
                                class="w-full px-4 py-4 flex items-center justify-between text-left hover:bg-gray-50 dark:hover:bg-gray-800 transition"
                                onclick="toggleFaq({{ $index }})">
                            <span class="font-semibold text-gray-900 dark:text-gray-100 faq-q">
                                {{ $item['q'] }}
                            </span>
                            <span class="text-gray-500">▾</span>
                        </button>
                        <div id="faq-{{ $index }}" class="hidden px-4 pb-4 text-sm text-gray-600 dark:text-gray-300 faq-a">
                            {{ $item['a'] }}
                        </div>
                    </div>
                @endforeach

            </div>
        </div>

        {{-- CTA bas de page --}}
        <div class="bg-gradient-to-r from-indigo-700 via-indigo-600 to-blue-500 text-white rounded-2xl p-6 shadow-sm">
            <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
                <div>
                    <div class="inline-flex items-center gap-2 text-xs bg-white/10 border border-white/15 rounded-full px-3 py-1">
                        <span class="h-2 w-2 rounded-full bg-secondary shadow-glow"></span>
                        <span>Support VizaFlow</span>
                    </div>
                    <h3 class="mt-3 text-2xl font-extrabold">Besoin d’une assistance personnalisée ?</h3>
                    <p class="mt-2 text-white/90 text-sm">
                        Commence une demande ou contacte l’équipe si tu bloques à une étape.
                    </p>
                </div>
                <div class="flex flex-wrap gap-3">
                    <a href="{{ route('front.visa.demande') }}"
                       class="inline-flex items-center justify-center rounded-lg bg-white text-indigo-700 font-semibold px-5 py-3 shadow hover:opacity-95">
                        Commencer ma demande
                    </a>
                    <a href="{{ route('front.contact') }}"
                       class="inline-flex items-center justify-center rounded-lg border border-white/70 text-white font-semibold px-5 py-3 hover:bg-white/10">
                        Nous contacter
                    </a>
                </div>
            </div>
        </div>

    </div>

    {{-- SIDEBAR --}}
    <aside class="lg:col-span-4 space-y-4">

        <div class="bg-gradient-to-br from-secondary/15 to-primary/10 border border-gray-200 dark:border-gray-800 rounded-2xl p-5">
            <div class="font-semibold text-gray-900 dark:text-gray-100">Liens rapides</div>
            <p class="mt-1 text-sm text-gray-600 dark:text-gray-300">Accède aux actions les plus utiles.</p>

            <div class="mt-4 flex flex-col gap-2">
                <a href="{{ route('front.visa.preparer') }}"
                   class="px-4 py-2 rounded-lg bg-secondary text-white text-sm font-semibold hover:bg-secondary/90">
                    Voir la check-list
                </a>
                <a href="{{ route('front.applications.suivi') }}"
                   class="px-4 py-2 rounded-lg border border-gray-200 dark:border-gray-800 text-sm font-semibold hover:bg-gray-50 dark:hover:bg-gray-800">
                    Suivre mon dossier
                </a>

                <a href="{{ route('front.centres') }}"
                   class="px-4 py-2 rounded-lg border border-gray-200 dark:border-gray-800 text-sm font-semibold hover:bg-gray-50 dark:hover:bg-gray-800">
                    Centres partenaires
                </a>
            </div>
        </div>

        <div class="bg-white dark:bg-gray-900/60 border border-gray-200 dark:border-gray-800 rounded-2xl p-5">
            <div class="font-semibold">Conseil important</div>
            <p class="mt-2 text-sm text-gray-600 dark:text-gray-300">
                Un dossier incomplet est la cause #1 des retards. Avant dépôt, vérifie:
            </p>
            <ul class="mt-3 text-sm text-gray-700 dark:text-gray-200 list-disc pl-5 space-y-1">
                <li>Validité du passeport</li>
                <li>Photos conformes</li>
                <li>Justificatifs lisibles</li>
                <li>Dates cohérentes (voyage / séjour)</li>
            </ul>
        </div>

    </aside>
</div>

<script>
    function toggleFaq(i) {
        const el = document.getElementById('faq-' + i);
        if (!el) return;
        el.classList.toggle('hidden');
    }

    // Recherche simple dans la FAQ (front)
    const search = document.getElementById('faqSearch');
    const list = document.getElementById('faqList');

    if (search && list) {
        search.addEventListener('input', function () {
            const q = (this.value || '').toLowerCase().trim();
            const items = list.querySelectorAll('.faq-item');

            items.forEach(item => {
                const question = (item.querySelector('.faq-q')?.innerText || '').toLowerCase();
                const answer   = (item.querySelector('.faq-a')?.innerText || '').toLowerCase();
                const match = !q || question.includes(q) || answer.includes(q);
                item.classList.toggle('hidden', !match);
            });
        });
    }
</script>
@endsection