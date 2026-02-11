<?php

namespace App\Filament\Resources\CmsArticleResource\Pages;

use App\Filament\Resources\CmsArticleResource;
use Filament\Actions;
use Filament\Resources\Pages\CreateRecord;

class CreateCmsArticle extends CreateRecord
{
    protected static string $resource = CmsArticleResource::class;
}
