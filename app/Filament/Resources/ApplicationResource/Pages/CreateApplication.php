<?php

namespace App\Filament\Resources\ApplicationResource\Pages;

use App\Filament\Resources\ApplicationResource;
use App\Models\Application;
use App\Models\User;
use Filament\Resources\Pages\CreateRecord;

class CreateApplication extends CreateRecord
{
    protected static string $resource = ApplicationResource::class;

    public function getTitle(): string
    {
        return __('Créer une application');
    }

    public function getHeading(): string
    {
        return __('Créer une application');
    }

    protected function afterCreate(): void
    {
        /** @var Application $application */
        $application = $this->record;

        if (method_exists(User::class, 'logActivity')) {
            User::logActivity(
                'application.created',
                'Création de l’application '.$application->reference,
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
