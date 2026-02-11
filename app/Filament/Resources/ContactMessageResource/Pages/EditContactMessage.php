<?php

namespace App\Filament\Resources\ContactMessageResource\Pages;

use App\Filament\Resources\ContactMessageResource;
use Filament\Resources\Pages\EditRecord;
use Illuminate\Support\Facades\Auth;

class EditContactMessage extends EditRecord
{
    protected static string $resource = ContactMessageResource::class;

    protected static ?string $title = 'Mettre à jour le message';

    protected function mutateFormDataBeforeSave(array $data): array
    {
        if ($data['status'] === 'done' && is_null($this->record->handled_at)) {
            $data['handled_at'] = now();
            $data['handled_by_user_id'] = Auth::id();
        }

        return $data;
    }
}
