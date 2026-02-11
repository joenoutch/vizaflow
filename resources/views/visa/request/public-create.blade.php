@extends('frontend')

@section('title', 'Nouvelle demande – VizaFlow')
@section('page_title', 'Commencer une nouvelle demande')
@section('page_subtitle', 'Créez votre dossier de visa en toute simplicité')

@section('content')
<div class="max-w-4xl mx-auto">
    <div class="bg-white dark:bg-gray-900 rounded-2xl shadow-lg p-6 md:p-8 mb-8">
        <div class="text-center mb-8">
            <div class="inline-flex items-center justify-center w-16 h-16 bg-secondary/10 rounded-full mb-4">
                <svg class="w-8 h-8 text-secondary" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path>
                </svg>
            </div>
            <h1 class="text-2xl font-bold text-gray-900 dark:text-white mb-2">
                Commencez votre demande de visa
            </h1>
            <p class="text-gray-600 dark:text-gray-300">
                Créez votre dossier en quelques minutes, puis complétez-le à votre rythme
            </p>
        </div>
        
        <div class="grid md:grid-cols-2 gap-8 items-start">
            <!-- Left: Quick start form -->
            <div>
                <form method="POST" action="{{ route('visa.request.store') }}" class="space-y-6">
                    @csrf
                    
                    <div>
                        <label for="country" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                            Pays de destination *
                        </label>
                        <select id="country" name="country" 
                                class="w-full px-4 py-3 border border-gray-300 dark:border-gray-700 rounded-lg focus:ring-2 focus:ring-secondary focus:border-secondary" required>
                            <option value="">Sélectionnez un pays</option>
                            <option value="FR">France</option>
                            <option value="BE">Belgique</option>
                            <option value="CA">Canada</option>
                            <option value="DE">Allemagne</option>
                            <option value="IT">Italie</option>
                            <option value="ES">Espagne</option>
                            <option value="US">États-Unis</option>
                            <option value="GB">Royaume-Uni</option>
                        </select>
                    </div>
                    
                    <div>
                        <label for="visa_type" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                            Type de visa *
                        </label>
                        <select id="visa_type" name="visa_type" 
                                class="w-full px-4 py-3 border border-gray-300 dark:border-gray-700 rounded-lg focus:ring-2 focus:ring-secondary focus:border-secondary" required>
                            <option value="">Sélectionnez un type</option>
                            <option value="tourist">Tourisme</option>
                            <option value="business">Affaires</option>
                            <option value="student">Études</option>
                            <option value="work">Travail</option>
                            <option value="family">Visite familiale</option>
                            <option value="transit">Transit</option>
                        </select>
                    </div>
                    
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
                    
                    <button type="submit" 
                            class="w-full bg-secondary text-white px-6 py-4 rounded-lg font-semibold hover:bg-secondary/90 transition shadow-md hover:shadow-lg">
                        Commencer ma demande
                    </button>
                    
                    <p class="text-sm text-gray-500 text-center">
                        Vous serez redirigé vers la création de compte pour finaliser
                    </p>
                </form>
            </div>
            
            <!-- Right: Benefits & Info -->
            <div class="space-y-6">
                <div class="bg-primary/5 border border-primary/20 rounded-xl p-5">
                    <h3 class="font-semibold text-primary mb-3">Pourquoi créer un compte ?</h3>
                    <ul class="space-y-2 text-sm">
                        <li class="flex items-start gap-2">
                            <svg class="w-4 h-4 text-secondary mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                            </svg>
                            <span>Suivez l'avancement de votre dossier en temps réel</span>
                        </li>
                        <li class="flex items-start gap-2">
                            <svg class="w-4 h-4 text-secondary mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                            </svg>
                            <span>Recevez des notifications à chaque étape</span>
                        </li>
                        <li class="flex items-start gap-2">
                            <svg class="w-4 h-4 text-secondary mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                            </svg>
                            <span>Accédez à votre historique de demandes</span>
                        </li>
                        <li class="flex items-start gap-2">
                            <svg class="w-4 h-4 text-secondary mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                            </svg>
                            <span>Téléchargez vos documents en toute sécurité</span>
                        </li>
                    </ul>
                </div>
                
                <div class="border border-gray-200 dark:border-gray-800 rounded-xl p-5">
                    <h3 class="font-semibold text-gray-900 dark:text-white mb-3">Déjà un compte ?</h3>
                    <p class="text-sm text-gray-600 dark:text-gray-300 mb-4">
                        Connectez-vous pour accéder à vos dossiers existants ou en créer de nouveaux.
                    </p>
                    <a href="{{ route('account.show') }}" 
                       class="block text-center border-2 border-primary text-primary px-4 py-3 rounded-lg font-semibold hover:bg-primary/10 transition">
                        Se connecter
                    </a>
                </div>
                
                <div class="text-sm text-gray-500">
                    <p class="font-semibold mb-1">Information importante :</p>
                    <p>VizaFlow est une plateforme de gestion de dossiers. Les décisions finales relèvent des autorités consulaires des pays concernés.</p>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Process Steps -->
    <div class="bg-white dark:bg-gray-900 rounded-2xl shadow-lg p-6">
        <h2 class="text-xl font-bold text-gray-900 dark:text-white mb-6 text-center">
            Le processus en 4 étapes
        </h2>
        
        <div class="grid md:grid-cols-4 gap-6">
            <div class="text-center">
                <div class="w-12 h-12 bg-secondary/10 rounded-full flex items-center justify-center mx-auto mb-3">
                    <span class="text-secondary font-bold">1</span>
                </div>
                <h3 class="font-semibold mb-2">Création</h3>
                <p class="text-sm text-gray-600 dark:text-gray-300">
                    Remplissez le formulaire initial et créez votre compte
                </p>
            </div>
            
            <div class="text-center">
                <div class="w-12 h-12 bg-secondary/10 rounded-full flex items-center justify-center mx-auto mb-3">
                    <span class="text-secondary font-bold">2</span>
                </div>
                <h3 class="font-semibold mb-2">Documents</h3>
                <p class="text-sm text-gray-600 dark:text-gray-300">
                    Téléchargez les pièces justificatives requises
                </p>
            </div>
            
            <div class="text-center">
                <div class="w-12 h-12 bg-secondary/10 rounded-full flex items-center justify-center mx-auto mb-3">
                    <span class="text-secondary font-bold">3</span>
                </div>
                <h3 class="font-semibold mb-2">Paiement & RDV</h3>
                <p class="text-sm text-gray-600 dark:text-gray-300">
                    Payez en ligne et prenez rendez-vous
                </p>
            </div>
            
            <div class="text-center">
                <div class="w-12 h-12 bg-secondary/10 rounded-full flex items-center justify-center mx-auto mb-3">
                    <span class="text-secondary font-bold">4</span>
                </div>
                <h3 class="font-semibold mb-2">Suivi</h3>
                <p class="text-sm text-gray-600 dark:text-gray-300">
                    Suivez l'avancement jusqu'à la décision
                </p>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Set min date for travel
    const tomorrow = new Date();
    tomorrow.setDate(tomorrow.getDate() + 1);
    document.getElementById('travel_date').min = tomorrow.toISOString().split('T')[0];
    
    // Set a default date (2 weeks from now)
    const twoWeeks = new Date();
    twoWeeks.setDate(twoWeeks.getDate() + 14);
    document.getElementById('travel_date').value = twoWeeks.toISOString().split('T')[0];
});
</script>
@endsection