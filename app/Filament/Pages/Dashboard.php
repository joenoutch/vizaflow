<?php

namespace App\Filament\Pages;

use App\Filament\Widgets\VizaFlowApplicationsChart;
use App\Filament\Widgets\VizaFlowSecurityAlertsWidget;
use App\Filament\Widgets\VizaFlowStatsOverview;
use App\Filament\Widgets\VizaFlowTopVisaTypes;
use App\Models\Agency;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Pages\Dashboard as BaseDashboard;
use Filament\Pages\Dashboard\Concerns\HasFiltersForm;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Auth;

class Dashboard extends BaseDashboard
{
    use HasFiltersForm;

    protected static ?string $navigationIcon  = 'heroicon-o-home';
    protected static ?string $navigationLabel = 'Tableau de bord VizaFlow';
    protected static ?string $title           = 'Tableau de bord VizaFlow';

    public function getHeading(): string
    {
        return __('Tableau de bord VizaFlow');
    }

    /**
     * Détermine si l'utilisateur connecté est traité comme "super admin".
     *
     * On supporte plusieurs conventions possibles :
     *  - méthode isSuperAdmin() sur le modèle User
     *  - colonne "role" ∈ [super_admin, admin, owner, root]
     *  - booléen "is_super_admin"
     *  - aucune agence associée (agency_id NULL) = compte siège
     *
     * 👉 Tu peux ensuite ne garder que la stratégie que tu préfères.
     */
    private function userIsSuperAdmin(): bool
    {
        $user = Auth::user();

        if (! $user) {
            return false;
        }

        // 1) Méthode dédiée sur le modèle User
        if (method_exists($user, 'isSuperAdmin') && $user->isSuperAdmin()) {
            return true;
        }

        // 2) Colonne "role"
        $role = $user->role ?? null;
        if (in_array($role, ['super_admin', 'admin', 'owner', 'root'], true)) {
            return true;
        }

        // 3) Booléen "is_super_admin"
        if (property_exists($user, 'is_super_admin') && (bool) $user->is_super_admin) {
            return true;
        }

        // 4) Aucun rattachement à une agence = compte siège
        if (property_exists($user, 'agency_id') && $user->agency_id === null) {
            return true;
        }

        return false;
    }

    /**
     * Filtre global "Agence".
     *
     * 👉 Visible UNIQUEMENT pour les comptes reconnus comme super admin.
     * 👉 Les autres rôles n'ont aucun select d'agence.
     */
    public function filtersForm(Form $form): Form
    {
        if (! $this->userIsSuperAdmin()) {
            // Pas de filtres visibles pour les non super admin
            return $form->schema([]);
        }

        return $form->schema([
            Forms\Components\Select::make('agency_id')
                ->label(__('Agence'))
                ->options(
                    Agency::query()
                        ->orderBy('name')
                        ->pluck('name', 'id')
                )
                ->searchable()
                ->preload()
                ->placeholder(__('Toutes les agences')),
        ]);
    }

    /**
     * Footer spécifique du Dashboard (copyright VizaFlow / Emyo Facilitator).
     */
    public function getFooter(): ?View
    {
        return view('filament.dashboard-footer');
    }

    public function getWidgets(): array
    {
        return [
            VizaFlowStatsOverview::class,
            VizaFlowApplicationsChart::class,
            VizaFlowTopVisaTypes::class,
            VizaFlowSecurityAlertsWidget::class,
        ];
    }
}
