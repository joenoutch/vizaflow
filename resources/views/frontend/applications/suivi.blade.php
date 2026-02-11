@extends('frontend')

@section('title', 'Suivre ma demande – VizaFlow')

@section('hero')
    <div class="py-6">
        <h1 class="text-3xl md:text-4xl font-extrabold tracking-tight">Suivre ma demande</h1>
        <p class="mt-3 text-white/90 max-w-3xl">
            Saisissez votre numéro de dossier et votre nom pour consulter l’état d’avancement.
        </p>
    </div>
@endsection

@section('content')
<div class="grid lg:grid-cols-2 gap-8 items-start">

    {{-- FORM CARD --}}
    <section class="rounded-2xl border border-gray-200 dark:border-gray-800 bg-white dark:bg-gray-900 shadow-sm overflow-hidden">
        <div class="p-6 border-b border-gray-200 dark:border-gray-800">
            <h2 class="text-lg font-bold">Vérifier un dossier</h2>
            <p class="text-sm text-gray-600 dark:text-gray-300 mt-1">
                Exemple: <span class="font-semibold">VF-2026-000123</span>
            </p>
        </div>

        <form method="POST" action="{{ route('front.applications.suivi.check') }}" class="p-6 space-y-5">
            @csrf

            <div>
                <label class="text-sm font-medium">Numéro de dossier</label>
                <input
                    type="text"
                    name="reference"
                    value="{{ old('reference') }}"
                    placeholder="VF-2026-000123"
                    class="mt-2 w-full rounded-xl border border-gray-200 dark:border-gray-800 bg-white dark:bg-gray-950 px-4 py-3
                           focus:ring-2 focus:ring-secondary/40 focus:border-secondary transition"
                    required
                >
                @error('reference')
                    <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label class="text-sm font-medium">Nom (tel qu’écrit sur le dossier)</label>
                <input
                    type="text"
                    name="last_name"
                    value="{{ old('last_name') }}"
                    placeholder="NOUTCH"
                    class="mt-2 w-full rounded-xl border border-gray-200 dark:border-gray-800 bg-white dark:bg-gray-950 px-4 py-3
                           focus:ring-2 focus:ring-secondary/40 focus:border-secondary transition"
                    required
                >
                @error('last_name')
                    <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <button
                type="submit"
                class="w-full inline-flex items-center justify-center gap-2 rounded-xl bg-primary text-white font-semibold px-5 py-3
                       hover:bg-primary/90 shadow-sm transition"
            >
                Vérifier le statut
                <span aria-hidden="true">→</span>
            </button>

            <div class="text-xs text-gray-500 dark:text-gray-400">
                Astuce : si ça ne marche pas, vérifie les espaces, tirets, et l’orthographe du nom.
            </div>
        </form>
    </section>

    {{-- RESULT / HELP CARD --}}
    <aside class="rounded-2xl border border-gray-200 dark:border-gray-800 bg-white dark:bg-gray-900 shadow-sm p-6">
        @isset($application)
            <div class="flex items-start justify-between gap-3">
                <div>
                    <h3 class="text-lg font-bold">Résultat</h3>
                    <p class="text-sm text-gray-600 dark:text-gray-300">
                        Dossier: <span class="font-semibold">{{ $application->reference ?? '—' }}</span>
                    </p>
                </div>

                <span class="inline-flex items-center rounded-full px-3 py-1 text-xs font-semibold
                             bg-secondary/10 text-secondary">
                    {{ $application->status_label ?? ($application->status ?? 'En cours') }}
                </span>
            </div>

            <div class="mt-5 space-y-3">
                <div class="rounded-xl border border-gray-200 dark:border-gray-800 p-4">
                    <div class="text-xs text-gray-500 dark:text-gray-400">Dernière mise à jour</div>
                    <div class="font-semibold">
                        {{ optional($application->updated_at)->format('d/m/Y H:i') ?? '—' }}
                    </div>
                </div>

                {{-- Mini timeline (si tu as timeline en JSON) --}}
                @if(!empty($application->timeline) && is_array($application->timeline))
                    <div class="rounded-xl border border-gray-200 dark:border-gray-800 p-4">
                        <div class="font-semibold mb-3">Étapes</div>
                        <ol class="space-y-2 text-sm">
                            @foreach($application->timeline as $step)
                                <li class="flex gap-2">
                                    <span class="mt-1 h-2 w-2 rounded-full bg-secondary"></span>
                                    <div>
                                        <div class="font-medium">{{ $step['label'] ?? 'Étape' }}</div>
                                        <div class="text-xs text-gray-500 dark:text-gray-400">
                                            {{ $step['date'] ?? '' }}
                                        </div>
                                    </div>
                                </li>
                            @endforeach
                        </ol>
                    </div>
                @else
                    <div class="rounded-xl border border-gray-200 dark:border-gray-800 p-4 text-sm text-gray-600 dark:text-gray-300">
                        Le dossier a été trouvé. Prochaine étape : consulter les détails dans <span class="font-semibold">Mon espace</span> si nécessaire.
                    </div>
                @endif
            </div>
        @else
            <h3 class="text-lg font-bold">Besoin d’aide ?</h3>
            <p class="text-sm text-gray-600 dark:text-gray-300 mt-2">
                Le numéro de dossier se trouve sur votre reçu / confirmation après soumission.
            </p>

            <div class="mt-4 rounded-xl bg-secondary/10 text-secondary p-4 text-sm">
                Conseil : utilise le format exact (majuscules, tirets).
            </div>

            <div class="mt-4 text-sm">
                <a href="{{ url('/aide') }}" class="text-primary hover:text-secondary font-semibold transition">
                    Voir la FAQ →
                </a>
            </div>
        @endisset
    </aside>

</div>
@endsection
