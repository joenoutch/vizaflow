@extends('frontend')

@section('title', 'Suivre ma demande – VizaFlow')

@section('hero')
<div class="py-6 relative overflow-hidden">
    <!-- Fond WOW -->
    <div class="absolute inset-0 bg-gradient-to-r from-indigo-500 to-emerald-500 opacity-20 animate-pulse-slow"></div>

    <h1 class="text-3xl md:text-4xl font-extrabold tracking-tight">
        Suivre ma demande
    </h1>
    <p class="mt-3 text-base md:text-lg text-white/90 max-w-3xl">
        Entrez la référence de votre dossier pour consulter l'avancement en temps réel, comme sur TLSContact.
    </p>
</div>
@endsection

@section('content')
<div class="max-w-md mx-auto bg-white dark:bg-gray-900 rounded-2xl shadow-lg p-6 space-y-6">
    <form method="POST" action="{{ route('front.applications.suivi.check') }}">
        @csrf

        <div class="relative">
            <label for="reference" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2 flex items-center gap-2">
                <svg class="w-4 h-4 text-secondary" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                </svg>
                Référence du dossier *
            </label>
            <input type="text" id="reference" name="reference" value="{{ old('reference') }}"
                   class="w-full px-4 py-3 border border-gray-300 dark:border-gray-700 rounded-lg focus:ring-2 focus:ring-secondary focus:border-secondary"
                   placeholder="Ex: VF-ABC-0001" required>
        </div>

        <button type="submit" class="w-full bg-secondary text-white px-6 py-3 rounded-lg font-semibold hover:bg-secondary/90 transition shadow-md hover:shadow-lg">
            Consulter le suivi
        </button>
    </form>
</div>
@endsection