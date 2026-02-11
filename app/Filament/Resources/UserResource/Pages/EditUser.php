<?php

namespace App\Filament\Resources\UserResource\Pages;

use App\Filament\Resources\UserResource;
use App\Models\User;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;
use Illuminate\Support\Facades\Hash;

class EditUser extends EditRecord
{
    protected static string $resource = UserResource::class;

    public function getTitle(): string
    {
        return __('Modifier l’utilisateur');
    }

    public function getHeading(): string
    {
        return __('Modifier l’utilisateur');
    }

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make()
                ->label(__('Supprimer'))
                ->after(function (User $record) {
                    if (method_exists(User::class, 'logActivity')) {
                        User::logActivity(
                            'user.deleted',
                            'Suppression de l’utilisateur '.$record->email,
                            [
                                'target_user_id' => $record->id,
                                'role'           => $record->role,
                                'agency_id'      => $record->agency_id,
                            ]
                        );
                    }
                }),
        ];
    }

    protected function mutateFormDataBeforeSave(array $data): array
    {
        if (! empty($data['password'])) {
            $data['password'] = Hash::make($data['password']);
        } else {
            unset($data['password']);
        }

        return $data;
    }

    protected function afterSave(): void
    {
        /** @var User $user */
        $user = $this->record;

        if (method_exists(User::class, 'logActivity')) {
            User::logActivity(
                'user.updated',
                'Mise à jour du profil utilisateur '.$user->email,
                [
                    'target_user_id' => $user->id,
                    'role'           => $user->role,
                    'agency_id'      => $user->agency_id,
                ]
            );
        }
    }
}
