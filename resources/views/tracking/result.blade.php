@extends('frontend')

@section('title', 'Statut de demande – VizaFlow')
@section('page_title', 'Statut de votre dossier')
@section('page_subtitle', 'Suivi en temps réel de votre demande de visa')

@section('content')
<div class="max-w-6xl mx-auto">
    <!-- Status Card -->
    <div class="bg-white dark:bg-gray-900 rounded-2xl shadow-lg p-6 mb-8">
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
            <div>
                <div class="flex items-center gap-3 mb-2">
                    @php
                        $statusConfig = [
                            'draft' => ['color' => 'bg-gray-100 text-gray-800', 'icon' => '📝', 'label' => 'Brouillon'],
                            'documents_pending' => ['color' => 'bg-blue-100 text-blue-800', 'icon' => '📄', 'label' => 'Documents en attente'],
                            'payment_pending' => ['color' => 'bg-amber-100 text-amber-800', 'icon' => '💳', 'label' => 'Paiement en attente'],
                            'appointment_pending' => ['color' => 'bg-purple-100 text-purple-800', 'icon' => '📅', 'label' => 'RDV à prendre'],
                            'submitted' => ['color' => 'bg-indigo-100 text-indigo-800', 'icon' => '📤', 'label' => 'Soumis'],
                            'under_review' => ['color' => 'bg-cyan-100 text-cyan-800', 'icon' => '🔍', 'label' => 'En cours d\'examen'],
                            'decision_made' => ['color' => 'bg-emerald-100 text-emerald-800', 'icon' => '✅', 'label' => 'Décision prise'],
                        ];
                        $config = $statusConfig[$application->status] ?? $statusConfig['draft'];
                    @endphp
                    <span class="text-2xl">{{ $config['icon'] }}</span>
                    <span class="inline-block px-3 py-1 rounded-full text-sm font-semibold {{ $config['color'] }}">
                        {{ $config['label'] }}
                    </span>
                </div>
                <h2 class="text-xl font-bold text-gray-900 dark:text-white">
                    Dossier {{ $application->reference }}
                </h2>
                <p class="text-gray-600 dark:text-gray-300">
                    {{ $application->country }} – {{ $application->visa_type }}
                </p>
            </div>

            <div class="text-right">
                <p class="text-sm text-gray-500">Créé le</p>
                <p class="font-semibold text-gray-900 dark:text-white">
                    {{ optional($application->created_at)->format('d/m/Y') }}
                </p>
                <p class="text-sm text-gray-500">Dernière mise à jour</p>
                <p class="font-semibold text-gray-900 dark:text-white">
                    {{ optional($application->updated_at)->format('d/m/Y H:i') }}
                </p>
            </div>
        </div>
    </div>

    <!-- Progress Steps -->
    <div class="bg-white dark:bg-gray-900 rounded-2xl shadow-lg p-6 mb-8">
        <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-6">
            Progression de votre dossier
        </h3>

        @php
            $appointmentAt = $application->appointment_at ?? null;
            $submittedAt   = $application->submitted_at ?? null;
            $decisionAt    = $application->decision_at ?? null;

            $steps = [
                ['key' => 'creation', 'label' => 'Création', 'date' => $application->created_at],
                ['key' => 'documents', 'label' => 'Documents', 'date' => null],
                ['key' => 'payment', 'label' => 'Paiement', 'date' => null],
                ['key' => 'appointment', 'label' => 'Rendez-vous', 'date' => $appointmentAt],
                ['key' => 'submission', 'label' => 'Soumission', 'date' => $submittedAt],
                ['key' => 'processing', 'label' => 'Traitement', 'date' => null],
                ['key' => 'decision', 'label' => 'Décision', 'date' => $decisionAt],
            ];

            $statusOrder = [
                'draft' => 0,
                'documents_pending' => 1,
                'payment_pending' => 2,
                'appointment_pending' => 3,
                'submitted' => 4,
                'under_review' => 5,
                'decision_made' => 6
            ];

            $currentStep = $statusOrder[$application->status] ?? 0;
        @endphp

        <div class="relative">
            <div class="absolute left-0 top-5 w-full h-0.5 bg-gray-200 dark:bg-gray-800"></div>
            <div class="absolute left-0 top-5 h-0.5 bg-secondary transition-all duration-500"
                 style="width: {{ ($currentStep / (count($steps) - 1)) * 100 }}%"></div>

            <div class="relative flex justify-between">
                @foreach($steps as $index => $step)
                    @php
                        $isCompleted = $index <= $currentStep;
                        $isCurrent = $index === $currentStep;
                    @endphp
                    <div class="flex flex-col items-center" style="width: {{ 100/(count($steps)-1) }}%">
                        <div class="w-10 h-10 rounded-full flex items-center justify-center mb-2
                            {{ $isCompleted ? 'bg-secondary text-white' : 'bg-white dark:bg-gray-800 border-2 border-gray-300 dark:border-gray-700 text-gray-400' }}
                            {{ $isCurrent ? 'ring-4 ring-secondary/30' : '' }}">
                            @if($isCompleted)
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                                </svg>
                            @else
                                <span class="font-semibold">{{ $index + 1 }}</span>
                            @endif
                        </div>
                        <span class="text-xs font-medium text-center {{ $isCompleted ? 'text-gray-900 dark:text-white' : 'text-gray-500' }}">
                            {{ $step['label'] }}
                        </span>
                        @if($step['date'])
                            <span class="text-xs text-gray-500 mt-1">
                                {{ \Illuminate\Support\Carbon::parse($step['date'])->format('d/m') }}
                            </span>
                        @endif
                    </div>
                @endforeach
            </div>
        </div>
    </div>

    <!-- Actions -->
    <div class="grid md:grid-cols-2 gap-6">
        <div class="bg-white dark:bg-gray-900 rounded-2xl shadow-lg p-6">
            <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-4">
                Prochaines actions
            </h3>
            <ul class="space-y-3">
                @if($application->status === 'draft')
                    <li class="flex items-start gap-3">
                        <span class="text-secondary">❶</span>
                        <span>Complétez vos documents dans votre espace personnel</span>
                    </li>
                @elseif($application->status === 'documents_pending')
                    <li class="flex items-start gap-3">
                        <span class="text-secondary">❷</span>
                        <span>Procédez au paiement des frais de visa</span>
                    </li>
                @elseif($application->status === 'payment_pending')
                    <li class="flex items-start gap-3">
                        <span class="text-secondary">❸</span>
                        <span>Prenez rendez-vous dans un centre partenaire</span>
                    </li>
                @elseif($application->status === 'appointment_pending')
                    <li class="flex items-start gap-3">
                        <span class="text-secondary">❹</span>
                        <span>Attendez la soumission à l'ambassade</span>
                    </li>
                @elseif($application->status === 'submitted')
                    <li class="flex items-start gap-3">
                        <span class="text-secondary">❺</span>
                        <span>Votre dossier est en cours d'examen par l'ambassade</span>
                    </li>
                @endif
            </ul>

            <div class="mt-6">
                <a href="{{ route('account.show') }}"
                   class="inline-flex items-center gap-2 bg-primary text-white px-5 py-3 rounded-lg font-semibold hover:bg-primary/90 transition">
                    Accéder à mon espace
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path>
                    </svg>
                </a>
            </div>
        </div>

        <div class="bg-white dark:bg-gray-900 rounded-2xl shadow-lg p-6">
            <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-4">
                Contact & Support
            </h3>
            <p class="text-gray-600 dark:text-gray-300 mb-4">
                Pour toute question concernant votre dossier, contactez notre équipe de support.
            </p>
            <div class="space-y-3">
                <div class="flex items-center gap-3">
                    <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 4.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                    </svg>
                    <span>support@emyofacilitator.com</span>
                </div>
                <div class="flex items-center gap-3">
                    <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path>
                    </svg>
                    <span>+237 6XX XX XX XX</span>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
