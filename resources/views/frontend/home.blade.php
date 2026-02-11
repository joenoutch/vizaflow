@extends('frontend')

@section('title', ($section?->title ?? 'Accueil') . ' – VizaFlow')

@section('hero')
    <div class="py-6">
        <h1 class="text-3xl md:text-4xl font-extrabold tracking-tight">
            {{ $heroTitle ?? 'Bienvenue sur VizaFlow' }}
        </h1>
        <p class="mt-3 text-base md:text-lg text-white/90 max-w-3xl">
            {{ $heroSubtitle ?? 'Votre plateforme moderne pour suivre et gérer vos demandes de visa.' }}
        </p>

        <div class="mt-6 flex flex-wrap gap-3">
            <a href="{{ url('/visa/demande') }}"
               class="inline-flex items-center justify-center rounded-lg bg-white text-indigo-700 font-semibold px-5 py-3 shadow hover:opacity-95">
                Commencer ma demande
            </a>
            <a href="{{ url('/applications/suivi') }}"
               class="inline-flex items-center justify-center rounded-lg border border-white/70 text-white font-semibold px-5 py-3 hover:bg-white/10">
                Suivre ma demande
            </a>
        </div>
    </div>
@endsection

@section('content')
    @php
        $byPos = collect($modules ?? [])->groupBy('position');
        $renderPos = function(string $pos) use ($byPos) {
            $mods = $byPos->get($pos, collect());
            if ($mods->isEmpty()) return;
            foreach ($mods as $m) {
                echo $m->content; // ton contenu est déjà du HTML
            }
        };
    @endphp

    {{-- Si tu veux injecter des modules dans le hero depuis la DB (position = hero), décommente : --}}
    {{-- {!! $renderPos('hero') !!} --}}

    <div class="space-y-10">
        <div>
            {!! (function() use ($renderPos) { ob_start(); $renderPos('home-top'); return ob_get_clean(); })() !!}
        </div>

        <div>
            {!! (function() use ($renderPos) { ob_start(); $renderPos('home-middle'); return ob_get_clean(); })() !!}
        </div>

        <div>
            {!! (function() use ($renderPos) { ob_start(); $renderPos('home-bottom'); return ob_get_clean(); })() !!}
        </div>
    </div>
@endsection
