<?php

namespace App\Filament\Resources\ApplicationResource\Pages;

use App\Filament\Resources\ApplicationResource;
use App\Models\Application;
use App\Models\User;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditApplication extends EditRecord
{
    protected static string $resource = ApplicationResource::class;

    public function getTitle(): string
    {
        return __('Modifier l’application');
    }

    public function getHeading(): string
    {
        return __('Modifier l’application');
    }

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make()
                ->label(__('Supprimer'))
                ->after(function (Application $record) {
                    if (method_exists(User::class, 'logActivity')) {
                        User::logActivity(
                            'application.deleted',
                            'Suppression de l’application '.$record->reference,
                            [
                                'application_id' => $record->id,
                                'agency_id'      => $record->agency_id,
                                'status'         => $record->status,
                            ]
                        );
                    }
                }),
        ];
    }

    protected function afterSave(): void
    {
        /** @var Application $application */
        $application = $this->record;

        if (method_exists(User::class, 'logActivity')) {
            User::logActivity(
                'application.updated',
                'Mise à jour de l’application '.$application->reference,
                [
                    'application_id' => $application->id,
                    'agency_id'      => $application->agency_id,
                    'status'         => $application->status,
                    'payment_status' => $application->payment_status,
                ]
            );
        }
    }
}
