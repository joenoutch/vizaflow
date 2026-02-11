<?php

namespace App\Exports;

use App\Models\Application;
use Illuminate\Database\Eloquent\Builder;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;

class ApplicationsExport implements FromQuery, WithHeadings, WithMapping, ShouldAutoSize
{
    protected ?int $agencyId;
    protected ?int $countryId;
    protected ?string $dateFrom;
    protected ?string $dateTo;

    /**
     * @param  int|null     $agencyId   ID de l'agence sélectionnée
     * @param  int|null     $countryId  ID du pays sélectionné
     * @param  string|null  $dateFrom   Date de début (Y-m-d)
     * @param  string|null  $dateTo     Date de fin (Y-m-d)
     */
    public function __construct(?int $agencyId = null, ?int $countryId = null, ?string $dateFrom = null, ?string $dateTo = null)
    {
        $this->agencyId = $agencyId;
        $this->countryId = $countryId;
        $this->dateFrom = $dateFrom;
        $this->dateTo = $dateTo;
    }

    /**
     * Requête utilisée pour l’export.
     */
    public function query(): Builder
    {
        $query = Application::query()
            ->with(['agency', 'country', 'user']); // adapte les relations à ton modèle

        if ($this->agencyId) {
            $query->where('agency_id', $this->agencyId);
        }

        if ($this->countryId) {
            $query->where('country_id', $this->countryId);
        }

        if ($this->dateFrom) {
            $query->whereDate('created_at', '>=', $this->dateFrom);
        }

        if ($this->dateTo) {
            $query->whereDate('created_at', '<=', $this->dateTo);
        }

        return $query->orderBy('created_at', 'desc');
    }

    /**
     * En-têtes de colonnes.
     */
    public function headings(): array
    {
        return [
            'ID',
            'Date dépôt',
            'Agence',
            'Pays',
            'Demandeur',
            'Type de visa',
            'Statut',
            'Montant payé',
        ];
    }

    /**
     * Mapping d’une ligne d’application vers les colonnes du fichier.
     */
    public function map($application): array
    {
        return [
            $application->id,
            optional($application->created_at)->format('Y-m-d H:i'),
            optional($application->agency)->name,
            optional($application->country)->name,
            $application->applicant_name ?? $application->user->name ?? '',
            $application->visa_type ?? '',
            $application->status ?? '',
            $application->amount_paid ?? 0,
        ];
    }
}
