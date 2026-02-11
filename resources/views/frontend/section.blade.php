@extends('frontend')

@php
    use Illuminate\Support\Facades\Route;

    /**
     * safe_route('front.centres', [], '/centres-partenaires')
     * - si la route existe => route()
     * - sinon => fallback URL
     */
    $safe_route = function (string $name, array $params = [], string $fallback = '#') {
        return Route::has($name) ? route($name, $params) : url($fallback);
    };

    // Normalisation des variables possibles venant du contrôleur:
    // selon ton CmsFrontendController@section, tu peux envoyer $section, $page, $content...
    $title = $title ?? ($section->title ?? $page->title ?? 'Information');
    $html  = $html  ?? ($section->content ?? $page->content ?? null);

    // Slug si dispo (utile pour breadcrumb/SEO)
    $slugValue = $slug ?? ($section->slug ?? $page->slug ?? null);
@endphp

@section('title', $title)

@section('content')
    <div class="container mx-auto px-4 py-8">
        {{-- Breadcrumb (safe) --}}
        <nav class="text-sm mb-6">
            <a href="{{ $safe_route('front.home', [], '/') }}" class="text-gray-600 hover:text-gray-900">
                Accueil
            </a>

            <span class="mx-2 text-gray-400">/</span>

            <span class="text-gray-900 font-medium">
                {{ $title }}
            </span>
        </nav>

        <div class="grid lg:grid-cols-12 gap-8">
            {{-- Contenu principal --}}
            <main class="lg:col-span-8">
                <h1 class="text-2xl lg:text-3xl font-bold mb-4">
                    {{ $title }}
                </h1>

                @if($slugValue)
                    <p class="text-xs text-gray-500 mb-6">
                        Réf: {{ $slugValue }}
                    </p>
                @endif

                @if(!empty($html))
                    {{-- Contenu HTML venant du CMS --}}
                    <article class="prose max-w-none">
                        {!! $html !!}
                    </article>
                @else
                    {{-- Fallback si section vide --}}
                    <div class="p-4 rounded border border-yellow-200 bg-yellow-50 text-yellow-900">
                        Cette section n’a pas encore de contenu publié.
                    </div>
                @endif
            </main>

            {{-- Sidebar (liens utiles, tous "safe") --}}
            <aside class="lg:col-span-4">
                <div class="p-5 rounded-xl border bg-white shadow-sm">
                    <h3 class="font-semibold text-lg mb-3">Liens utiles</h3>

                    <ul class="space-y-2 text-sm">
                        <li>
                            <a class="text-blue-600 hover:underline"
                               href="{{ $safe_route('front.visa.demande', [], '/visa/demande') }}">
                                Faire une demande de visa
                            </a>
                        </li>
                        <li>
                            <a class="text-blue-600 hover:underline"
                               href="{{ $safe_route('front.visa.preparer', [], '/visa/preparer') }}">
                                Préparer mon dossier
                            </a>
                        </li>
                        <li>
                            <a class="text-blue-600 hover:underline"
                               href="{{ $safe_route('front.appointments.reservation', [], '/appointments/reservation') }}">
                                Prendre un rendez-vous
                            </a>
                        </li>
                        <li>
                            <a class="text-blue-600 hover:underline"
                               href="{{ $safe_route('front.applications.suivi', [], '/applications/suivi') }}">
                                Suivre ma demande
                            </a>
                        </li>
                        <li>
                            {{-- ✅ ici on neutralise définitivement le bug --}}
                            <a class="text-blue-600 hover:underline"
                               href="{{ $safe_route('front.centres', [], '/centres-partenaires') }}">
                                Centres partenaires
                            </a>
                        </li>
                        <li>
                            <a class="text-blue-600 hover:underline"
                               href="{{ $safe_route('front.contact.show', [], '/contact') }}">
                                Nous contacter
                            </a>
                        </li>
                        <li>
                            <a class="text-blue-600 hover:underline"
                               href="{{ $safe_route('front.aide', [], '/aide') }}">
                                Aide (FAQ)
                            </a>
                        </li>
                    </ul>

                    <div class="mt-5 pt-5 border-t">
                        <a href="{{ $safe_route('account.show', [], '/mon-compte') }}"
                           class="inline-flex items-center justify-center w-full px-4 py-2 rounded-lg bg-gray-900 text-white hover:bg-gray-800">
                            Mon compte
                        </a>
                    </div>
                </div>
            </aside>
        </div>
    </div>
@endsection