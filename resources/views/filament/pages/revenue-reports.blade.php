{{-- resources/views/filament/pages/revenue-reports.blade.php --}}
<x-filament-panels::page>
    <div class="space-y-6">
        {{-- Formulaire de filtres (agence, dates, etc.) --}}
        {{ $this->form }}

        {{-- Tableau Filament --}}
        {{ $this->table }}

        {{-- Graphique CA par agence / mois --}}
        <x-filament::section heading="CA généré par agence / mois">
            <canvas id="revenue-by-agency-month" class="w-full h-80"></canvas>
        </x-filament::section>
    </div>

    @push('scripts')
        <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

        <script>
            document.addEventListener('DOMContentLoaded', () => {
                const ctx = document.getElementById('revenue-by-agency-month').getContext('2d');
                const chartData = @json($this->getChartData());

                new Chart(ctx, {
                    type: 'line',
                    data: {
                        labels: chartData.labels,
                        datasets: chartData.datasets.map((dataset) => ({
                            ...dataset,
                            tension: 0.3,
                            fill: false,
                        })),
                    },
                    options: {
                        responsive: true,
                        plugins: {
                            legend: {
                                position: 'bottom',
                            },
                            tooltip: {
                                callbacks: {
                                    label: function (context) {
                                        const value = context.parsed.y ?? 0;
                                        return `${context.dataset.label}: ` +
                                            value.toLocaleString('fr-FR') + ' XAF';
                                    },
                                },
                            },
                        },
                        scales: {
                            y: {
                                ticks: {
                                    callback: function (value) {
                                        return value.toLocaleString('fr-FR') + ' XAF';
                                    },
                                },
                            },
                        },
                    },
                });
            });
        </script>
    @endpush
</x-filament-panels::page>
