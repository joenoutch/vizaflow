<?php

namespace App\Filament\Resources\NoneResource\Pages;

use App\Models\Application;
use App\Models\Agency;
use App\Models\Country;
use App\Models\VisaType;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Pages\Page;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class AcceptanceRateReports extends Page implements Tables\Contracts\HasTable, Forms\Contracts\HasForms
{
    use Tables\Concerns\InteractsWithTable;
    use Forms\Concerns\InteractsWithForms;

    protected static ?string $navigationIcon = 'heroicon-o-chart-bar';

    protected static ?string $navigationLabel = 'Taux d’acceptation';

    protected static ?string $navigationGroup = 'Rapports';

    protected static ?string $title = 'Taux d’acceptation par pays / type de visa';

    /**
     * Vue Blade associée
     */
    protected static string $view = 'filament.pages.acceptance-rate-reports';

    /**
     * Formulaire de filtres (Agence, Pays, Type de visa, Période)
     */
    public function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Grid::make(4)
                    ->schema([
                        Forms\Components\Select::make('agency_id')
                            ->label('Agence')
                            ->options(
                                Agency::query()
                                    ->orderBy('name')
                                    ->pluck('name', 'id')
                            )
                            ->searchable()
                            ->native(false)
                            ->placeholder('Toutes les agences'),

                        Forms\Components\Select::make('country_id')
                            ->label('Pays')
                            ->options(
                                Country::query()
                                    ->orderBy('name_fr')
                                    ->pluck('name_fr', 'id')
                            )
                            ->searchable()
                            ->native(false)
                            ->placeholder('Tous les pays'),

                        Forms\Components\Select::make('visa_type_id')
							->label('Type de visa')
							->options(
								VisaType::query()
									->orderBy('name_fr')
									->pluck('name_fr', 'id')
							)
							->searchable()
							->native(false)
							->placeholder('Tous les types de visa'),

                        Forms\Components\DatePicker::make('date_from')
                            ->label('Du'),

                        Forms\Components\DatePicker::make('date_to')
                            ->label('Au'),
                    ]),
            ])
            ->statePath('filters'); // les valeurs du formulaire seront dans $this->filters
    }

    /**
     * Table Filament : agrégation par pays / type de visa
     */
    public function table(Table $table): Table
    {
        return $table
            ->query(fn (): Builder => $this->getAcceptanceQuery())
			->defaultSort('country_id') // ⬅️ IMPORTANT : évite le ORDER BY id
            ->columns([
                Tables\Columns\TextColumn::make('country.name_fr')
                    ->label('Pays')
                    ->sortable(),

                Tables\Columns\TextColumn::make('visaType.name_fr')
                    ->label('Type de visa')
                    ->sortable(),

                Tables\Columns\TextColumn::make('total_applications')
                    ->label('Dossiers traités')
                    ->sortable(),

                Tables\Columns\TextColumn::make('accepted_applications')
                    ->label('Dossiers acceptés')
                    ->sortable(),

                Tables\Columns\TextColumn::make('rejected_applications')
                    ->label('Dossiers refusés')
                    ->sortable(),

                Tables\Columns\TextColumn::make('acceptance_rate')
                    ->label('Taux d’acceptation')
                    ->state(function ($record): string {
                        $total = (int) ($record->total_applications ?? 0);
                        $accepted = (int) ($record->accepted_applications ?? 0);

                        if ($total === 0) {
                            return '0 %';
                        }

                        $rate = ($accepted / $total) * 100;

                        return number_format($rate, 2, ',', ' ') . ' %';
                    }),
            ])
            ->paginated(false); // on affiche tout le tableau agrégé sans pagination
    }

    /**
     * Construit la requête agrégée par pays / type de visa
     * - On ne considère que les dossiers traités (approved / rejected)
     */
    protected function getAcceptanceQuery(): Builder
    {
        $filters = $this->form->getState() ?? [];

        $query = Application::query()
            ->with(['country', 'visaType'])
            ->whereIn('status', ['approved', 'rejected']);

        if (! empty($filters['agency_id'])) {
            $query->where('agency_id', $filters['agency_id']);
        }

        if (! empty($filters['country_id'])) {
            $query->where('country_id', $filters['country_id']);
        }

        if (! empty($filters['visa_type_id'])) {
            $query->where('visa_type_id', $filters['visa_type_id']);
        }

        if (! empty($filters['date_from'])) {
            $query->whereDate('created_at', '>=', $filters['date_from']);
        }

        if (! empty($filters['date_to'])) {
            $query->whereDate('created_at', '<=', $filters['date_to']);
        }

        // Agrégation par pays / type de visa
        $query
            ->selectRaw('country_id, visa_type_id')
            ->selectRaw('COUNT(*) AS total_applications')
            ->selectRaw('SUM(CASE WHEN status = "approved" THEN 1 ELSE 0 END) AS accepted_applications')
            ->selectRaw('SUM(CASE WHEN status = "rejected" THEN 1 ELSE 0 END) AS rejected_applications')
            ->groupBy('country_id', 'visa_type_id');

        return $query;
    }

    /**
     * État initial des filtres
     */
    public ?array $filters = [];
}
