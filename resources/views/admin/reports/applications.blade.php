{{-- resources/views/admin/reports/applications.blade.php --}}
@extends('layouts.admin') {{-- adapte au layout de ton back-office --}}

@section('title', 'Rapport des applications')

@section('content')
    <h1 class="text-2xl font-bold mb-4">Rapport des applications</h1>

    {{-- Formulaire de filtres --}}
    <form method="GET" action="{{ route('admin.reports.applications') }}" class="mb-6 grid grid-cols-1 md:grid-cols-4 gap-4">
        <div>
            <label class="block text-sm font-medium mb-1">Agence</label>
            <select name="agency_id" class="w-full border rounded px-2 py-1">
                <option value="">Toutes</option>
                @foreach($agencies as $agency)
                    <option value="{{ $agency->id }}" @selected($filters['agency_id'] == $agency->id)>
                        {{ $agency->name }}
                    </option>
                @endforeach
            </select>
        </div>

        <div>
            <label class="block text-sm font-medium mb-1">Pays</label>
            <select name="country_id" class="w-full border rounded px-2 py-1">
                <option value="">Tous</option>
                @foreach($countries as $country)
                    <option value="{{ $country->id }}" @selected($filters['country_id'] == $country->id)>
                        {{ $country->name }}
                    </option>
                @endforeach
            </select>
        </div>

        <div>
            <label class="block text-sm font-medium mb-1">Date de début</label>
            <input type="date" name="date_from" value="{{ $filters['date_from'] }}" class="w-full border rounded px-2 py-1">
        </div>

        <div>
            <label class="block text-sm font-medium mb-1">Date de fin</label>
            <input type="date" name="date_to" value="{{ $filters['date_to'] }}" class="w-full border rounded px-2 py-1">
        </div>

        <div class="md:col-span-4 flex items-center gap-3 mt-2">
            <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded">
                Filtrer
            </button>

            {{-- Liens d’export : on réutilise les mêmes filtres --}}
            <a
                href="{{ route('admin.reports.applications.export', ['format' => 'xlsx'] + request()->only(['agency_id', 'country_id', 'date_from', 'date_to'])) }}"
                class="px-4 py-2 bg-emerald-600 text-white rounded"
            >
                Exporter Excel
            </a>

            <a
                href="{{ route('admin.reports.applications.export', ['format' => 'csv'] + request()->only(['agency_id', 'country_id', 'date_from', 'date_to'])) }}"
                class="px-4 py-2 bg-gray-700 text-white rounded"
            >
                Exporter CSV
            </a>
        </div>
    </form>

    {{-- Tableau des applications --}}
    <div class="overflow-x-auto bg-white rounded shadow">
        <table class="min-w-full text-sm">
            <thead class="bg-gray-100">
                <tr>
                    <th class="px-3 py-2 text-left">ID</th>
                    <th class="px-3 py-2 text-left">Date</th>
                    <th class="px-3 py-2 text-left">Agence</th>
                    <th class="px-3 py-2 text-left">Pays</th>
                    <th class="px-3 py-2 text-left">Demandeur</th>
                    <th class="px-3 py-2 text-left">Type visa</th>
                    <th class="px-3 py-2 text-left">Statut</th>
                    <th class="px-3 py-2 text-right">Montant payé</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($applications as $application)
                    <tr class="border-t">
                        <td class="px-3 py-2">{{ $application->id }}</td>
                        <td class="px-3 py-2">{{ optional($application->created_at)->format('Y-m-d H:i') }}</td>
                        <td class="px-3 py-2">{{ optional($application->agency)->name }}</td>
                        <td class="px-3 py-2">{{ optional($application->country)->name }}</td>
                        <td class="px-3 py-2">
                            {{ $application->applicant_name ?? optional($application->user)->name }}
                        </td>
                        <td class="px-3 py-2">{{ $application->visa_type ?? '' }}</td>
                        <td class="px-3 py-2">{{ $application->status ?? '' }}</td>
                        <td class="px-3 py-2 text-right">
                            {{ number_format($application->amount_paid ?? 0, 0, ',', ' ') }} FCFA
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="px-3 py-4 text-center text-gray-500">
                            Aucune application trouvée pour ces filtres.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-4">
        {{ $applications->links() }}
    </div>
@endsection
