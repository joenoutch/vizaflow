<?php

namespace App\Filament\Widgets;

use App\Models\Agency;
use App\Models\Application;
use App\Models\Appointment;
use App\Models\Payment;
use Filament\Widgets\Concerns\InteractsWithPageFilters;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Card;
use Illuminate\Support\Facades\Auth;

class VizaFlowStatsOverview extends BaseWidget
{
    use InteractsWithPageFilters;

    protected ?string $heading = 'Indicateurs clés';
    protected static ?int $sort = 1;

    protected static ?string $pollingInterval = '30s';

    private function getActiveAgencyId(): ?int
	{
		$user = Auth::user();
		$role = $user?->role ?? null;
		$userAgencyId = $user?->agency_id ?? null;

		$filters = $this->filters ?? [];
		$selected = $filters['agency_id'] ?? null;

		// 🟢 Cas 1 : super_admin → il a le droit d’utiliser le filtre global
		if ($role === 'super_admin') {
			if (! empty($selected)) {
				return (int) $selected;
			}

			// super_admin sans filtre = toutes agences
			return null;
		}

		// 🔒 Cas 2 : tous les autres rôles → verrouillés sur leur agence
		if (! empty($userAgencyId)) {
			return (int) $userAgencyId;
		}

		// Cas extrême : pas d’agence associée → toutes (ou aucune selon ton choix)
		return null;
	}

    public function getCards(): array
    {
        $agencyId = $this->getActiveAgencyId();

        $applicationsQuery = Application::query();
        $pendingQuery      = Application::query()->where('status', 'pending');
        $approvedQuery     = Application::query()->where('status', 'approved');
        $paymentsQuery     = Payment::query();
        $appointmentsQuery = Appointment::query()->whereDate('date', now()->toDateString());
        $agenciesQuery     = Agency::query();

        if ($agencyId) {
            $applicationsQuery->where('agency_id', $agencyId);
            $pendingQuery->where('agency_id', $agencyId);
            $approvedQuery->where('agency_id', $agencyId);
            $paymentsQuery->where('agency_id', $agencyId);
            $appointmentsQuery->where('agency_id', $agencyId);
            $agenciesQuery->where('id', $agencyId);
        }

        $applicationsCount = $applicationsQuery->count();
        $pendingCount      = $pendingQuery->count();
        $approvedCount     = $approvedQuery->count();
        $totalPayments     = $paymentsQuery->sum('amount');
        $todayAppointments = $appointmentsQuery->count();
        $agenciesCount     = $agenciesQuery->count();

        return [
            Card::make(__('Dossiers de visa'), number_format($applicationsCount, 0, ',', ' '))
                ->description(__('Total des demandes enregistrées'))
                ->icon('heroicon-o-briefcase')
                ->color('primary'),

            Card::make(__('En attente'), number_format($pendingCount, 0, ',', ' '))
                ->description(__('Dossiers en cours de traitement'))
                ->icon('heroicon-o-clock')
                ->color('warning'),

            Card::make(__('Approuvés'), number_format($approvedCount, 0, ',', ' '))
                ->description(__('Décisions favorables'))
                ->icon('heroicon-o-check-badge')
                ->color('success'),

            Card::make(__('Encaissements'), number_format($totalPayments, 0, ',', ' '))
                ->description(__('Montant total des paiements'))
                ->icon('heroicon-o-banknotes')
                ->color('success'),

            Card::make(__('Rendez-vous du jour'), number_format($todayAppointments, 0, ',', ' '))
                ->description(__('Entretiens prévus aujourd’hui'))
                ->icon('heroicon-o-calendar-days')
                ->color('info'),

            Card::make(__('Agences couvertes'), number_format($agenciesCount, 0, ',', ' '))
                ->description(__('Agences prises en compte'))
                ->icon('heroicon-o-building-office')
                ->color('secondary'),
        ];
    }
}
