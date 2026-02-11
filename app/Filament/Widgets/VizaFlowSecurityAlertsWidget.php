<?php

namespace App\Filament\Widgets;

use App\Models\ActivityLog;
use App\Models\User;
use Filament\Tables;
use Filament\Widgets\Concerns\InteractsWithPageFilters;
use Filament\Widgets\TableWidget as BaseWidget;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\StreamedResponse;

class VizaFlowSecurityAlertsWidget extends BaseWidget
{
    use InteractsWithPageFilters;

    protected static ?string $heading = 'Alertes sécurité & anti-fraude';
    protected static ?int $sort = 30;

    public function getActiveAgencyId(): ?int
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
		$suspiciousActions = [
			'auth.login_failed',
			'auth.login_locked',
			'payment.failed',
			'payment.initiated_mobile_money',
			'user.blocked',
			'fraud.suspected',
		];

		$query = ActivityLog::query()
			->whereIn('action', $suspiciousActions)
			->where('created_at', '>=', now()->subDays(7))
			->orderByDesc('created_at');

		if ($agencyId = $this->getActiveAgencyId()) {
			$query->where('agency_id', $agencyId);
		}

		return $query;
	}

    public function getTableColumns(): array
    {
        return [
            Tables\Columns\TextColumn::make('created_at')
                ->label(__('Date'))
                ->dateTime('d/m/Y H:i')
                ->sortable(),

            Tables\Columns\TextColumn::make('action')
                ->label(__('Action'))
                ->formatStateUsing(function (string $state) {
                    return match ($state) {
                        'auth.login_failed'              => __('Connexion échouée'),
                        'auth.login_locked'              => __('Compte verrouillé'),
                        'payment.failed'                 => __('Paiement échoué'),
                        'payment.initiated_mobile_money' => __('Tentative Mobile Money'),
                        'user.blocked'                   => __('Utilisateur bloqué'),
                        'fraud.suspected'                => __('Suspicion de fraude'),
                        default                          => $state,
                    };
                })
                ->badge(),

            Tables\Columns\TextColumn::make('user.name')
                ->label(__('Utilisateur'))
                ->formatStateUsing(function ($state, $record) {
                    if (! $record->user_id) {
                        return '-';
                    }

                    /** @var User|null $user */
                    $user = User::find($record->user_id);

                    return $user?->name ?? '-';
                })
                ->limit(30),

            Tables\Columns\TextColumn::make('ip_address')
                ->label('IP')
                ->toggleable(),

            Tables\Columns\TextColumn::make('metadata')
                ->label(__('Détails'))
                ->formatStateUsing(function ($state) {
                    if (is_array($state)) {
                        $state = json_encode($state);
                    }

                    return mb_strimwidth((string) $state, 0, 80, '…');
                })
                ->wrap()
                ->toggleable(isToggledHiddenByDefault: true),
        ];
    }

    public function getTableFilters(): array
    {
        // Tous les filtres passent désormais par le "filtre global" du dashboard
        return [];
    }

    public function getTableHeaderActions(): array
    {
        return [
            Tables\Actions\Action::make('exportCsv')
                ->label(__('Exporter en CSV'))
                ->icon('heroicon-o-arrow-down-tray')
                ->action(function (): StreamedResponse {
                    $fileName = 'vizaflow_security_alerts_' . now()->format('Ymd_His') . '.csv';

                    $records = $this->getTableQuery()->limit(100)->get();

                    return response()->streamDownload(function () use ($records) {
                        $handle = fopen('php://output', 'w');

                        fputcsv($handle, ['Date', 'Action', 'Utilisateur', 'IP', 'Détails']);

                        foreach ($records as $record) {
                            /** @var User|null $user */
                            $user = $record->user_id ? User::find($record->user_id) : null;

                            fputcsv($handle, [
                                $record->created_at?->format('Y-m-d H:i:s'),
                                $record->action,
                                $user?->name ?? '-',
                                $record->ip_address,
                                is_array($record->metadata)
                                    ? json_encode($record->metadata)
                                    : (string) $record->metadata,
                            ]);
                        }

                        fclose($handle);
                    }, $fileName, [
                        'Content-Type' => 'text/csv',
                    ]);
                }),
        ];
    }

    public function getTableEmptyStateHeading(): ?string
    {
        return __('Aucune alerte critique sur les 7 derniers jours. ✅');
    }

    public function getTableRecordsPerPage(): int
    {
        return 5;
    }
}
