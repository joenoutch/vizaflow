<?php

namespace App\Filament\Resources\ContactMessageResource\Pages;

use App\Filament\Resources\ContactMessageResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListContactMessages extends ListRecords
{
    protected static string $resource = ContactMessageResource::class;

    protected function getHeaderActions(): array
    {
        // On empêche la création manuelle depuis le back-office
        return [
            // Pas de CreateAction ici
        ];
    }

    protected static ?string $title = 'Messages de contact';
}
