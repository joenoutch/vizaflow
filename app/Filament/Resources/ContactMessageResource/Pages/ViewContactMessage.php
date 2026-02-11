<?php

namespace App\Filament\Resources\ContactMessageResource\Pages;

use App\Filament\Resources\ContactMessageResource;
use Filament\Resources\Pages\ViewRecord;
use Illuminate\Support\Facades\Auth;

class ViewContactMessage extends ViewRecord
{
    protected static string $resource = ContactMessageResource::class;

    protected static ?string $title = 'Détail du message';

    protected function mutateFormDataBeforeFill(array $data): array
    {
        // Marquer comme lu si pas encore lu
        if (is_null($this->record->read_at)) {
            $this->record->update([
                'read_at' => now(),
                'handled_by_user_id' => Auth::id(),
            ]);
        }

        return $data;
    }
}
