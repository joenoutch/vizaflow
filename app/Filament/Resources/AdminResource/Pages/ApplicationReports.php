<?php

namespace App\Filament\Resources\AdminResource\Pages;

use App\Models\Application;
use App\Models\Agency;
use App\Models\Country;
use Filament\Forms;
use Filament\Pages\Page;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Forms\Form;
use Illuminate\Database\Eloquent\Builder;

class ApplicationReports extends Page implements Tables\Contracts\HasTable, Forms\Contracts\HasForms
{
    use Tables\Concerns\InteractsWithTable;
    use Forms\Concerns\InteractsWithForms;

    protected static ?string $navigationIcon = 'heroicon-o-arrow-down-tray';
    protected static ?string $navigationLabel = 'Rapports & Export';
    protected static ?string $navigationGroup = 'Rapports';
    protected static ?int $navigationSort = 10;

    protected static ?string $title = 'Rapports & Export des demandes';

    protected static string $view = 'filament.pages.application-reports';

    /**
     * État du formulaire de filtres.
     * IMPORTANT : c’est ça que Livewire va utiliser pour "agency_id", "country_id", etc.
     */
    public ?array $filters = [
        'agency_id' => null,
        'country_id' => null,
        'date_from' => null,
        'date_to'   => null,
    ];

    /**
     * Initialisation du formulaire avec l’état par défaut.
     */
    public function mount(): void
    {
        $this->form->fill($this->filters);
    }

    /**
     * Permission Spatie (adaptée à ta BDD).
     */
    public static function canView(): bool
    {
        $user = auth()->user();

        if (! $user) {
            return false;
        }

        // Tu as déjà la permission `reports.view` dans ta base
        return $user->can('reports.view');
    }

    /**
     * Filtres (agence, pays, période) au dessus du tableau.
     */
    public function form(Form $form): Form
    {
        return $form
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

                Forms\Components\DatePicker::make('date_from')
                    ->label('Du'),

                Forms\Components\DatePicker::make('date_to')
                    ->label('Au'),
            ])
            ->columns(4)
            // ⬇⬇⬇ clé : dire à Filament où stocker l’état du formulaire
            ->statePath('filters');
    }

    /**
     * Tableau des applications avec actions Export CSV / Excel.
     */
    public function table(Table $table): Table
    {
        return $table
            ->query(fn () => $this->getFilteredQuery())
            ->columns([
                Tables\Columns\TextColumn::make('id')
                    ->label('ID')
                    ->sortable(),

                Tables\Columns\TextColumn::make('applicant_full_name')
                    ->label('Demandeur')
                    ->searchable(),

                Tables\Columns\TextColumn::make('agency.name')
                    ->label('Agence')
                    ->sortable()
                    ->toggleable(),

                Tables\Columns\TextColumn::make('country.name_fr')
                    ->label('Pays')
                    ->sortable()
                    ->toggleable(),

                Tables\Columns\TextColumn::make('visaType.name')
                    ->label('Type de visa')
                    ->toggleable(),

                Tables\Columns\TextColumn::make('status')
                    ->label('Statut')
                    ->badge()
                    ->sortable(),

                Tables\Columns\TextColumn::make('created_at')
                    ->label('Créée le')
                    ->dateTime('d/m/Y H:i')
                    ->sortable(),
            ])
            ->filters([])
            ->actions([])
            ->bulkActions([
                Tables\Actions\BulkAction::make('exportCsv')
                    ->label('Exporter en CSV')
                    ->icon('heroicon-o-arrow-down-tray')
                    ->action(fn (Tables\Actions\BulkActionRecords $records) => $this->exportCsv($records))
                    ->requiresConfirmation(),

                Tables\Actions\BulkAction::make('exportExcel')
                    ->label('Exporter en Excel')
                    ->icon('heroicon-o-document-arrow-down')
                    ->action(fn (Tables\Actions\BulkActionRecords $records) => $this->exportExcel($records))
                    ->requiresConfirmation(),
            ]);
    }

    /**
     * Construit la requête filtrée par agence / pays / période.
     */
    protected function getFilteredQuery(): Builder
    {
        // On lit directement l’état du formulaire via la propriété $filters
        $data = $this->filters ?? [];

        $query = Application::query()
            ->with(['agency', 'country', 'visaType']);

        if (! empty($data['agency_id'])) {
            $query->where('agency_id', $data['agency_id']);
        }

        if (! empty($data['country_id'])) {
            $query->where('country_id', $data['country_id']);
        }

        if (! empty($data['date_from'])) {
            $query->whereDate('created_at', '>=', $data['date_from']);
        }

        if (! empty($data['date_to'])) {
            $query->whereDate('created_at', '<=', $data['date_to']);
        }

        return $query;
    }

    /**
     * Export CSV simple (streaming).
     */
    public function exportCsv(Tables\Actions\BulkActionRecords $records): \Symfony\Component\HttpFoundation\StreamedResponse
    {
        $filename = 'applications_' . now()->format('Ymd_His') . '.csv';

        $callback = function () use ($records) {
            $handle = fopen('php://output', 'w');

            // En-têtes CSV
            fputcsv($handle, [
                'ID',
                'Demandeur',
                'Agence',
                'Pays',
                'Type de visa',
                'Statut',
                'Créée le',
            ]);

            foreach ($records as $application) {
                fputcsv($handle, [
                    $application->id,
                    $application->applicant_full_name,
                    optional($application->agency)->name,
                    optional($application->country)->name,      // accessor `getNameAttribute()` possible
                    optional($application->visaType)->name,
                    $application->status,
                    $application->created_at?->format('Y-m-d H:i:s'),
                ]);
            }

            fclose($handle);
        };

        return response()->streamDownload($callback, $filename, [
            'Content-Type' => 'text/csv',
        ]);
    }

    /**
     * Export Excel très simple via CSV (Excel l’ouvre sans problème).
     */
    public function exportExcel(Tables\Actions\BulkActionRecords $records): \Symfony\Component\HttpFoundation\StreamedResponse
    {
        $filename = 'applications_' . now()->format('Ymd_His') . '.xls';

        $callback = function () use ($records) {
            $handle = fopen('php://output', 'w');

            fputcsv($handle, [
                'ID',
                'Demandeur',
                'Agence',
                'Pays',
                'Type de visa',
                'Statut',
                'Créée le',
            ], "\t"); // Séparateur tabulation pour Excel

            foreach ($records as $application) {
                fputcsv($handle, [
                    $application->id,
                    $application->applicant_full_name,
                    optional($application->agency)->name,
                    optional($application->country)->name,
                    optional($application->visaType)->name,
                    $application->status,
                    $application->created_at?->format('Y-m-d H:i:s'),
                ], "\t");
            }

            fclose($handle);
        };

        return response()->streamDownload($callback, $filename, [
            'Content-Type' => 'application/vnd.ms-excel',
        ]);
    }
}
