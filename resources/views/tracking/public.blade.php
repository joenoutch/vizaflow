@extends('frontend')

@section('title', 'Suivi de dossier – VizaFlow')
@section('page_title', 'Suivre ma demande')
@section('page_subtitle', 'Entrez votre référence pour suivre l’évolution de votre dossier')

@section('content')
<div class="max-w-4xl mx-auto">
    <div class="bg-white dark:bg-gray-900 rounded-2xl shadow-lg p-6 md:p-8">
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-8">
            <div>
                <h2 class="text-2xl font-bold text-gray-900 dark:text-white">
                    Suivi de votre dossier
                </h2>
                <p class="text-gray-600 dark:text-gray-300 mt-1">
                    Renseignez la référence de votre demande (ex: VF-ABC-0001)
                </p>
            </div>

            @php
                // ✅ Fallback intelligent : si la route publique n'existe pas,
                // on redirige vers la création dans l'espace utilisateur (protégé par auth).
                $createRoute = \Illuminate\Support\Facades\Route::has('visa.request.create')
                    ? route('visa.request.create')
                    : (\Illuminate\Support\Facades\Route::has('user.applications.create')
                        ? route('user.applications.create')
                        : url('/mon-espace/demande/nouvelle'));
            @endphp

            <a href="{{ $createRoute }}"
               class="inline-flex items-center gap-2 bg-secondary text-white px-5 py-3 rounded-lg font-semibold hover:bg-secondary/90 transition shadow-md">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                </svg>
                Créer un nouveau dossier
            </a>
        </div>

        @if(session('error'))
            <div class="mb-6 rounded-xl border border-red-300 bg-red-50 text-red-800 px-4 py-3 text-sm">
                {{ session('error') }}
            </div>
        @endif

        <form method="POST" action="{{ route('front.applications.suivi.check') }}" class="space-y-6">
            @csrf

            <div>
                <label for="reference" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                    Référence du dossier *
                </label>
                <input
                    type="text"
                    id="reference"
                    name="reference"
                    value="{{ old('reference') }}"
                    placeholder="Ex: VF-ABC-0001"
                    class="w-full px-4 py-3 border border-gray-300 dark:border-gray-700 rounded-lg focus:ring-2 focus:ring-secondary focus:border-secondary"
                    required
                >
                @error('reference')
                    <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div class="flex items-center justify-between flex-wrap gap-3">
                <a href="{{ url('/') }}"
                   class="px-5 py-3 border-2 border-gray-300 dark:border-gray-700 text-gray-700 dark:text-gray-300 rounded-lg font-semibold hover:bg-gray-50 dark:hover:bg-gray-800 transition">
                    Retour à l'accueil
                </a>

                <button type="submit"
                        class="bg-primary text-white px-8 py-3 rounded-lg font-semibold hover:bg-primary/90 transition shadow-md hover:shadow-lg">
                    Vérifier le statut
                </button>
            </div>
        </form>

        <div class="mt-10 pt-8 border-t border-gray-200 dark:border-gray-800">
            <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-3">
                Besoin d’aide ?
            </h3>
            <p class="text-gray-600 dark:text-gray-300 text-sm">
                Si vous avez perdu votre référence, connectez-vous à votre espace et consultez vos dossiers.
            </p>
            <div class="mt-4">
                <a href="{{ route('account.show') }}"
                   class="inline-flex items-center gap-2 text-secondary font-semibold hover:text-secondary/80 transition">
                    Accéder à mon compte
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path>
                    </svg>
                </a>
            </div>
        </div>
    </div>
</div>
@endsection
