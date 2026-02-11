@extends('frontend')

@section('title', 'Nouvelle demande – VizaFlow')
@section('page_title', 'Créer une nouvelle demande de visa')
@section('page_subtitle', 'Commencez votre démarche en quelques étapes simples')

@section('content')
<div class="max-w-4xl mx-auto">
    <!-- Progress indicator -->
    <div class="mb-8">
        <div class="flex items-center justify-between mb-2">
            <span class="text-sm font-medium text-secondary">Étape 1 sur 4</span>
            <span class="text-sm text-gray-500">Création du dossier</span>
        </div>
        <div class="w-full bg-gray-200 rounded-full h-2">
            <div class="bg-secondary h-2 rounded-full" style="width: 25%"></div>
        </div>
    </div>
    
    <div class="bg-white dark:bg-gray-900 rounded-2xl shadow-lg p-6 md:p-8">
        <h2 class="text-xl font-bold text-gray-900 dark:text-white mb-6">
            Informations principales
        </h2>
        
        <form method="POST" action="{{ route('user.applications.store') }}" class="space-y-8">
    @csrf

    <div class="bg-white dark:bg-gray-900 rounded-2xl shadow-lg p-6 space-y-6">

        {{-- ✅ Agence obligatoire --}}
        <div>
            <label for="agency_id" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                Agence EMYO Facilitator *
            </label>
            <select id="agency_id" name="agency_id"
                    class="w-full px-4 py-3 border border-gray-300 dark:border-gray-700 rounded-lg focus:ring-2 focus:ring-secondary focus:border-secondary"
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
        <div>
            <label for="country_id" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                Pays de destination *
            </label>
            <select id="country_id" name="country_id"
                    class="w-full px-4 py-3 border border-gray-300 dark:border-gray-700 rounded-lg focus:ring-2 focus:ring-secondary focus:border-secondary"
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
        <div>
            <label for="visa_type_id" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                Type de visa *
            </label>
            <select id="visa_type_id" name="visa_type_id"
                    class="w-full px-4 py-3 border border-gray-300 dark:border-gray-700 rounded-lg focus:ring-2 focus:ring-secondary focus:border-secondary"
                    required disabled>
                <option value="">Sélectionnez d’abord un pays</option>
            </select>
            <p class="mt-2 text-xs text-gray-500">Le type de visa se charge automatiquement selon le pays.</p>
        </div>

        {{-- Travel details --}}
        <div class="grid md:grid-cols-2 gap-6">
            <div>
                <label for="travel_date" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                    Date de voyage prévue *
                </label>
                <input type="date"
                       id="travel_date"
                       name="travel_date"
                       value="{{ old('travel_date') }}"
                       class="w-full px-4 py-3 border border-gray-300 dark:border-gray-700 rounded-lg focus:ring-2 focus:ring-secondary focus:border-secondary"
                       required>
            </div>

            <div>
                <label for="duration" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                    Durée du séjour (jours)
                </label>
                <input type="number"
                       id="duration"
                       name="duration"
                       value="{{ old('duration') }}"
                       min="1" max="365"
                       class="w-full px-4 py-3 border border-gray-300 dark:border-gray-700 rounded-lg focus:ring-2 focus:ring-secondary focus:border-secondary"
                       placeholder="Ex: 30">
            </div>
        </div>

        <div>
            <label for="purpose" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                Objet du voyage
            </label>
            <textarea id="purpose"
                      name="purpose"
                      rows="3"
                      class="w-full px-4 py-3 border border-gray-300 dark:border-gray-700 rounded-lg focus:ring-2 focus:ring-secondary focus:border-secondary"
                      placeholder="Décrivez brièvement l'objet de votre voyage...">{{ old('purpose') }}</textarea>
        </div>
    </div>

    <div class="flex justify-between items-center">
        <a href="{{ route('user.dashboard') }}"
           class="px-6 py-3 border-2 border-gray-300 dark:border-gray-700 text-gray-700 dark:text-gray-300 rounded-lg font-semibold hover:bg-gray-50 dark:hover:bg-gray-800 transition">
            Annuler
        </a>

        <button type="submit"
                class="bg-secondary text-white px-8 py-3 rounded-lg font-semibold hover:bg-secondary/90 transition shadow-md hover:shadow-lg">
            Créer le dossier
        </button>
    </div>
</form>

<script>
document.addEventListener('DOMContentLoaded', async function() {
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

    async function loadVisaTypes(countryId, selectedId = null) {
        visaTypeSelect.innerHTML = '<option value="">Chargement...</option>';
        visaTypeSelect.disabled = true;

        if (!countryId) {
            visaTypeSelect.innerHTML = '<option value="">Sélectionnez d’abord un pays</option>';
            return;
        }

        // Endpoint déjà présent dans ton projet : /api/countries/{country}/visa-types
        const res = await fetch(`/api/countries/${countryId}/visa-types`);
        const data = await res.json();

        visaTypeSelect.innerHTML = '<option value="">Sélectionnez un type</option>';
        (data || []).forEach(v => {
            const opt = document.createElement('option');
            opt.value = v.id;
            opt.textContent = v.name ?? v.slug ?? ('Visa #' + v.id);
            if (selectedId && String(selectedId) === String(v.id)) opt.selected = true;
            visaTypeSelect.appendChild(opt);
        });

        visaTypeSelect.disabled = false;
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

            @csrf
            
            <!-- Country Selection -->
            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-3">
                    Pays de destination *
                </label>
                <div class="grid md:grid-cols-3 gap-4">
                    <label class="relative">
                        <input type="radio" name="country" value="FR" class="sr-only peer" required>
                        <div class="cursor-pointer border-2 border-gray-300 dark:border-gray-700 rounded-xl p-4 text-center transition-all peer-checked:border-secondary peer-checked:bg-secondary/5">
                            <div class="text-3xl mb-2">🇫🇷</div>
                            <div class="font-semibold">France</div>
                            <div class="text-sm text-gray-500">Traitement: 15-20 jours</div>
                        </div>
                    </label>
                    
                    <label class="relative">
                        <input type="radio" name="country" value="BE" class="sr-only peer">
                        <div class="cursor-pointer border-2 border-gray-300 dark:border-gray-700 rounded-xl p-4 text-center transition-all peer-checked:border-secondary peer-checked:bg-secondary/5">
                            <div class="text-3xl mb-2">🇧🇪</div>
                            <div class="font-semibold">Belgique</div>
                            <div class="text-sm text-gray-500">Traitement: 10-15 jours</div>
                        </div>
                    </label>
                    
                    <label class="relative">
                        <input type="radio" name="country" value="CA" class="sr-only peer">
                        <div class="cursor-pointer border-2 border-gray-300 dark:border-gray-700 rounded-xl p-4 text-center transition-all peer-checked:border-secondary peer-checked:bg-secondary/5">
                            <div class="text-3xl mb-2">🇨🇦</div>
                            <div class="font-semibold">Canada</div>
                            <div class="text-sm text-gray-500">Traitement: 20-30 jours</div>
                        </div>
                    </label>
                </div>
            </div>
            
            <!-- Visa Type -->
            <div>
                <label for="visa_type" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                    Type de visa *
                </label>
                <select id="visa_type" name="visa_type" 
                        class="w-full px-4 py-3 border border-gray-300 dark:border-gray-700 rounded-lg focus:ring-2 focus:ring-secondary focus:border-secondary" required>
                    <option value="">Sélectionnez un type de visa</option>
                    <option value="court_sejour_tourisme">Court séjour - Tourisme (max 90 jours)</option>
                    <option value="court_sejour_affaires">Court séjour - Affaires</option>
                    <option value="long_sejour_etudes">Long séjour - Études</option>
                    <option value="long_sejour_travail">Long séjour - Travail</option>
                    <option value="visa_visite_famille">Visa visite familiale</option>
                    <option value="transit_aeroport">Transit aéroport</option>
                </select>
            </div>
            
            <!-- Travel Dates -->
            <div class="grid md:grid-cols-2 gap-6">
                <div>
                    <label for="travel_date" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                        Date de voyage prévue *
                    </label>
                    <input type="date" 
                           id="travel_date" 
                           name="travel_date" 
                           min="{{ date('Y-m-d', strtotime('+1 day')) }}"
                           class="w-full px-4 py-3 border border-gray-300 dark:border-gray-700 rounded-lg focus:ring-2 focus:ring-secondary focus:border-secondary"
                           required>
                </div>
                
                <div>
                    <label for="duration" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                        Durée du séjour (jours) *
                    </label>
                    <input type="number" 
                           id="duration" 
                           name="duration" 
                           min="1" 
                           max="365"
                           class="w-full px-4 py-3 border border-gray-300 dark:border-gray-700 rounded-lg focus:ring-2 focus:ring-secondary focus:border-secondary"
                           placeholder="Ex: 30"
                           required>
                </div>
            </div>
            
            <!-- Purpose -->
            <div>
                <label for="purpose" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                    Objet du voyage *
                </label>
                <textarea id="purpose" 
                          name="purpose" 
                          rows="3"
                          class="w-full px-4 py-3 border border-gray-300 dark:border-gray-700 rounded-lg focus:ring-2 focus:ring-secondary focus:border-secondary"
                          placeholder="Décrivez brièvement l'objet de votre voyage..."
                          required></textarea>
            </div>
            
            <!-- Documents Notice -->
            <div class="bg-blue-50 dark:bg-blue-900/20 border border-blue-200 dark:border-blue-800 rounded-xl p-4">
                <div class="flex items-start gap-3">
                    <svg class="w-5 h-5 text-blue-600 dark:text-blue-400 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                    <div>
                        <h4 class="font-semibold text-blue-800 dark:text-blue-300 mb-1">
                            Documents requis
                        </h4>
                        <p class="text-sm text-blue-700 dark:text-blue-400">
                            Après création de votre dossier, vous devrez fournir :
                            passeport valide, photo d'identité, justificatifs financiers,
                            et autres documents selon le type de visa.
                        </p>
                    </div>
                </div>
            </div>
            
            <!-- Actions -->
            <div class="flex flex-col-reverse md:flex-row justify-between gap-4 pt-6">
                <a href="{{ route('front.home') }}" 
                   class="px-6 py-3 border-2 border-gray-300 dark:border-gray-700 text-gray-700 dark:text-gray-300 rounded-lg font-semibold hover:bg-gray-50 dark:hover:bg-gray-800 text-center transition">
                    Annuler
                </a>
                
                <div class="flex gap-4">
                    <button type="button" 
                            onclick="window.history.back()"
                            class="px-6 py-3 border-2 border-primary text-primary rounded-lg font-semibold hover:bg-primary/10 transition">
                        Précédent
                    </button>
                    
                    <button type="submit" 
                            class="bg-secondary text-white px-8 py-3 rounded-lg font-semibold hover:bg-secondary/90 transition shadow-md hover:shadow-lg">
                        Créer le dossier
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Auto-calculate min date for travel
    const tomorrow = new Date();
    tomorrow.setDate(tomorrow.getDate() + 1);
    document.getElementById('travel_date').min = tomorrow.toISOString().split('T')[0];
    
    // Update duration max based on visa type
    document.getElementById('visa_type').addEventListener('change', function() {
        const visaType = this.value;
        const durationInput = document.getElementById('duration');
        
        if (visaType.includes('court_sejour')) {
            durationInput.max = 90;
            durationInput.placeholder = "Max 90 jours";
        } else if (visaType.includes('long_sejour')) {
            durationInput.max = 365;
            durationInput.placeholder = "Jusqu'à 365 jours";
        }
    });
});
</script>
@endsection