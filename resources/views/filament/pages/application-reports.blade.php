<x-filament-panels::page>
    <div class="space-y-4">
        <x-filament::section heading="Filtres">
            {{ $this->form }}
        </x-filament::section>

        <x-filament::section heading="Applications filtrées">
            {{ $this->table }}
        </x-filament::section>

        <x-filament::section>
            <p class="text-xs text-gray-500">
                Astuce : sélectionne les lignes à exporter, puis utilise les actions de groupe
                <strong>Exporter en CSV</strong> ou <strong>Exporter en Excel</strong>
                en bas du tableau.
            </p>
        </x-filament::section>
    </div>
</x-filament-panels::page>
