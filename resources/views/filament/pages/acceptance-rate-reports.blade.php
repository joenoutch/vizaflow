{{-- resources/views/filament/pages/acceptance-rate-reports.blade.php --}}
<x-filament-panels::page>
    <div class="space-y-6">
        <x-filament::section>
            <x-slot name="heading">
                {{ __('Taux d’acceptation par pays / type de visa') }}
            </x-slot>

            <x-slot name="description">
                {{ __('Visualisez le taux d’acceptation des dossiers par pays et par type de visa sur une période donnée.') }}
            </x-slot>

            {{ $this->form }}
        </x-filament::section>

        {{ $this->table }}
    </div>
</x-filament-panels::page>
