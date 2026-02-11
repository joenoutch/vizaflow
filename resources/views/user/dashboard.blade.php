@extends('frontend')

@section('title', 'Mon espace – VizaFlow')

@section('hero')
    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-6">
        <div>
            <p class="text-white/80 text-sm">Espace usager</p>
            <h1 class="text-2xl md:text-3xl font-extrabold tracking-tight">
                Bonjour {{ $user->name ?? 'Utilisateur' }},
                <span class="text-white/90">suivez votre dossier comme sur TLSContact ✨</span>
            </h1>
            <p class="mt-2 text-white/80 text-sm md:text-base max-w-2xl">
                Ici, vous créez votre demande, déposez vos pièces, prenez rendez-vous et suivez la progression — en temps réel.
            </p>
        </div>

        <div class="flex gap-3">
            <a href="{{ route('front.visa.demande') }}"
               class="inline-flex items-center justify-center rounded-xl bg-white text-primary px-4 py-2.5 text-sm font-semibold shadow hover:shadow-lg hover:-translate-y-0.5 transition">
                + Nouvelle demande
            </a>
            <a href="{{ route('contact.show') }}"
               class="inline-flex items-center justify-center rounded-xl border border-white/30 bg-white/10 text-white px-4 py-2.5 text-sm font-semibold hover:bg-white/15 transition">
                Besoin d’aide ?
            </a>
        </div>
    </div>
@endsection

@section('content')
@php
    $statusUi = [
        \App\Models\VisaApplication::STATUS_DRAFT => [
            'label' => 'Brouillon',
            'badge' => 'bg-gray-100 text-gray-700 dark:bg-gray-800 dark:text-gray-200',
            'percent' => 20,
            'hint' => 'Complétez votre formulaire pour soumettre.',
        ],
        \App\Models\VisaApplication::STATUS_SUBMITTED => [
            'label' => 'Soumise',
            'badge' => 'bg-indigo-100 text-indigo-700 dark:bg-indigo-900/40 dark:text-indigo-200',
            'percent' => 45,
            'hint' => 'Votre dossier est bien reçu. Préparez les pièces.',
        ],
        \App\Models\VisaApplication::STATUS_IN_REVIEW => [
            'label' => 'En analyse',
            'badge' => 'bg-amber-100 text-amber-800 dark:bg-amber-900/40 dark:text-amber-200',
            'percent' => 70,
            'hint' => 'Vérifications en cours. Surveillez les demandes de compléments.',
        ],
        \App\Models\VisaApplication::STATUS_APPROVED => [
            'label' => 'Approuvée',
            'badge' => 'bg-emerald-100 text-emerald-800 dark:bg-emerald-900/40 dark:text-emerald-200',
            'percent' => 100,
            'hint' => 'Félicitations 🎉 Votre demande est approuvée.',
        ],
        \App\Models\VisaApplication::STATUS_REJECTED => [
            'label' => 'Refusée',
            'badge' => 'bg-red-100 text-red-800 dark:bg-red-900/40 dark:text-red-200',
            'percent' => 100,
            'hint' => 'Consultez le motif et préparez une nouvelle soumission.',
        ],
    ];

    $latest = $applications->first();
    $latestStatus = $latest?->status;
    $ui = $latestStatus && isset($statusUi[$latestStatus]) ? $statusUi[$latestStatus] : null;

    // "Checklist" démo TLSContact-like (tu pourras la relier plus tard à ta table docs)
    $checklist = [
        ['label' => 'Créer le compte', 'done' => true],
        ['label' => 'Remplir la demande', 'done' => (bool) $latest],
        ['label' => 'Téléverser les pièces', 'done' => false],
        ['label' => 'Payer les frais', 'done' => false],
        ['label' => 'Prendre rendez-vous', 'done' => false],
        ['label' => 'Soumettre le dossier', 'done' => in_array($latestStatus, [\App\Models\VisaApplication::STATUS_SUBMITTED, \App\Models\VisaApplication::STATUS_IN_REVIEW, \App\Models\VisaApplication::STATUS_APPROVED, \App\Models\VisaApplication::STATUS_REJECTED], true)],
    ];
@endphp

<div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
    {{-- SIDEBAR TLS-LIKE --}}
    <aside class="lg:col-span-4">
        <div class="rounded-2xl border border-gray-200 dark:border-gray-800 bg-white dark:bg-gray-900 shadow-sm overflow-hidden">
            <div class="p-5 bg-gradient-to-br from-indigo-700 via-indigo-600 to-blue-500 text-white">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-white/80 text-xs">Compte</p>
                        <p class="font-bold text-lg leading-tight">{{ $user->name ?? 'Utilisateur' }}</p>
                        <p class="text-white/80 text-xs mt-1">{{ $user->email ?? '' }}</p>
                    </div>
                    <div class="h-11 w-11 rounded-xl bg-white/15 flex items-center justify-center border border-white/20">
                        <span class="text-lg">👤</span>
                    </div>
                </div>

                <div class="mt-4 grid grid-cols-3 gap-2">
                    <div class="rounded-xl bg-white/10 border border-white/15 px-3 py-2">
                        <p class="text-[11px] text-white/70">Total</p>
                        <p class="text-lg font-extrabold">{{ $stats['total'] }}</p>
                    </div>
                    <div class="rounded-xl bg-white/10 border border-white/15 px-3 py-2">
                        <p class="text-[11px] text-white/70">En cours</p>
                        <p class="text-lg font-extrabold">{{ $stats['en_cours'] }}</p>
                    </div>
                    <div class="rounded-xl bg-white/10 border border-white/15 px-3 py-2">
                        <p class="text-[11px] text-white/70">OK</p>
                        <p class="text-lg font-extrabold">{{ $stats['approuvees'] }}</p>
                    </div>
                </div>
            </div>

            <div class="p-5">
                <p class="text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase tracking-wider">
                    Navigation rapide
                </p>
                <div class="mt-3 grid grid-cols-1 gap-2">
                    <a href="{{ route('front.visa.demande') }}"
                       class="group rounded-xl border border-gray-200 dark:border-gray-800 bg-gray-50 dark:bg-gray-900 px-4 py-3 hover:bg-white dark:hover:bg-gray-950 hover:shadow transition flex items-center justify-between">
                        <span class="text-sm font-semibold">Créer une demande</span>
                        <span class="text-gray-400 group-hover:text-secondary transition">→</span>
                    </a>
                    <a href="{{ route('front.visa.preparer') }}"
                       class="group rounded-xl border border-gray-200 dark:border-gray-800 bg-gray-50 dark:bg-gray-900 px-4 py-3 hover:bg-white dark:hover:bg-gray-950 hover:shadow transition flex items-center justify-between">
                        <span class="text-sm font-semibold">Préparer mon dossier</span>
                        <span class="text-gray-400 group-hover:text-secondary transition">→</span>
                    </a>
                    <a href="{{ route('front.appointments.reservation') }}"
                       class="group rounded-xl border border-gray-200 dark:border-gray-800 bg-gray-50 dark:bg-gray-900 px-4 py-3 hover:bg-white dark:hover:bg-gray-950 hover:shadow transition flex items-center justify-between">
                        <span class="text-sm font-semibold">Rendez-vous</span>
                        <span class="text-gray-400 group-hover:text-secondary transition">→</span>
                    </a>
                    <a href="{{ route('front.applications.suivi') }}"
                       class="group rounded-xl border border-gray-200 dark:border-gray-800 bg-gray-50 dark:bg-gray-900 px-4 py-3 hover:bg-white dark:hover:bg-gray-950 hover:shadow transition flex items-center justify-between">
                        <span class="text-sm font-semibold">Suivi</span>
                        <span class="text-gray-400 group-hover:text-secondary transition">→</span>
                    </a>
                </div>

                <div class="mt-5 rounded-2xl bg-gradient-to-br from-emerald-500/15 to-emerald-500/5 border border-emerald-500/20 p-4">
                    <p class="text-sm font-bold text-emerald-700 dark:text-emerald-200">Astuce VizaFlow</p>
                    <p class="mt-1 text-xs text-gray-700 dark:text-gray-300">
                        Téléversez vos pièces en PDF, bien nommées (Passeport.pdf, Attestation.pdf…).
                        Cela réduit les demandes de compléments.
                    </p>
                </div>
            </div>
        </div>
    </aside>

    {{-- MAIN CONTENT --}}
    <section class="lg:col-span-8 space-y-6">

        {{-- STATUS / PROGRESSION --}}
        <div class="rounded-2xl border border-gray-200 dark:border-gray-800 bg-white dark:bg-gray-900 shadow-sm overflow-hidden">
            <div class="p-5 flex flex-col md:flex-row md:items-center md:justify-between gap-3">
                <div>
                    <p class="text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase tracking-wider">
                        Progression du dossier
                    </p>

                    @if($latest)
                        <div class="mt-2 flex flex-wrap items-center gap-2">
                            <span class="text-lg font-extrabold">
                                Dossier #{{ $latest->id }}
                            </span>
                            <span class="inline-flex items-center rounded-full px-2.5 py-1 text-xs font-semibold {{ $ui['badge'] ?? 'bg-gray-100 text-gray-700' }}">
                                {{ $ui['label'] ?? ($latest->status ?? '—') }}
                            </span>
                            <span class="text-xs text-gray-500 dark:text-gray-400">
                                Dernière mise à jour: {{ optional($latest->updated_at)->format('d/m/Y H:i') }}
                            </span>
                        </div>
                        <p class="mt-2 text-sm text-gray-600 dark:text-gray-300">
                            {{ $ui['hint'] ?? 'Suivez les étapes ci-dessous.' }}
                        </p>
                    @else
                        <p class="mt-2 text-sm text-gray-600 dark:text-gray-300">
                            Aucun dossier pour le moment. Lancez votre première demande en 2 minutes.
                        </p>
                    @endif
                </div>

                <div class="flex gap-3">
                    <a href="{{ route('front.visa.demande') }}"
                       class="inline-flex items-center justify-center rounded-xl bg-primary text-white px-4 py-2.5 text-sm font-semibold shadow hover:shadow-lg hover:-translate-y-0.5 transition">
                        Démarrer
                    </a>
                    <a href="{{ route('contact.show') }}"
                       class="inline-flex items-center justify-center rounded-xl border border-gray-200 dark:border-gray-800 bg-white dark:bg-gray-950 px-4 py-2.5 text-sm font-semibold hover:shadow transition">
                        Contacter le support
                    </a>
                </div>
            </div>

            <div class="px-5 pb-5">
                @php $percent = $ui['percent'] ?? 10; @endphp
                <div class="h-3 w-full rounded-full bg-gray-100 dark:bg-gray-800 overflow-hidden border border-gray-200 dark:border-gray-700">
                    <div class="h-full bg-gradient-to-r from-secondary via-emerald-400 to-secondary rounded-full transition-all"
                         style="width: {{ $percent }}%"></div>
                </div>

                <div class="mt-4 grid grid-cols-1 md:grid-cols-3 gap-3">
                    <div class="rounded-xl border border-gray-200 dark:border-gray-800 bg-gray-50 dark:bg-gray-950 p-4">
                        <p class="text-xs text-gray-500 dark:text-gray-400">Étape actuelle</p>
                        <p class="mt-1 font-bold">
                            {{ $ui['label'] ?? '—' }}
                        </p>
                    </div>
                    <div class="rounded-xl border border-gray-200 dark:border-gray-800 bg-gray-50 dark:bg-gray-950 p-4">
                        <p class="text-xs text-gray-500 dark:text-gray-400">Prochaine action</p>
                        <p class="mt-1 font-bold">
                            {{ $latest ? 'Téléverser les pièces' : 'Créer une demande' }}
                        </p>
                    </div>
                    <div class="rounded-xl border border-gray-200 dark:border-gray-800 bg-gray-50 dark:bg-gray-950 p-4">
                        <p class="text-xs text-gray-500 dark:text-gray-400">Niveau</p>
                        <p class="mt-1 font-bold">
                            {{ $latest ? ($percent . '% complété') : '0% complété' }}
                        </p>
                    </div>
                </div>
            </div>
        </div>

        {{-- CHECKLIST TLSCONTACT --}}
        <div class="rounded-2xl border border-gray-200 dark:border-gray-800 bg-white dark:bg-gray-900 shadow-sm overflow-hidden">
            <div class="p-5 flex items-center justify-between">
                <div>
                    <p class="text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase tracking-wider">
                        Checklist (comme TLSContact)
                    </p>
                    <p class="mt-1 text-sm text-gray-600 dark:text-gray-300">
                        Avancez étape par étape. Chaque étape valide la suivante.
                    </p>
                </div>
                <span class="text-xs font-semibold text-gray-500 dark:text-gray-400">
                    {{ collect($checklist)->where('done', true)->count() }}/{{ count($checklist) }} complétées
                </span>
            </div>

            <div class="px-5 pb-5 grid grid-cols-1 md:grid-cols-2 gap-3">
                @foreach($checklist as $step)
                    <div class="rounded-xl border border-gray-200 dark:border-gray-800 bg-gray-50 dark:bg-gray-950 p-4 flex items-center justify-between">
                        <div class="flex items-center gap-3">
                            <div class="h-9 w-9 rounded-xl flex items-center justify-center
                                {{ $step['done'] ? 'bg-emerald-100 text-emerald-700 dark:bg-emerald-900/40 dark:text-emerald-200' : 'bg-gray-100 text-gray-500 dark:bg-gray-800 dark:text-gray-300' }}">
                                {!! $step['done'] ? '✓' : '•' !!}
                            </div>
                            <p class="text-sm font-semibold">{{ $step['label'] }}</p>
                        </div>
                        <span class="text-xs {{ $step['done'] ? 'text-emerald-700 dark:text-emerald-200' : 'text-gray-400' }}">
                            {{ $step['done'] ? 'OK' : 'À faire' }}
                        </span>
                    </div>
                @endforeach
            </div>
        </div>

        {{-- LISTE DES DOSSIERS --}}
        <div class="rounded-2xl border border-gray-200 dark:border-gray-800 bg-white dark:bg-gray-900 shadow-sm overflow-hidden">
            <div class="p-5 flex items-center justify-between">
                <div>
                    <p class="text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase tracking-wider">
                        Mes dossiers
                    </p>
                    <p class="mt-1 text-sm text-gray-600 dark:text-gray-300">
                        Retrouvez l’historique et l’état de vos demandes.
                    </p>
                </div>
            </div>

            <div class="overflow-x-auto">
                <table class="min-w-full text-sm">
                    <thead class="bg-gray-50 dark:bg-gray-950">
                        <tr class="text-left text-gray-500 dark:text-gray-400">
                            <th class="px-5 py-3 font-semibold">Dossier</th>
                            <th class="px-5 py-3 font-semibold">Statut</th>
                            <th class="px-5 py-3 font-semibold">Créé</th>
                            <th class="px-5 py-3 font-semibold text-right">Action</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200 dark:divide-gray-800">
                        @forelse($applications as $app)
                            @php
                                $appUi = $statusUi[$app->status] ?? [
                                    'label' => $app->status ?? '—',
                                    'badge' => 'bg-gray-100 text-gray-700 dark:bg-gray-800 dark:text-gray-200',
                                    'percent' => 10,
                                ];
                            @endphp
                            <tr class="hover:bg-gray-50/70 dark:hover:bg-gray-950/40 transition">
                                <td class="px-5 py-4">
                                    <div class="font-bold">#{{ $app->id }}</div>
                                    <div class="text-xs text-gray-500 dark:text-gray-400">
                                        {{ $app->visa_type ?? 'Type: —' }}
                                    </div>
                                </td>
                                <td class="px-5 py-4">
                                    <span class="inline-flex items-center rounded-full px-2.5 py-1 text-xs font-semibold {{ $appUi['badge'] }}">
                                        {{ $appUi['label'] }}
                                    </span>
                                </td>
                                <td class="px-5 py-4 text-gray-600 dark:text-gray-300">
                                    {{ optional($app->created_at)->format('d/m/Y') }}
                                </td>
                                <td class="px-5 py-4 text-right">
                                    <a href="{{ route('front.applications.suivi') }}"
                                       class="inline-flex items-center justify-center rounded-xl bg-secondary/10 text-secondary px-3 py-2 text-xs font-semibold hover:bg-secondary/15 transition">
                                        Ouvrir →
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="px-5 py-10 text-center text-gray-500 dark:text-gray-400">
                                    Aucun dossier pour le moment. Cliquez sur <span class="font-semibold">“Nouvelle demande”</span> pour commencer.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

    </section>
</div>
@endsection
