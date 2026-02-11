@extends('frontend')

@section('title', 'Mon espace – VizaFlow')

@section('hero')
    <div class="grid md:grid-cols-2 gap-8 items-center">
        <div class="space-y-4">
            <p class="inline-flex items-center gap-2 rounded-full bg-white/10 px-3 py-1 text-xs font-semibold shadow-glow">
                <span class="h-2 w-2 rounded-full bg-emerald-300 animate-pulse"></span>
                Espace personnel sécurisé
            </p>
            <h1 class="text-3xl md:text-4xl font-extrabold leading-tight">
                Bonjour,
                <span class="text-emerald-200">
                    {{ $user->name ?? 'cher usager' }}
                </span>
            </h1>
            <p class="text-sm md:text-base text-indigo-50/90 max-w-xl">
                Retrouvez en un coup d’œil vos demandes de visa, leur progression
                et les prochaines étapes à franchir. VizaFlow vous accompagne pas à pas.
            </p>
            <div class="flex flex-wrap gap-3">
                <a href="{{ route('front.visa.demande') }}"
                   class="inline-flex items-center gap-2 bg-white text-indigo-700 font-semibold px-5 py-2.5 rounded-lg shadow-md hover:shadow-lg hover:-translate-y-0.5 transition">
                    Commencer une nouvelle demande
                    <span class="text-lg">➜</span>
                </a>
                <a href="{{ route('front.applications.suivi') }}"
                   class="inline-flex items-center gap-2 border border-white/70 text-white font-semibold px-5 py-2.5 rounded-lg hover:bg-white/10 transition">
                    Suivre une demande existante
                </a>
            </div>
        </div>

        <div class="bg-white/10 rounded-2xl p-4 md:p-5 shadow-lg backdrop-blur-sm">
            <div class="bg-white/95 rounded-xl p-4 text-sm text-gray-800 space-y-3">
                <div class="flex items-center justify-between">
                    <div class="text-xs font-semibold text-gray-500 uppercase tracking-wide">
                        Vue générale de vos dossiers
                    </div>
                    <span class="inline-flex items-center gap-1 rounded-full bg-indigo-50 text-indigo-700 px-2 py-0.5 text-[10px] font-semibold">
                        ● Synchro VizaFlow
                    </span>
                </div>

                <div class="grid grid-cols-3 gap-3 text-center text-[11px]">
                    <div class="rounded-lg bg-indigo-50 px-2 py-2">
                        <p class="font-bold text-indigo-700 text-lg">{{ $stats['total'] }}</p>
                        <p class="text-gray-500">Dossiers au total</p>
                    </div>
                    <div class="rounded-lg bg-amber-50 px-2 py-2">
                        <p class="font-bold text-amber-700 text-lg">{{ $stats['en_cours'] }}</p>
                        <p class="text-gray-500">En cours</p>
                    </div>
                    <div class="rounded-lg bg-emerald-50 px-2 py-2">
                        <p class="font-bold text-emerald-700 text-lg">{{ $stats['approuvees'] }}</p>
                        <p class="text-gray-500">Approuvées</p>
                    </div>
                </div>

                <div class="rounded-lg border border-dashed border-gray-200 px-3 py-3 text-[11px] text-gray-700">
                    <p class="font-semibold mb-1">Astuce VizaFlow :</p>
                    <p>
                        Ajoutez régulièrement vos justificatifs dans vos dossiers pour éviter
                        les retards liés à des pièces manquantes.
                    </p>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('content')
    {{-- Section stats rapides cartes --}}
    <section class="mb-10">
        <div class="grid md:grid-cols-4 gap-4">
            <div class="rounded-xl bg-white dark:bg-gray-900 border border-indigo-100 dark:border-indigo-800 shadow-sm p-4 flex flex-col gap-2">
                <div class="flex items-center justify-between">
                    <span class="text-xs font-semibold text-indigo-600 dark:text-indigo-300 uppercase tracking-wide">
                        Dossiers total
                    </span>
                    <span class="text-lg">📁</span>
                </div>
                <p class="text-3xl font-extrabold text-indigo-700 dark:text-indigo-200">
                    {{ $stats['total'] }}
                </p>
                <p class="text-xs text-gray-500 dark:text-gray-400">
                    Tous les dossiers créés sur VizaFlow.
                </p>
            </div>

            <div class="rounded-xl bg-white dark:bg-gray-900 border border-amber-100 dark:border-amber-800 shadow-sm p-4 flex flex-col gap-2">
                <div class="flex items-center justify-between">
                    <span class="text-xs font-semibold text-amber-600 dark:text-amber-300 uppercase tracking-wide">
                        En cours
                    </span>
                    <span class="text-lg">⏳</span>
                </div>
                <p class="text-3xl font-extrabold text-amber-600 dark:text-amber-200">
                    {{ $stats['en_cours'] }}
                </p>
                <p class="text-xs text-gray-500 dark:text-gray-400">
                    Dossiers en préparation, soumis ou en analyse.
                </p>
            </div>

            <div class="rounded-xl bg-white dark:bg-gray-900 border border-emerald-100 dark:border-emerald-800 shadow-sm p-4 flex flex-col gap-2">
                <div class="flex items-center justify-between">
                    <span class="text-xs font-semibold text-emerald-600 dark:text-emerald-300 uppercase tracking-wide">
                        Approuvées
                    </span>
                    <span class="text-lg">✅</span>
                </div>
                <p class="text-3xl font-extrabold text-emerald-600 dark:text-emerald-200">
                    {{ $stats['approuvees'] }}
                </p>
                <p class="text-xs text-gray-500 dark:text-gray-400">
                    Dossiers avec décision positive de l’ambassade.
                </p>
            </div>

            <div class="rounded-xl bg-white dark:bg-gray-900 border border-rose-100 dark:border-rose-800 shadow-sm p-4 flex flex-col gap-2">
                <div class="flex items-center justify-between">
                    <span class="text-xs font-semibold text-rose-600 dark:text-rose-300 uppercase tracking-wide">
                        Refusées
                    </span>
                    <span class="text-lg">⚠️</span>
                </div>
                <p class="text-3xl font-extrabold text-rose-600 dark:text-rose-200">
                    {{ $stats['refusees'] }}
                </p>
                <p class="text-xs text-gray-500 dark:text-gray-400">
                    Dossiers non acceptés. Analysez les motifs pour une nouvelle demande.
                </p>
            </div>
        </div>
    </section>

    {{-- Section liste des dossiers --}}
    <section class="space-y-4">
        <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-3">
            <div>
                <h2 class="text-xl font-bold text-gray-900 dark:text-gray-50">
                    Mes demandes de visa
                </h2>
                <p class="text-sm text-gray-600 dark:text-gray-300">
                    Historique de vos dossiers gérés via VizaFlow.
                </p>
            </div>
            <div class="flex flex-wrap gap-2">
                <a href="{{ route('front.visa.demande') }}"
                   class="inline-flex items-center gap-2 bg-primary text-white text-sm font-semibold px-4 py-2 rounded-lg shadow hover:shadow-md hover:-translate-y-0.5 transition">
                    + Créer une nouvelle demande
                </a>
            </div>
        </div>

        @if ($applications->isEmpty())
            <div class="mt-4 rounded-2xl border border-dashed border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-900 px-6 py-8 text-center">
                <p class="text-lg font-semibold text-gray-800 dark:text-gray-100 mb-2">
                    Aucun dossier encore créé.
                </p>
                <p class="text-sm text-gray-600 dark:text-gray-300 mb-4">
                    Commencez par créer votre première demande de visa avec VizaFlow.
                </p>
                <a href="{{ route('front.visa.demande') }}"
                   class="inline-flex items-center gap-2 bg-secondary text-white text-sm font-semibold px-5 py-2.5 rounded-lg shadow hover:shadow-lg hover:-translate-y-0.5 transition">
                    Démarrer ma première demande
                    <span class="text-lg">➜</span>
                </a>
            </div>
        @else
            <div class="mt-4 rounded-2xl bg-white dark:bg-gray-900 border border-gray-200 dark:border-gray-700 shadow-sm overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="min-w-full text-sm">
                        <thead class="bg-gray-50 dark:bg-gray-800/60">
                        <tr>
                            <th class="px-4 py-3 text-left text-[11px] font-semibold uppercase text-gray-500 dark:text-gray-300">
                                Référence
                            </th>
                            <th class="px-4 py-3 text-left text-[11px] font-semibold uppercase text-gray-500 dark:text-gray-300">
                                Pays / Type de visa
                            </th>
                            <th class="px-4 py-3 text-left text-[11px] font-semibold uppercase text-gray-500 dark:text-gray-300">
                                Créé le
                            </th>
                            <th class="px-4 py-3 text-left text-[11px] font-semibold uppercase text-gray-500 dark:text-gray-300">
                                Statut
                            </th>
                            <th class="px-4 py-3 text-left text-[11px] font-semibold uppercase text-gray-500 dark:text-gray-300">
                                Dernière mise à jour
                            </th>
                        </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100 dark:divide-gray-800">
                        @php
                            $statusLabels = [
                                \App\Models\VisaApplication::STATUS_DRAFT     => ['Brouillon',        'bg-gray-100 text-gray-700 dark:bg-gray-800 dark:text-gray-200'],
                                \App\Models\VisaApplication::STATUS_SUBMITTED => ['Soumis',          'bg-blue-100 text-blue-700 dark:bg-blue-900/40 dark:text-blue-200'],
                                \App\Models\VisaApplication::STATUS_IN_REVIEW => ['En analyse',      'bg-amber-100 text-amber-700 dark:bg-amber-900/40 dark:text-amber-200'],
                                \App\Models\VisaApplication::STATUS_APPROVED  => ['Approuvé',        'bg-emerald-100 text-emerald-700 dark:bg-emerald-900/40 dark:text-emerald-200'],
                                \App\Models\VisaApplication::STATUS_REJECTED  => ['Refusé',          'bg-rose-100 text-rose-700 dark:bg-rose-900/40 dark:text-rose-200'],
                            ];
                        @endphp

                        @foreach ($applications as $app)
                            @php
                                [$label, $classes] = $statusLabels[$app->status] ?? ['Inconnu', 'bg-gray-100 text-gray-700 dark:bg-gray-800 dark:text-gray-200'];
                            @endphp
                            <tr class="hover:bg-gray-50/80 dark:hover:bg-gray-800/50 transition">
                                <td class="px-4 py-3 align-top">
                                    <p class="font-semibold text-gray-900 dark:text-gray-50">
                                        {{ $app->reference ?? 'Dossier #' . $app->id }}
                                    </p>
                                    <p class="text-[11px] text-gray-500 dark:text-gray-400">
                                        ID interne : {{ $app->id }}
                                    </p>
                                </td>
                                <td class="px-4 py-3 align-top">
                                    <p class="text-sm font-medium text-gray-800 dark:text-gray-100">
                                        {{ $app->country ?? 'Pays non renseigné' }}
                                    </p>
                                    <p class="text-[11px] text-gray-500 dark:text-gray-400">
                                        {{ $app->visa_type ?? 'Type de visa non précisé' }}
                                    </p>
                                </td>
                                <td class="px-4 py-3 align-top text-sm text-gray-700 dark:text-gray-200">
                                    {{ $app->created_at?->format('d/m/Y H:i') ?? '—' }}
                                </td>
                                <td class="px-4 py-3 align-top">
                                    <span class="inline-flex items-center px-2.5 py-1 rounded-full text-[11px] font-semibold {{ $classes }}">
                                        {{ $label }}
                                    </span>
                                </td>
                                <td class="px-4 py-3 align-top text-sm text-gray-700 dark:text-gray-200">
                                    {{ $app->updated_at?->format('d/m/Y H:i') ?? '—' }}
                                </td>
                            </tr>
                        @endforeach
                        </tbody>
                    </table>
                </div>

                <div class="px-4 py-3 border-t border-gray-100 dark:border-gray-800 text-[11px] text-gray-500 dark:text-gray-400 flex items-center justify-between">
                    <p>
                        Besoin de mettre à jour un dossier ?
                        <span class="font-semibold text-primary dark:text-secondary">
                            Rendez-vous dans la section dédiée à ce dossier.
                        </span>
                    </p>
                    <a href="{{ route('front.applications.suivi') }}"
                       class="inline-flex items-center gap-1 text-primary dark:text-secondary font-semibold">
                        Ouvrir le suivi global
                        <span>➜</span>
                    </a>
                </div>
            </div>
        @endif
    </section>
@endsection
