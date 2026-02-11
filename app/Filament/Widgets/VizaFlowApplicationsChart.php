<?php

namespace App\Filament\Widgets;

use App\Models\Application;
use Filament\Widgets\ChartWidget;
use Filament\Widgets\Concerns\InteractsWithPageFilters;
use Illuminate\Support\Facades\Auth;

class VizaFlowApplicationsChart extends ChartWidget
{
    use InteractsWithPageFilters;

    protected static ?string $heading = 'Demandes de visa - 30 derniers jours';
    protected static ?int $sort = 10;

    public function getType(): string
    {
        return 'line';
    }

    private function getActiveAgencyId(): ?int
    {
        $user = Auth::user();
        $role = $user?->role ?? null;
        $userAgencyId = $user?->agency_id ?? null;

        $filters = $this->filters ?? [];
        $selected = $filters['agency_id'] ?? null;

        if ($role === 'super_admin') {
            if (! empty($selected)) {
                return (int) $selected;
            }

            return null; // toutes agences
        }

        if (! empty($userAgencyId)) {
            return (int) $userAgencyId;
        }

        return null;
    }

    public function getData(): array
    {
        $from = now()->subDays(29)->startOfDay();
        $to   = now()->endOfDay();

        $query = Application::query()
            ->whereBetween('created_at', [$from, $to]);

        if ($agencyId = $this->getActiveAgencyId()) {
            $query->where('agency_id', $agencyId);
        }

        $raw = $query
            ->selectRaw('DATE(created_at) as date, COUNT(*) as total')
            ->groupBy('date')
            ->orderBy('date')
            ->get()
            ->keyBy('date');

        $labels = [];
        $values = [];

        for ($i = 0; $i < 30; $i++) {
            $day = $from->copy()->addDays($i);
            $key = $day->toDateString();

            $labels[] = $day->format('d/m');
            $values[] = isset($raw[$key]) ? (int) $raw[$key]->total : 0;
        }

        return [
            'labels'   => $labels,
            'datasets' => [
                [
                    'label' => __('Demandes'),
                    'data'  => $values,
                ],
            ],
        ];
    }
}
