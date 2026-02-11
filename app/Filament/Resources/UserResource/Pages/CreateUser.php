<?php

namespace App\Filament\Resources\UserResource\Pages;

use App\Filament\Resources\UserResource;
use App\Models\User;
use Filament\Resources\Pages\CreateRecord;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class CreateUser extends CreateRecord
{
    protected static string $resource = UserResource::class;

    public function getTitle(): string
    {
        return __('Créer un utilisateur');
    }

    public function getHeading(): string
    {
        return __('Créer un utilisateur');
    }

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        if (! empty($data['password'])) {
            $data['password'] = Hash::make($data['password']);
        } else {
            // Mot de passe aléatoire pour satisfaire la BDD
            $data['password'] = Hash::make(Str::random(32));
        }

        return $data;
    }

    protected function afterCreate(): void
    {
        /** @var User $user */
        $user = $this->record;

        if (method_exists(User::class, 'logActivity')) {
            User::logActivity(
                'user.created',
                'Création de l’utilisateur '.$user->email,
                [
                    'target_user_id' => $user->id,
                    'role'           => $user->role,
                    'agency_id'      => $user->agency_id,
                ]
            );
        }
    }
}
