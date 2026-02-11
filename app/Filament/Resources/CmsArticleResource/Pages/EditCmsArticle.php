<?php

namespace App\Filament\Resources\CmsArticleResource\Pages;

use App\Filament\Resources\CmsArticleResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditCmsArticle extends EditRecord
{
    protected static string $resource = CmsArticleResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
