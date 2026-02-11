<?php

namespace App\Filament\Resources\CmsMenuItemResource\Pages;

use App\Filament\Resources\CmsMenuItemResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditCmsMenuItem extends EditRecord
{
    protected static string $resource = CmsMenuItemResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
