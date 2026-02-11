@extends('frontend')

@section('title', 'Suivi de votre demande')

@section('hero')
<h1 class="text-3xl md:text-4xl font-extrabold tracking-tight">
    Suivi de votre demande : {{ $application->reference }}
</h1>
<p class="mt-3 text-base md:text-lg text-white/90">
    Statut actuel : {{ ucfirst($application->status) }}
</p>
@endsection

@section('content')
<div class="max-w-4xl mx-auto bg-white dark:bg-gray-900 rounded-2xl shadow-lg p-6">
    <div class="space-y-4">
        <p>Statut : {{ $application->status }}</p>
        <p>Date de création : {{ $application->created_at->format('d/m/Y') }}</p>
        <!-- Ajoute plus de détails comme étapes, etc. -->
    </div>
</div>
@endsection