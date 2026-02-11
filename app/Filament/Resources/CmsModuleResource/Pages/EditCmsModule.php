<?php

namespace App\Filament\Resources\CmsModuleResource\Pages;

use App\Filament\Resources\CmsModuleResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditCmsModule extends EditRecord
{
    protected static string $resource = CmsModuleResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
