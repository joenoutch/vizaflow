@extends('frontend')

@section('title', ($article->title ?? 'Article') . ' – VizaFlow')

@section('content')
    <article class="max-w-4xl">
        <h1 class="text-2xl md:text-3xl font-extrabold text-gray-900 dark:text-white">
            {{ $article->title }}
        </h1>

        @if (!empty($article->intro_text))
            <p class="mt-3 text-gray-600 dark:text-gray-300">
                {{ $article->intro_text }}
            </p>
        @endif

        <div class="mt-6 prose prose-indigo dark:prose-invert max-w-none">
            {!! $article->content !!}
        </div>
    </article>
@endsection
