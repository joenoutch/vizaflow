@extends('layouts.front')

@section('title', 'Centres partenaires – VizaFlow')
@section('hero_title', 'Centres partenaires')
@section('hero_subtitle', 'Trouvez le centre le plus proche, vérifiez les horaires, préparez vos documents avant le déplacement.')

@section('hero_cta')
    <a href="{{ url('/visa/preparer') }}" class="inline-flex items-center justify-center rounded-lg bg-white text-indigo-700 font-semibold px-5 py-3 shadow hover:opacity-95">
        Préparer mon dossier
    </a>
    <a href="{{ url('/appointments/reservation') }}" class="inline-flex items-center justify-center rounded-lg border border-white/70 text-white font-semibold px-5 py-3 hover:bg-white/10">
        Prendre rendez-vous
    </a>
@endsection

@section('content')
    <div class="grid md:grid-cols-2 gap-4">
        @php
            $centers = [
                ['name'=>'Yaoundé – Centre A', 'city'=>'Yaoundé', 'hours'=>'Lun–Ven 08:00–15:00', 'phone'=>'+237 6XX XXX XXX', 'status'=>'Ouvert'],
                ['name'=>'Douala – Centre B', 'city'=>'Douala', 'hours'=>'Lun–Ven 08:00–15:00', 'phone'=>'+237 6XX XXX XXX', 'status'=>'Ouvert'],
                ['name'=>'Bafoussam – Centre C', 'city'=>'Bafoussam', 'hours'=>'Lun–Jeu 09:00–14:00', 'phone'=>'+237 6XX XXX XXX', 'status'=>'Sur RDV'],
                ['name'=>'Garoua – Centre D', 'city'=>'Garoua', 'hours'=>'Mar–Ven 09:00–14:00', 'phone'=>'+237 6XX XXX XXX', 'status'=>'Sur RDV'],
            ];
        @endphp

        @foreach($centers as $c)
            <div class="rounded-2xl border border-gray-200 dark:border-gray-800 p-5 hover:shadow-soft transition bg-gradient-to-br from-white to-gray-50 dark:from-gray-900/40 dark:to-gray-900/10">
                <div class="flex items-start justify-between gap-3">
                    <div>
                        <div class="text-lg font-extrabold text-gray-900 dark:text-gray-100">{{ $c['name'] }}</div>
                        <div class="text-sm text-gray-600 dark:text-gray-300">{{ $c['city'] }}</div>
                    </div>
                    <span class="text-xs px-3 py-1 rounded-full bg-secondary/10 text-secondary border border-secondary/20">
                        {{ $c['status'] }}
                    </span>
                </div>

                <div class="mt-4 grid grid-cols-1 gap-2 text-sm text-gray-700 dark:text-gray-300">
                    <div class="flex items-center gap-2"><span>🕒</span> {{ $c['hours'] }}</div>
                    <div class="flex items-center gap-2"><span>📞</span> {{ $c['phone'] }}</div>
                </div>

                <div class="mt-4 flex flex-wrap gap-2">
                    <a href="{{ url('/appointments/reservation') }}" class="px-4 py-2 rounded-lg bg-primary text-white text-sm font-semibold hover:bg-primary/90">
                        Voir créneaux
                    </a>
                    <a href="{{ url('/visa/preparer') }}" class="px-4 py-2 rounded-lg border border-gray-200 dark:border-gray-800 text-sm font-semibold hover:bg-white/60 dark:hover:bg-gray-800">
                        Checklist
                    </a>
                </div>
            </div>
        @endforeach
    </div>

    <div class="mt-8 rounded-2xl border border-gray-200 dark:border-gray-800 p-5 bg-indigo-50/60 dark:bg-gray-900/40">
        <div class="font-semibold">Astuce</div>
        <p class="mt-2 text-sm text-gray-700 dark:text-gray-300">
            Avant de vous déplacer, vérifiez votre check-list VizaFlow et préparez des copies (papier + PDF).
        </p>
    </div>
@endsection