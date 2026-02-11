@extends('frontend')

@section('title', 'Centres partenaires')

@section('content')
<div class="space-y-6">
  <div class="bg-white dark:bg-gray-900/60 border border-gray-200 dark:border-gray-800 rounded-2xl p-6">
    <h1 class="text-3xl font-extrabold">Centres partenaires</h1>
    <p class="mt-2 text-slate-600 dark:text-slate-300">
      Trouvez le centre le plus proche (enrôlement, dépôt, biométrie) et préparez votre visite.
    </p>

    <div class="mt-6 grid md:grid-cols-3 gap-4">
      <div class="rounded-2xl border border-gray-200 dark:border-gray-800 p-5 hover:shadow-md transition">
        <div class="font-bold text-primary dark:text-secondary">Douala</div>
        <div class="mt-1 text-sm text-gray-600 dark:text-gray-300">Akwa • Horaires 08:00–15:00</div>
        <div class="mt-3 text-xs text-gray-500">Services : biométrie • dépôt</div>
      </div>
      <div class="rounded-2xl border border-gray-200 dark:border-gray-800 p-5 hover:shadow-md transition">
        <div class="font-bold text-primary dark:text-secondary">Yaoundé</div>
        <div class="mt-1 text-sm text-gray-600 dark:text-gray-300">Simbock • Horaires 08:00–15:00</div>
        <div class="mt-3 text-xs text-gray-500">Services : dépôt • assistance</div>
		<div class="mt-1 text-sm text-gray-600 dark:text-gray-300">Mokolo • Horaires 08:00–15:00</div>
        <div class="mt-3 text-xs text-gray-500">Services : dépôt • assistance</div>
      </div>
      <div class="rounded-2xl border border-gray-200 dark:border-gray-800 p-5 hover:shadow-md transition">
        <div class="font-bold text-primary dark:text-secondary">Bafoussam</div>
        <div class="mt-1 text-sm text-gray-600 dark:text-gray-300">Centre-ville • Horaires 08:00–14:00</div>
        <div class="mt-3 text-xs text-gray-500">Services : assistance</div>
      </div>
    </div>

    <div class="mt-6 rounded-2xl bg-gradient-to-br from-secondary/15 to-primary/10 border border-gray-200 dark:border-gray-800 p-5">
      <div class="font-bold">Astuce</div>
      <p class="mt-1 text-sm text-gray-700 dark:text-gray-200">
        Avant le centre, vérifiez vos documents avec la checklist VizaFlow. Un dossier complet = moins de stress.
      </p>
      <a href="/visa/preparer" class="mt-3 inline-flex px-4 py-2 rounded-lg bg-secondary text-white font-semibold hover:bg-secondary/90">
        Ouvrir la checklist →
      </a>
    </div>
  </div>
</div>
@endsection