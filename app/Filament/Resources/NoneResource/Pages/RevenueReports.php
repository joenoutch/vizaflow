<?php

namespace App\Filament\Resources\NoneResource\Pages;

use App\Models\Agency;
use App\Models\Payment;
use App\Exports\RevenueReportExport;
use Maatwebsite\Excel\Facades\Excel;
use Filament\Tables\Actions\Action;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Pages\Page;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Tables\Columns\Summarizers\Sum;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Carbon;

class RevenueReports extends Page implements Tables\Contracts\HasTable, Forms\Contracts\HasForms
{
    use Tables\Concerns\InteractsWithTable;
    use Forms\Concerns\InteractsWithForms;

    protected static ?string $navigationIcon = 'heroicon-o-banknotes';
    protected static ?string $navigationLabel = 'CA généré';
    protected static ?string $navigationGroup = 'Rapports';
    protected static ?string $title = 'Rapport : CA généré par agence / période';

    protected static string $view = 'filament.pages.revenue-reports';

    protected static ?string $slug = 'revenue-reports';

    public ?array $filters = [];

	public function getChartData(): array
	{
		$state = $this->form->getState();

		$agencyId  = $state['agency_id']  ?? null;
		$startDate = $state['start_date'] ?? null; // adapte les clés si besoin
		$endDate   = $state['end_date']   ?? null;

		$query = Payment::query()
			->join('agencies', 'payments.agency_id', '=', 'agencies.id')
			->selectRaw('
				agencies.name AS agency_name,
				DATE_FORMAT(payments.paid_at, "%Y-%m") AS month,
				SUM(payments.amount) AS total_revenue
			')
			->where('payments.status', 'completed') // adapte à tes statuts réels
			->when($agencyId, fn ($q) => $q->where('payments.agency_id', $agencyId))
			->when($startDate, fn ($q) => $q->whereDate('payments.paid_at', '>=', $startDate))
			->when($endDate, fn ($q) => $q->whereDate('payments.paid_at', '<=', $endDate))
			->groupBy('agency_name', 'month')
			->orderBy('month')
			->orderBy('agency_name');

		$rows = $query->get();

		// Labels = mois (YYYY-MM)
		$labels = $rows->pluck('month')->unique()->sort()->values()->all();

		// Agences présentes
		$agencies = $rows->pluck('agency_name')->unique()->values()->all();

		$datasets = [];

		foreach ($agencies as $agency) {
			$data = [];

			foreach ($labels as $month) {
				$match = $rows->first(fn ($row) =>
					$row->agency_name === $agency && $row->month === $month
				);

				$data[] = $match ? (float) $match->total_revenue : 0;
			}

			$datasets[] = [
				'label' => $agency,
				'data'  => $data,
			];
		}

		return [
			'labels'   => $labels,
			'datasets' => $datasets,
		];
	}

    public function mount(): void
    {
        // Valeurs par défaut : ce mois
        $this->form->fill([
            'agency_id' => null,
            'date_from' => now()->startOfMonth()->toDateString(),
            'date_to'   => now()->endOfDay()->toDateString(),
        ]);
    }

	protected function getTableColumns(): array
	{
		return [
			Tables\Columns\TextColumn::make('agency_name')
				->label('Agence')
				->sortable()
				->searchable(),

			Tables\Columns\TextColumn::make('total_revenue')
				->label('CA généré')
				->money('XAF', true)
				->summarize([
					Sum::make()
						->label('Total global')
						->money('XAF', true),
				]),

			// … autres colonnes éventuelles …
		];
	}


    public function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Grid::make(3)->schema([
                    Forms\Components\Select::make('agency_id')
                        ->label('Agence')
                        ->options(
                            Agency::query()
                                ->orderBy('name')
                                ->pluck('name', 'id')
                                ->toArray()
                        )
                        ->searchable()
                        ->placeholder('Toutes les agences')
                        ->native(false),

                    Forms\Components\DatePicker::make('date_from')
                        ->label('Du')
                        ->native(false),

                    Forms\Components\DatePicker::make('date_to')
                        ->label('Au')
                        ->native(false),
                ]),
            ])
            ->statePath('filters');
    }

    public function table(Table $table): Table
    {
        return $table
            ->query(fn (): Builder => $this->getRevenueQuery())
            // ⚠️ On ne met PAS de defaultSort('id') pour éviter ONLY_FULL_GROUP_BY
            ->columns([
                Tables\Columns\TextColumn::make('agency_name')
                    ->label('Agence')
                    ->sortable()
                    ->state(function ($record) {
                        return $record->agency->name ?? '—';
                    }),

                Tables\Columns\TextColumn::make('payments_count')
                    ->label('Nombre de paiements')
                    ->sortable(),

                Tables\Columns\TextColumn::make('total_amount')
                    ->label('CA (XAF)')
                    ->formatStateUsing(fn ($state) => number_format((float) $state, 0, ',', ' '))
                    ->sortable(),
            ])
			->headerActions([
					Action::make('export_csv')
						->label('Exporter en CSV')
						->icon('heroicon-o-arrow-down-tray')
						->action(fn () => $this->export('csv')),

					Action::make('export_excel')
						->label('Exporter en Excel')
						->icon('heroicon-o-document-text')
						->action(fn () => $this->export('xlsx')),
				])
            ->paginated(false);
    }

	protected function export(string $format)
	{
		$filters = $this->form->getState() ?? [];

		$fileNameBase = 'rapport-ca-' . now()->format('Y-m-d_H-i-s');

		$extension = $format === 'csv' ? 'csv' : 'xlsx';
		$writerType = $format === 'csv'
			? \Maatwebsite\Excel\Excel::CSV
			: \Maatwebsite\Excel\Excel::XLSX;

		return Excel::download(
			new RevenueReportExport(
				$filters['agency_id'] ?? null,
				$filters['date_from'] ?? null,
				$filters['date_to'] ?? null,
			),
			$fileNameBase . '.' . $extension,
			$writerType
		);
	}

    /**
     * Construit la requête agrégée sur la table payments.
     *
     * On respecte sql_mode=ONLY_FULL_GROUP_BY :
     *  - toutes les colonnes non agrégées sont dans le GROUP BY
     *  - pas d’ORDER BY sur une colonne non groupée.
     */
    protected function getRevenueQuery(): Builder
    {
        $filters = $this->form->getState() ?? [];

        $query = Payment::query()
            ->where('status', 'paid'); // adapte si ton enum de statut est différent

        if (!empty($filters['agency_id'])) {
            $query->where('agency_id', $filters['agency_id']);
        }

        if (!empty($filters['date_from'])) {
            $query->whereDate('paid_at', '>=', $filters['date_from']);
        }

        if (!empty($filters['date_to'])) {
            $query->whereDate('paid_at', '<=', $filters['date_to']);
        }

        $query
            ->selectRaw('agency_id')
            ->selectRaw('COUNT(*) AS payments_count')
            ->selectRaw('SUM(amount) AS total_amount')
            ->groupBy('agency_id')
            ->with('agency')          // pour $record->agency->name
            ->orderBy('agency_id');   // colonne présente dans le GROUP BY => OK

        return $query;
    }
}
