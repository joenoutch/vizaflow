<?php

namespace App\Filament\Resources\CmsMenuItemResource\Pages;

use App\Filament\Resources\CmsMenuItemResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListCmsMenuItems extends ListRecords
{
    protected static string $resource = CmsMenuItemResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
