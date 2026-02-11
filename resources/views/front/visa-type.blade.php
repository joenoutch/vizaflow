@extends('layouts.front')

@section('title', $page['title'].' – VizaFlow')
@section('hero_title', $page['title'])
@section('hero_subtitle', $page['subtitle'])

@section('hero_cta')
    <a href="{{ url('/visa/demande') }}"
       class="inline-flex items-center justify-center rounded-lg bg-white text-indigo-700 font-semibold px-5 py-3 shadow hover:opacity-95">
        Commencer ma demande
    </a>
    <a href="{{ url('/visa/preparer') }}"
       class="inline-flex items-center justify-center rounded-lg border border-white/70 text-white font-semibold px-5 py-3 hover:bg-white/10">
        Voir la check-list
    </a>
@endsection

@section('content')
    <div class="flex flex-wrap gap-2">
        @foreach($page['tags'] as $tag)
            <span class="text-xs px-3 py-1 rounded-full bg-secondary/10 text-secondary border border-secondary/20">
                {{ $tag }}
            </span>
        @endforeach
    </div>

    <div class="mt-6 grid md:grid-cols-3 gap-4">
        @foreach($page['steps'] as $i => $step)
            <div class="rounded-2xl border border-gray-200 dark:border-gray-800 p-4 hover:shadow-soft transition bg-gradient-to-br from-white to-gray-50 dark:from-gray-900/40 dark:to-gray-900/10">
                <div class="flex items-center gap-3">
                    <div class="h-10 w-10 rounded-xl bg-primary/10 text-primary dark:text-secondary flex items-center justify-center font-extrabold">
                        {{ $i+1 }}
                    </div>
                    <div class="font-semibold text-gray-900 dark:text-gray-100">{{ $step['Titre'] }}</div>
                </div>
                <p class="mt-3 text-sm text-gray-600 dark:text-gray-300">{{ $step['Texte'] }}</p>
            </div>
        @endforeach
    </div>

    <div class="mt-8 rounded-2xl border border-gray-200 dark:border-gray-800 p-5 bg-gradient-to-r from-indigo-50 to-emerald-50 dark:from-gray-900/40 dark:to-gray-900/10">
        <div class="font-semibold text-gray-900 dark:text-gray-100">Conseil pro</div>
        <p class="mt-2 text-sm text-gray-700 dark:text-gray-300">
            VizaFlow vous aide à éviter les incohérences (dates, revenus, hébergement, justificatifs manquants).
            Un dossier “cohérent” est souvent plus fort qu’un dossier “gros”.
        </p>
        <div class="mt-4 flex flex-wrap gap-2">
            <a href="{{ url('/appointments/reservation') }}" class="px-4 py-2 rounded-lg bg-primary text-white text-sm font-semibold hover:bg-primary/90">
                Prendre rendez-vous
            </a>
            <a href="{{ url('/applications/suivi') }}" class="px-4 py-2 rounded-lg border border-gray-200 dark:border-gray-800 text-sm font-semibold hover:bg-white/60 dark:hover:bg-gray-800">
                Suivre ma demande
            </a>
        </div>
    </div>
@endsection

@section('aside')
    <div class="bg-white dark:bg-gray-900/60 border border-gray-200 dark:border-gray-800 rounded-2xl p-5">
        <div class="font-semibold">Ce que vous obtenez</div>
        <ul class="mt-3 space-y-2 text-sm text-gray-600 dark:text-gray-300">
            <li class="flex gap-2"><span>✅</span> Checklist adaptée (pays + type de visa)</li>
            <li class="flex gap-2"><span>✅</span> Modèles de documents à télécharger</li>
            <li class="flex gap-2"><span>✅</span> Suivi centralisé et notifications</li>
        </ul>
    </div>
@endsection