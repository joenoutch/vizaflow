@extends('frontend')

@section('title', 'Centres partenaires – VizaFlow')

@section('hero')
<div class="py-6 relative overflow-hidden">
    <div class="absolute inset-0 bg-gradient-to-r from-indigo-500 to-emerald-500 opacity-20 animate-pulse-slow"></div>

    <h1 class="text-3xl md:text-4xl font-extrabold tracking-tight">
        Centres partenaires
    </h1>
    <p class="mt-3 text-base md:text-lg text-white/90 max-w-3xl">
        Trouvez le centre le plus proche pour déposer votre dossier ou prendre rendez-vous.
    </p>
</div>
@endsection

@section('content')
<div class="max-w-4xl mx-auto space-y-8">
    @foreach($centres as $centre)
        <div class="bg-white dark:bg-gray-900 rounded-2xl shadow-lg p-6 flex flex-col md:flex-row gap-6">
            <div class="flex-1">
                <h3 class="text-xl font-bold mb-2">{{ $centre['name'] }}</h3>
                <p class="text-gray-600 dark:text-gray-300 mb-1">{{ $centre['address'] }}</p>
                <p class="text-gray-600 dark:text-gray-300 mb-1">Téléphone : {{ $centre['phone'] }}</p>
                <p class="text-gray-600 dark:text-gray-300 mb-1">Email : {{ $centre['email'] }}</p>
                <p class="text-gray-600 dark:text-gray-300">Horaires : {{ $centre['hours'] }}</p>
            </div>
            <div class="md:w-1/3">
                <!-- Placeholder pour une map (ex. Google Maps embed) -->
                <div class="h-32 bg-gray-200 rounded-lg flex items-center justify-center text-gray-500">
                    Carte (à intégrer)
                </div>
            </div>
        </div>
    @endforeach
</div>
@endsection