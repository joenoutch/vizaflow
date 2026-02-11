@extends('frontend')

@section('title', 'Nouvelle demande – VizaFlow')
@section('page_title', 'Créer une nouvelle demande')

@section('hero')
<div class="py-6 relative overflow-hidden">
    <!-- Fond WOW avec gradient animé -->
    <div class="absolute inset-0 bg-gradient-to-r from-indigo-500 to-emerald-500 opacity-20 animate-pulse-slow"></div>
    
    <div class="flex items-center gap-3 mb-4 animate-fade-in">
        <a href="{{ route('user.dashboard') }}" class="text-white hover:text-emerald-200 transition flex items-center gap-1">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
            </svg>
            Retour au tableau de bord
        </a>
        <span class="text-white/60">•</span>
        <span class="text-sm text-emerald-200 font-semibold">Nouvelle demande</span>
    </div>
    
    <h1 class="text-3xl md:text-4xl font-extrabold tracking-tight animate-slide-up">
        Créer une nouvelle demande de visa
    </h1>
    <p class="mt-3 text-base md:text-lg text-white/90 max-w-3xl animate-slide-up delay-100">
        Remplissez les informations de base pour commencer votre dossier en toute simplicité ✨
    </p>
</div>
@endsection

@section('content')
<div class="max-w-4xl mx-auto">
    <!-- Progress bar WOW avec animation -->
    <div class="mb-8 animate-fade-in">
        <div class="flex items-center justify-between mb-2">
            <span class="text-sm font-medium text-secondary">Étape initiale</span>
            <span class="text-sm text-gray-500">Informations de base</span>
        </div>
        <div class="w-full bg-gray-200 rounded-full h-2 overflow-hidden">
            <div class="bg-secondary h-2 rounded-full animate-progress" style="width: 0%; transition: width 1s ease-in-out;"></div>
        </div>
    </div>
    
    <form method="POST" action="{{ route('user.applications.store') }}" class="space-y-8">
    @csrf

    <div class="bg-white dark:bg-gray-900 rounded-2xl shadow-lg p-6 space-y-6 animate-slide-up delay-200">

        {{-- ✅ Agence obligatoire --}}
        <div class="relative">
            <label for="agency_id" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2 flex items-center gap-2">
                <svg class="w-4 h-4 text-secondary" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path>
                </svg>
                Agence EMYO Facilitator *
            </label>
            <select id="agency_id" name="agency_id"
                    class="w-full px-4 py-3 border border-gray-300 dark:border-gray-700 rounded-lg focus:ring-2 focus:ring-secondary focus:border-secondary transition-all duration-300"
                    required>
                <option value="">Sélectionnez une agence</option>
                @foreach($agencies as $agency)
                    <option value="{{ $agency->id }}" {{ old('agency_id') == $agency->id ? 'selected' : '' }}>
                        {{ $agency->name }} @if($agency->address) — {{ $agency->address }} @endif
                    </option>
                @endforeach
            </select>
        </div>

        {{-- ✅ Pays (country_id) --}}
        <div class="relative">
            <label for="country_id" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2 flex items-center gap-2">
                <svg class="w-4 h-4 text-secondary" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3.055 11H5a2 2 0 012 2v1a2 2 0 002 2 2 2 0 012 2v2.945M8 3.935V5.5A2.5 2.5 0 0010.5 8h.5a2 2 0 002 2 2 2 0 012 2v.072m-7.5 4.5V21m3-18h3m-3 3h3m-3 3h3"></path>
                </svg>
                Pays de destination *
            </label>
            <select id="country_id" name="country_id"
                    class="w-full px-4 py-3 border border-gray-300 dark:border-gray-700 rounded-lg focus:ring-2 focus:ring-secondary focus:border-secondary transition-all duration-300"
                    required>
                <option value="">Sélectionnez un pays</option>
                @foreach($countries as $country)
                    <option value="{{ $country->id }}" {{ old('country_id') == $country->id ? 'selected' : '' }}>
                        {{ $country->name_fr ?? $country->name_en ?? $country->code }}
                    </option>
                @endforeach
            </select>
        </div>

        {{-- ✅ Type de visa (visa_type_id) --}}
        <div class="relative">
            <label for="visa_type_id" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2 flex items-center gap-2">
                <svg class="w-4 h-4 text-secondary" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"></path>
                </svg>
                Type de visa *
            </label>
            <select id="visa_type_id" name="visa_type_id"
                    class="w-full px-4 py-3 border border-gray-300 dark:border-gray-700 rounded-lg focus:ring-2 focus:ring-secondary focus:border-secondary transition-all duration-300"
                    required disabled>
                <option value="">Sélectionnez d’abord un pays</option>
            </select>
            <p class="mt-2 text-xs text-gray-500">Le type de visa se charge automatiquement selon le pays.</p>
            <!-- Spinner pour loading WOW -->
            <div id="visa-loading" class="hidden absolute right-3 top-10 text-secondary animate-spin">
                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24">
                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                </svg>
            </div>
            <!-- Message d'erreur -->
            <p id="visa-error" class="mt-2 text-xs text-red-500 hidden"></p>
        </div>

        <div class="grid md:grid-cols-2 gap-6">
            <div class="relative">
                <label for="travel_date" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2 flex items-center gap-2">
                    <svg class="w-4 h-4 text-secondary" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                    </svg>
                    Date de voyage prévue *
                </label>
                <input type="date" id="travel_date" name="travel_date" value="{{ old('travel_date') }}"
                       class="w-full px-4 py-3 border border-gray-300 dark:border-gray-700 rounded-lg focus:ring-2 focus:ring-secondary focus:border-secondary transition-all duration-300"
                       required>
            </div>
            <div class="relative">
                <label for="duration" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2 flex items-center gap-2">
                    <svg class="w-4 h-4 text-secondary" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                    Durée du séjour (jours)
                </label>
                <input type="number" id="duration" name="duration" value="{{ old('duration') }}" min="1" max="365"
                       class="w-full px-4 py-3 border border-gray-300 dark:border-gray-700 rounded-lg focus:ring-2 focus:ring-secondary focus:border-secondary transition-all duration-300"
                       placeholder="Ex: 30">
            </div>
        </div>

        <div class="relative">
            <label for="purpose" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2 flex items-center gap-2">
                <svg class="w-4 h-4 text-secondary" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 8h10M7 12h4m1 8l-4-4H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-3l-4 4z"></path>
                </svg>
                Objet du voyage
            </label>
            <textarea id="purpose" name="purpose" rows="3"
                      class="w-full px-4 py-3 border border-gray-300 dark:border-gray-700 rounded-lg focus:ring-2 focus:ring-secondary focus:border-secondary transition-all duration-300"
                      placeholder="Décrivez brièvement l'objet de votre voyage...">{{ old('purpose') }}</textarea>
        </div>
    </div>

    <div class="flex justify-between items-center animate-slide-up delay-300">
        <a href="{{ route('user.dashboard') }}"
           class="px-6 py-3 border-2 border-gray-300 dark:border-gray-700 text-gray-700 dark:text-gray-300 rounded-lg font-semibold hover:bg-gray-50 dark:hover:bg-gray-800 transition hover:scale-105">
            Annuler
        </a>

        <button type="submit"
                class="bg-secondary text-white px-8 py-3 rounded-lg font-semibold hover:bg-secondary/90 transition shadow-md hover:shadow-lg hover:scale-105">
            Créer le dossier
        </button>
    </div>
</form>

<script>
document.addEventListener('DOMContentLoaded', async function() {
    // Animation progress bar WOW
    document.querySelector('.animate-progress').style.width = '25%';

    // min date = tomorrow
    const travelDate = document.getElementById('travel_date');
    const tomorrow = new Date();
    tomorrow.setDate(tomorrow.getDate() + 1);
    const minDate = tomorrow.toISOString().split('T')[0];
    travelDate.min = minDate;
    if (!travelDate.value) {
        const twoWeeks = new Date();
        twoWeeks.setDate(twoWeeks.getDate() + 14);
        travelDate.value = twoWeeks.toISOString().split('T')[0];
    }

    const countrySelect = document.getElementById('country_id');
    const visaTypeSelect = document.getElementById('visa_type_id');
    const visaLoading = document.getElementById('visa-loading');
    const visaError = document.getElementById('visa-error');

    async function loadVisaTypes(countryId, selectedId = null) {
        visaTypeSelect.innerHTML = '<option value="">Chargement...</option>';
        visaTypeSelect.disabled = true;
        visaLoading.classList.remove('hidden'); // Show spinner
        visaError.classList.add('hidden');

        if (!countryId) {
            visaTypeSelect.innerHTML = '<option value="">Sélectionnez d’abord un pays</option>';
            visaLoading.classList.add('hidden');
            return;
        }

        try {
            const res = await fetch(`/api/countries/${countryId}/visa-types`);
            if (!res.ok) {
                throw new Error('Erreur API: ' + res.status);
            }
            const data = await res.json();

            visaTypeSelect.innerHTML = '<option value="">Sélectionnez un type</option>';
            (data || []).forEach(v => {
                const opt = document.createElement('option');
                opt.value = v.id;
                opt.textContent = v.name_fr ?? v.name_en ?? v.code ?? ('Visa #' + v.id);
                if (selectedId && String(selectedId) === String(v.id)) opt.selected = true;
                visaTypeSelect.appendChild(opt);
            });

            visaTypeSelect.disabled = false;
            visaLoading.classList.add('hidden'); // Hide spinner
        } catch (error) {
            console.error('Erreur chargement types visa:', error);
            visaTypeSelect.innerHTML = '<option value="">Erreur de chargement</option>';
            visaError.textContent = 'Impossible de charger les types de visa. Vérifiez votre connexion ou contactez le support.';
            visaError.classList.remove('hidden');
            visaLoading.classList.add('hidden');
        }
    }

    // change country => reload visa types
    countrySelect.addEventListener('change', () => {
        loadVisaTypes(countrySelect.value);
    });

    // initial load (old value)
    const oldCountry = "{{ old('country_id') }}";
    const oldVisaType = "{{ old('visa_type_id') }}";
    if (oldCountry) {
        countrySelect.value = oldCountry;
        await loadVisaTypes(oldCountry, oldVisaType);
    }
});
</script>
</div>

<!-- Ajout d'un style global pour animations WOW -->
<style>
    @keyframes fadeIn { from { opacity: 0; } to { opacity: 1; } }
    @keyframes slideUp { from { transform: translateY(20px); opacity: 0; } to { transform: translateY(0); opacity: 1; } }
    @keyframes pulseSlow { 0%, 100% { opacity: 0.2; } 50% { opacity: 0.4; } }
    .animate-fade-in { animation: fadeIn 0.8s ease-out; }
    .animate-slide-up { animation: slideUp 0.6s ease-out; }
    .delay-100 { animation-delay: 0.1s; }
    .delay-200 { animation-delay: 0.2s; }
    .delay-300 { animation-delay: 0.3s; }
    .animate-pulse-slow { animation: pulseSlow 3s infinite; }
    .animate-progress { transition: width 1s ease-in-out; }
</style>
@endsection