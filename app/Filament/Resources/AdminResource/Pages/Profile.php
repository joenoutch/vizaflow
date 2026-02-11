<?php

namespace App\Filament\Resources\AdminResource\Pages;

use Filament\Pages\Page;
use Filament\Forms;
use Filament\Forms\Form;
use Illuminate\Support\Facades\Auth;
use App\Filament\Resources\AdminResource;

class Profile extends Page
{
    protected static ?string $navigationIcon  = 'heroicon-o-user-circle';
    protected static ?string $navigationLabel = 'Mon profil';
    protected static ?string $navigationGroup = 'Compte';

    protected static string $view = 'filament.pages.profile';

    public ?array $data = [];

    public function mount(): void
    {
        $user      = Auth::user();
        $this->data = [
            'name'   => $user->name,
            'email'  => $user->email,
            'locale' => $user->locale,
        ];
    }

    public function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\TextInput::make('name')
                    ->label('Nom complet')
                    ->required(),

                Forms\Components\TextInput::make('email')
                    ->label('E-mail')
                    ->email()
                    ->disabled(),

                Forms\Components\Select::make('language')
					->label(__('Langue de l’interface'))
					->options([
						'fr' => 'Français',
						'en' => 'English',
					])
					->required(),
            ])
            ->statePath('data');
    }

    public function save(): void
    {
        $user = Auth::user();

        $user->name   = $this->data['name'];
        $user->locale = $this->data['locale'];
        $user->save();

        app()->setLocale($user->locale);

        $this->notify('success', 'Profil mis à jour.');
    }
}
