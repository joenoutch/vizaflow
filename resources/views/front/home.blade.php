@extends('layouts.front')

@section('title', 'VizaFlow – Orchestration des visas multi-agences')

@section('content')
    {{-- HERO --}}
    <section class="relative overflow-hidden border-b border-slate-800">
        <div class="absolute inset-0 bg-[radial-gradient(circle_at_top,_#22c55e33,_transparent_60%),radial-gradient(circle_at_bottom,_#0ea5e933,_transparent_55%)] pointer-events-none"></div>

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16 relative z-10 grid md:grid-cols-2 gap-12 items-center">
            <div class="space-y-6">
                <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-slate-900/80 border border-emerald-500/30 text-[11px] text-emerald-200">
                    <span class="h-1.5 w-1.5 rounded-full bg-emerald-400 animate-pulse"></span>
                    <span>Dashboard piloté par VizaFlow CMS</span>
                </div>

                <h1 class="text-3xl sm:text-4xl lg:text-5xl font-semibold leading-tight tracking-tight">
                    Centralisez vos demandes de visa
                    <span class="bg-gradient-to-r from-emerald-400 via-teal-300 to-sky-400 bg-clip-text text-transparent">
                        comme un hub aérien.
                    </span>
                </h1>

                <p class="text-sm sm:text-base text-slate-300 leading-relaxed max-w-xl">
                    VizaFlow connecte agences, ambassades et centres de visas dans une interface unique :
                    suivi temps réel, paiements, rendez-vous, rapports avancés… et un CMS intégré pour
                    votre communication officielle.
                </p>

                <div class="flex flex-wrap gap-4 items-center">
                    <a href="#"
                       class="inline-flex items-center px-5 py-2.5 rounded-full text-sm font-semibold bg-emerald-500 text-slate-950 shadow-lg shadow-emerald-500/40 hover:bg-emerald-400 transition">
                        Lancer la démonstration
                    </a>
                    <a href="#"
                       class="inline-flex items-center px-4 py-2 rounded-full text-xs font-medium border border-slate-700 text-slate-200 hover:bg-slate-800/80 transition">
                        Télécharger la plaquette PDF
                    </a>
                </div>

                <div class="flex flex-wrap gap-4 text-[11px] text-slate-400">
                    <div class="flex items-center gap-2">
                        <span class="h-6 w-6 rounded-full bg-slate-900 flex items-center justify-center border border-emerald-500/40">
                            ✓
                        </span>
                        <span>Multi-agences & multi-pays</span>
                    </div>
                    <div class="flex items-center gap-2">
                        <span class="h-6 w-6 rounded-full bg-slate-900 flex items-center justify-center border border-emerald-500/40">
                            ✓
                        </span>
                        <span>Rapports temps réel</span>
                    </div>
                    <div class="flex items-center gap-2">
                        <span class="h-6 w-6 rounded-full bg-slate-900 flex items-center justify-center border border-emerald-500/40">
                            ✓
                        </span>
                        <span>CMS intégré (actualités, FAQ…)</span>
                    </div>
                </div>
            </div>

            {{-- Bloc “dashboard preview” --}}
            <div class="relative">
                <div class="absolute -top-10 -right-10 h-40 w-40 bg-emerald-500/20 blur-3xl rounded-full"></div>
                <div class="absolute -bottom-10 -left-10 h-40 w-40 bg-sky-500/20 blur-3xl rounded-full"></div>

                <div class="relative rounded-3xl bg-slate-900 border border-slate-800 shadow-2xl shadow-black/50 overflow-hidden">
                    <div class="px-4 py-3 flex items-center justify-between border-b border-slate-800 bg-slate-900/80">
                        <div class="flex items-center gap-2">
                            <span class="h-2 w-2 rounded-full bg-red-500"></span>
                            <span class="h-2 w-2 rounded-full bg-amber-400"></span>
                            <span class="h-2 w-2 rounded-full bg-emerald-400"></span>
                        </div>
                        <span class="text-[11px] text-slate-400">admin.vizaflow.cm</span>
                    </div>

                    <div class="p-4 space-y-4">
                        <div class="grid grid-cols-3 gap-3">
                            <div class="rounded-2xl bg-gradient-to-br from-emerald-500/15 to-emerald-500/5 border border-emerald-500/30 p-3">
                                <p class="text-[11px] text-slate-300">Dossiers en cours</p>
                                <p class="text-xl font-semibold text-emerald-300 mt-1">1 284</p>
                                <p class="text-[10px] text-emerald-400 mt-1">+18% cette semaine</p>
                            </div>
                            <div class="rounded-2xl bg-slate-900/80 border border-slate-700 p-3">
                                <p class="text-[11px] text-slate-300">Taux d’acceptation</p>
                                <p class="text-xl font-semibold text-sky-300 mt-1">92%</p>
                                <p class="text-[10px] text-sky-400 mt-1">Rapports détaillés par pays</p>
                            </div>
                            <div class="rounded-2xl bg-slate-900/80 border border-slate-700 p-3">
                                <p class="text-[11px] text-slate-300">CA généré (mois)</p>
                                <p class="text-xl font-semibold text-amber-300 mt-1">18.4M</p>
                                <p class="text-[10px] text-amber-400 mt-1">Par agence / période</p>
                            </div>
                        </div>

                        <div class="rounded-2xl bg-slate-900/80 border border-slate-800 p-3">
                            <p class="text-[11px] text-slate-300 mb-2">Flux temps réel</p>
                            <div class="space-y-1.5 max-h-32 overflow-hidden text-[11px]">
                                <div class="flex justify-between text-emerald-300">
                                    <span>Agence Douala – 3 nouvelles demandes</span>
                                    <span class="text-slate-500">il y a 2 min</span>
                                </div>
                                <div class="flex justify-between text-slate-300">
                                    <span>Visa Schengen – 12 dossiers validés</span>
                                    <span class="text-slate-500">il y a 8 min</span>
                                </div>
                                <div class="flex justify-between text-slate-300">
                                    <span>Ambassade Belgique – MAJ créneaux RDV</span>
                                    <span class="text-slate-500">il y a 15 min</span>
                                </div>
                                <div class="flex justify-between text-slate-300">
                                    <span>Agence Yaoundé – CA +1.2M FCFA</span>
                                    <span class="text-slate-500">il y a 26 min</span>
                                </div>
                            </div>
                        </div>

                        <div class="flex items-center justify-between text-[11px] text-slate-400">
                            <span>Propulsé par VizaFlow CMS & Laravel</span>
                            <span class="text-emerald-300">Vue démo – données fictives</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- Sections mises en avant --}}
    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12 space-y-6">
        <div class="flex items-center justify-between gap-4">
            <div>
                <h2 class="text-lg font-semibold">Ressources & informations visas</h2>
                <p class="text-xs text-slate-400">
                    Géré depuis ton CMS (Sections & Articles) – parfait à montrer au client.
                </p>
            </div>
        </div>

        <div class="grid md:grid-cols-3 gap-6">
            @forelse($featuredSections as $section)
                <article class="rounded-2xl bg-slate-900 border border-slate-800 p-5 hover:border-emerald-500/50 hover:-translate-y-1 transition">
                    <h3 class="text-sm font-semibold mb-2">
                        <a href="{{ route('front.section', $section->slug) }}" class="hover:text-emerald-300">
                            {{ $section->title }}
                        </a>
                    </h3>
                    <p class="text-xs text-slate-400 mb-3 line-clamp-3">
                        {{ $section->description ?? 'Contenu éditable dans le back-office CMS.' }}
                    </p>
                    <a href="{{ route('front.section', $section->slug) }}"
                       class="inline-flex items-center text-[11px] text-emerald-300 hover:text-emerald-200">
                        Voir les articles
                        <span class="ml-1">→</span>
                    </a>
                </article>
            @empty
                <p class="text-xs text-slate-500">
                    Configure quelques sections “Mises en avant” dans le back-office pour les voir ici.
                </p>
            @endforelse
        </div>
    </section>

    {{-- Derniers articles --}}
    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pb-16">
        <div class="flex items-center justify-between mb-4">
            <h2 class="text-lg font-semibold">Dernières actualités & mises à jour</h2>
            <a href="#"
               class="text-[11px] text-slate-400 hover:text-emerald-300">
                Voir toutes les actualités
            </a>
        </div>

        <div class="grid md:grid-cols-3 gap-6">
            @forelse($latestArticles as $article)
                <article class="rounded-2xl bg-slate-900 border border-slate-800 overflow-hidden hover:border-emerald-500/50 hover:-translate-y-1 transition flex flex-col">
                    <div class="h-28 bg-gradient-to-r from-emerald-500/20 via-sky-500/10 to-slate-900"></div>
                    <div class="p-4 flex-1 flex flex-col">
                        <p class="text-[11px] text-slate-400 mb-1">
                            {{ optional($article->section)->title ?? 'Actualité' }}
                        </p>
                        <h3 class="text-sm font-semibold mb-2">
                            <a href="{{ route('front.article', $article->slug) }}" class="hover:text-emerald-300">
                                {{ $article->title }}
                            </a>
                        </h3>
                        <p class="text-xs text-slate-400 line-clamp-3 mb-3">
                            {{ $article->intro ?? Str::limit(strip_tags($article->content ?? ''), 120) }}
                        </p>
                        <div class="flex items-center justify-between mt-auto text-[11px] text-slate-500">
                            <span>{{ optional($article->published_at)->format('d/m/Y') }}</span>
                            <a href="{{ route('front.article', $article->slug) }}"
                               class="text-emerald-300 hover:text-emerald-200">
                                Lire →
                            </a>
                        </div>
                    </div>
                </article>
            @empty
                <p class="text-xs text-slate-500">
                    Ajoute quelques articles publiés dans ton CMS pour les voir ici.
                </p>
            @endforelse
        </div>
    </section>
@endsection
