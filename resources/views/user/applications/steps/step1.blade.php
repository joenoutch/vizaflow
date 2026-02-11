@extends('frontend')

@section('title', 'Étape 1 - Informations du demandeur')

@section('hero')
<div class="py-6 relative overflow-hidden">
    <div class="absolute inset-0 bg-gradient-to-r from-indigo-600 to-emerald-600 opacity-10"></div>
    
    <div class="flex items-center gap-3 mb-4">
        <a href="{{ route('user.dashboard') }}" class="text-white hover:text-emerald-200 flex items-center gap-1">
            ← Retour au tableau de bord
        </a>
        <span class="text-white/60">•</span>
        <span class="text-emerald-200 font-semibold">Étape 1 sur 5</span>
    </div>

    <h1 class="text-3xl md:text-4xl font-bold text-white">Informations du demandeur</h1>
    <p class="mt-3 text-white/90">Remplissez les informations personnelles du voyageur</p>
</div>
@endsection

@section('content')
<div class="max-w-4xl mx-auto mt-8">

    <!-- Progress Bar -->
    <div class="mb-10">
        <div class="h-1.5 w-full bg-gray-100 rounded-full overflow-hidden">
            <div class="h-1.5 bg-gradient-to-r from-secondary to-emerald-500 rounded-full w-1/5"></div>
        </div>
        <div class="flex justify-between text-xs mt-2 text-gray-500">
            <span class="font-medium text-secondary">Étape 1 - Demandeur</span>
            <span>20%</span>
        </div>
    </div>

    <form method="POST" action="{{ route('user.applications.updateStep1', $application) }}" class="space-y-8">
        @csrf
        @method('PUT')

        <div class="bg-white dark:bg-gray-900 rounded-2xl shadow-lg p-7 space-y-6">

            <div class="grid md:grid-cols-2 gap-6">
                <div>
                    <label class="block text-sm font-medium mb-1.5">Prénom et Nom complet *</label>
                    <input type="text" name="applicant_full_name" 
                           value="{{ old('applicant_full_name', $application->applicant_full_name) }}"
                           class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-secondary focus:border-transparent"
                           required>
                </div>

                <div>
                    <label class="block text-sm font-medium mb-1.5">Nom de famille</label>
                    <input type="text" name="applicant_last_name" 
                           value="{{ old('applicant_last_name', $application->applicant_last_name) }}"
                           class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-secondary focus:border-transparent">
                </div>
            </div>

            <div class="grid md:grid-cols-2 gap-6">
                <div>
                    <label class="block text-sm font-medium mb-1.5">Numéro de passeport *</label>
                    <input type="text" name="applicant_passport_number" 
                           value="{{ old('applicant_passport_number') }}"
                           class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-secondary focus:border-transparent"
                           required>
                </div>

                <div>
                    <label class="block text-sm font-medium mb-1.5">Date d'expiration du passeport *</label>
                    <input type="date" name="applicant_passport_expiry_date" 
                           value="{{ old('applicant_passport_expiry_date') }}"
                           class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-secondary focus:border-transparent"
                           required>
                </div>
            </div>

            <div class="grid md:grid-cols-2 gap-6">
                <div>
                    <label class="block text-sm font-medium mb-1.5">Email</label>
                    <input type="email" name="applicant_email" 
                           value="{{ old('applicant_email', $application->applicant_email ?? auth()->user()->email) }}"
                           class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-secondary focus:border-transparent">
                </div>

                <div>
                    <label class="block text-sm font-medium mb-1.5">Téléphone *</label>
                    <input type="tel" name="applicant_phone" 
                           value="{{ old('applicant_phone', $application->applicant_phone) }}"
                           class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-secondary focus:border-transparent"
                           required>
                </div>
            </div>

        </div>

        <div class="flex justify-between pt-6">
            <a href="{{ route('user.dashboard') }}" class="px-8 py-3.5 border-2 border-gray-300 rounded-2xl font-medium hover:bg-gray-50">
                Annuler
            </a>
            
            <button type="submit" class="px-10 py-3.5 bg-secondary hover:bg-emerald-600 text-white font-semibold rounded-2xl shadow-lg transition">
                Continuer vers l'étape 2 →
            </button>
        </div>
    </form>
</div>
@endsection