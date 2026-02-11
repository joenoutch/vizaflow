@extends('frontend')

@section('title', ($section->title ?? 'Page') . ' – VizaFlow')

@section('content')
    <main class="flex-1">
        <section class="py-12 sm:py-16">
            <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">
                {{-- En-tête de la page --}}
                <div class="mb-8">
                    <p class="text-xs uppercase tracking-[0.25em] text-emerald-400/70">
                        Portail VizaFlow
                    </p>

                    <h1 class="mt-2 text-3xl sm:text-4xl font-semibold tracking-tight text-slate-50">
                        {{ $section->title ?? 'Informations visa' }}
                    </h1>

                    @if(!empty($section->description))
                        <p class="mt-3 text-slate-300 max-w-3xl">
                            {{ $section->description }}
                        </p>
                    @endif
                </div>

                {{-- Contenu principal de la section (HTML provenant du CMS) --}}
                @if(!empty($section->content_html))
                    <div class="prose prose-invert prose-emerald max-w-none">
                        {!! $section->content_html !!}
                    </div>
                @elseif(!empty($article))
                    {{-- Fallback : article principal lié à la section --}}
                    <article class="prose prose-invert max-w-none">
                        <h2 class="text-2xl font-semibold mb-4">{{ $article->title }}</h2>

                        @if(!empty($article->excerpt))
                            <p class="text-slate-300">{{ $article->excerpt }}</p>
                        @endif

                        <div class="mt-6">
                            {!! $article->content !!}
                        </div>
                    </article>
                @else
                    {{-- Fallback si rien n’est encore rédigé dans le CMS --}}
                    <p class="text-slate-400">
                        Le contenu de cette page sera bientôt disponible dans VizaFlow.
                    </p>
                @endif
            </div>
        </section>
    </main>
@endsection
