<?php

namespace App\Filament\Widgets;

use App\Models\Application;
use App\Models\VisaType;
use Filament\Tables;
use Filament\Widgets\Concerns\InteractsWithPageFilters;
use Filament\Widgets\TableWidget as BaseWidget;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Symfony\Component\HttpFoundation\StreamedResponse;

class VizaFlowTopVisaTypes extends BaseWidget
{
    use InteractsWithPageFilters;

    protected static ?string $heading = 'Top 5 des types de visa';
    protected static ?int $sort = 20;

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

			return null;
		}

		if (! empty($userAgencyId)) {
			return (int) $userAgencyId;
		}

		return null;
	}

    public function getTableQuery(): Builder
	{
		$query = Application::query()
			->select('visa_type_id', DB::raw('COUNT(*) as total'))
			->whereNotNull('visa_type_id')
			->groupBy('visa_type_id')
			->orderByDesc('total');

		if ($agencyId = $this->getActiveAgencyId()) {
			$query->where('agency_id', $agencyId);
		}

		return $query;
	}

    public function getTableColumns(): array
    {
        return [
            Tables\Columns\TextColumn::make('visaType.name')
                ->label(__('Type de visa'))
                ->formatStateUsing(function ($state, $record) {
                    if ($record->visa_type_id === null) {
                        return '-';
                    }

                    /** @var VisaType|null $visaType */
                    $visaType = VisaType::find($record->visa_type_id);

                    return $visaType?->name ?? '-';
                })
                ->limit(40),

            Tables\Columns\TextColumn::make('total')
                ->label(__('Nombre de demandes'))
                ->sortable(),
        ];
    }

    // plus de filtres locaux : on se base uniquement sur le filtre global
    public function getTableFilters(): array
    {
        return [];
    }

    // 🔻 Export CSV pour audit
    public function getTableHeaderActions(): array
    {
        return [
            Tables\Actions\Action::make('exportCsv')
                ->label(__('Exporter en CSV'))
                ->icon('heroicon-o-arrow-down-tray')
                ->action(function (): StreamedResponse {
                    $fileName = 'vizaflow_top_visa_types_' . now()->format('Ymd_His') . '.csv';

                    $records = $this->getTableQuery()->limit(5)->get();

                    return response()->streamDownload(function () use ($records) {
                        $handle = fopen('php://output', 'w');

                        fputcsv($handle, ['Visa type', 'Total']);

                        foreach ($records as $record) {
                            /** @var VisaType|null $visaType */
                            $visaType = VisaType::find($record->visa_type_id);

                            fputcsv($handle, [
                                $visaType?->name ?? '-',
                                $record->total,
                            ]);
                        }

                        fclose($handle);
                    }, $fileName, [
                        'Content-Type' => 'text/csv',
                    ]);
                }),
        ];
    }

    public function getTableRecordsPerPage(): int
    {
        return 5;
    }
}
