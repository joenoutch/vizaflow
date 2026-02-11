<?php

namespace App\Filament\Resources;

use App\Filament\Resources\UserResource\Pages;
use App\Models\Agency;
use App\Models\User;
use Filament\Facades\Filament;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Forms\Components\Grid;
use Filament\Forms\Components\Section;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Forms\Components\FileUpload;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ViewColumn;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Spatie\Permission\Models\Role;

class UserResource extends Resource
{
    protected static ?string $model = User::class;

    protected static ?string $navigationIcon  = 'heroicon-o-users';
    protected static ?string $navigationGroup = 'Configuration';
    protected static ?int    $navigationSort  = 10;

    protected static ?string $navigationLabel   = 'Utilisateurs';
    protected static ?string $pluralLabel       = 'Utilisateurs';
    protected static ?string $modelLabel        = 'Utilisateur';
    protected static ?string $pluralModelLabel  = 'Utilisateurs';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Section::make('Informations principales')
                    ->schema([
                        Grid::make(2)->schema([
                            TextInput::make('name')
                                ->label('Nom complet')
                                ->required()
                                ->maxLength(255),

                            TextInput::make('email')
                                ->label('Email')
                                ->email()
                                ->required()
                                ->maxLength(255)
                                ->unique(
                                    table: User::class,
                                    column: 'email',
                                    ignoreRecord: true,
                                ),
                        ]),

                        Grid::make(2)->schema([
                            TextInput::make('password')
                                ->label('Mot de passe')
                                ->password()
                                ->maxLength(255)
                                ->dehydrateStateUsing(fn ($state) => filled($state) ? bcrypt($state) : null)
                                ->dehydrated(fn ($state) => filled($state))
                                ->required(fn (string $operation): bool => $operation === 'create'),

                            Select::make('agency_id')
                                ->label('Agence')
                                ->relationship('agency', 'name')
                                ->searchable()
                                ->preload()
                                ->nullable(),
                        ]),

                        Grid::make(2)->schema([
                            Toggle::make('is_active')
                                ->label('Compte actif')
                                ->default(true),

                            Select::make('locale')
                                ->label('Langue préférée')
                                ->options([
                                    'fr' => 'Français',
                                    'en' => 'Anglais',
                                ])
                                ->default('fr')
                                ->nullable(),
                        ]),
                    ])
                    ->columns(1),

                Section::make('Rôles & Permissions')
                    ->schema([
                        Select::make('roles')
                            ->label('Rôles')
                            ->multiple()
                            ->preload()
                            ->relationship('roles', 'name')
                            ->helperText('Attribuez un ou plusieurs rôles à cet utilisateur.'),
                    ])
                    ->collapsible(),

                Section::make('Avatar')
                    ->schema([
                        FileUpload::make('profile_photo_path')
                            ->label('Photo de profil')
                            ->image()
                            ->directory('avatars')
                            ->disk('public')
							->visibility('public')
							->downloadable()
                            ->imageEditor()
							->columnSpanFull()
                            ->previewable(),
                    ])
                    ->collapsible(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                ViewColumn::make('avatar_with_role')
                    ->view('filament.tables.columns.avatar-with-role')
                    ->label(''),

                TextColumn::make('name')
                    ->label('Nom')
                    ->sortable()
                    ->searchable(),

                TextColumn::make('email')
                    ->label('Email')
                    ->sortable()
                    ->searchable(),

                TextColumn::make('agency.name')
                    ->label('Agence')
                    ->sortable()
                    ->toggleable(),

                TextColumn::make('roles.name')
                    ->label('Rôle(s)')
                    ->badge()
                    ->separator(',')
                    ->toggleable(),

                TextColumn::make('is_active')
                    ->label('Statut')
                    ->badge()
                    ->formatStateUsing(fn ($state) => $state ? 'Actif' : 'Inactif')
                    ->color(fn ($state) => $state ? 'success' : 'danger'),

                TextColumn::make('created_at')
                    ->label('Créé le')
                    ->dateTime('d/m/Y H:i')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('agency')
                    ->label('Agence')
                    ->relationship('agency', 'name'),

                Tables\Filters\TernaryFilter::make('is_active')
                    ->label('Actif')
                    ->placeholder('Tous')
                    ->trueLabel('Actifs')
                    ->falseLabel('Inactifs'),
            ])
            ->actions([
                Tables\Actions\ViewAction::make(),
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }

    /**
     * Limitation de la requête selon le rôle (optionnel).
     */
    public static function getEloquentQuery(): Builder
    {
        $query = parent::getEloquentQuery();

        /** @var User|null $user */
        $user = auth()->user();

        if (! $user) {
            return $query->whereRaw('1 = 0');
        }

        // Super admin voit tout
        if ($user->hasRole('super_admin')) {
            return $query;
        }

        // Agency admin / agent : uniquement les users de la même agence
        if ($user->hasAnyRole(['agency_admin', 'agent', 'accountant', 'auditor'])) {
            return $query->where('agency_id', $user->agency_id);
        }

        // fallback ultra restrictif
        return $query->where('id', $user->id);
    }

    public static function getPages(): array
    {
        return [
            'index'  => Pages\ListUsers::route('/'),
            'create' => Pages\CreateUser::route('/create'),
            'view'   => Pages\ViewUser::route('/{record}'),
            'edit'   => Pages\EditUser::route('/{record}/edit'),
        ];
    }
}
