<?php

namespace App\Filament\Pages;

use Filament\Pages\Page;
use Filament\Forms;
use Filament\Forms\Form;
use Illuminate\Support\Facades\Auth;

class Profile extends Page
{
    protected static ?string $navigationIcon  = 'heroicon-o-user-circle';
    protected static ?string $navigationGroup = 'Compte';
    protected static ?string $navigationLabel = 'Mon profil'; // FR
    protected static ?string $title = 'Mon profil';           // FR

    protected static string $view = 'filament.pages.profile';

    public ?array $data = [];

    public function mount(): void
    {
        $user = Auth::user();

        $this->data = [
            'name'   => $user->name,
            'email'  => $user->email,
            'locale' => $user->locale ?? 'fr',
        ];
    }

    public function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make(__('Profil'))
                    ->schema([
                        Forms\Components\TextInput::make('name')
                            ->label(__('Nom complet'))
                            ->required(),

                        Forms\Components\TextInput::make('email')
                            ->label(__('E-mail'))
                            ->disabled(),

                        Forms\Components\Select::make('locale')
                            ->label(__('Langue de l’interface'))
                            ->options([
                                'fr' => 'Français',
                                'en' => 'English',
                            ])
                            ->required(),
                    ])
                    ->columns(2),
            ])
            ->statePath('data');
    }

    public function save(): void
    {
        $user = Auth::user();

        $user->name   = $this->data['name'];
        $user->locale = $this->data['locale'];
        $user->save();

        // mise à jour de la langue dans l’interface en direct
        app()->setLocale($user->locale);

        $this->notify('success', __('Profil mis à jour avec succès.'));
    }
}
