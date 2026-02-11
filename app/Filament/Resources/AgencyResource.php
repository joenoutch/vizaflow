<?php

namespace App\Filament\Resources;

use App\Filament\Resources\AgencyResource\Pages;
use App\Models\Agency;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Auth;

class AgencyResource extends Resource
{
    protected static ?string $model = Agency::class;

    protected static ?string $navigationIcon  = 'heroicon-o-building-office-2';
    protected static ?string $navigationLabel = 'Agences';
    protected static ?string $pluralModelLabel = 'Agences';
    protected static ?string $modelLabel       = 'Agence';
    protected static ?string $navigationGroup  = 'Configuration';

    /**
     * Formulaire de création / édition d’une agence.
     */
    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\TextInput::make('name')
                ->label(__('Nom de l’agence'))
                ->required()
                ->maxLength(255),

            Forms\Components\TextInput::make('code')
                ->label(__('Code'))
                ->required()
                ->maxLength(255)
                ->unique(ignoreRecord: true),

            Forms\Components\TextInput::make('country')
                ->label(__('Pays (code ISO)'))
                ->default('CM')
                ->maxLength(2)
                ->helperText(__('Exemple : CM, FR, BE…')),

            Forms\Components\TextInput::make('city')
                ->label(__('Ville'))
                ->maxLength(255),

            Forms\Components\TextInput::make('address')
                ->label(__('Adresse'))
                ->maxLength(255),

            Forms\Components\TextInput::make('phone')
                ->label(__('Téléphone'))
                ->tel()
                ->maxLength(255),

            Forms\Components\TextInput::make('email')
                ->label(__('Email'))
                ->email()
                ->maxLength(255),

            Forms\Components\Toggle::make('is_active')
                ->label(__('Active'))
                ->default(true),
        ])->columns(2);
    }

    /**
     * Query de base, scoped selon le rôle.
     */
    public static function getEloquentQuery(): Builder
    {
        $user  = Auth::user();
        $query = Agency::query();

        if (! $user) {
            // Aucun accès si non authentifié (sécurité)
            return $query->whereRaw('1 = 0');
        }

        // super_admin : voit toutes les agences
        if (method_exists($user, 'isSuperAdmin') && $user->isSuperAdmin()) {
            return $query;
        }

        // agency_admin : voit uniquement son agence
        if (method_exists($user, 'isAgencyAdmin') && $user->isAgencyAdmin() && ! is_null($user->agency_id)) {
            return $query->where('id', $user->agency_id);
        }

        // Les autres rôles ne voient aucune agence dans cette Resource
        return $query->whereRaw('1 = 0');
    }

    /**
     * Table liste des agences.
     */
    public static function table(Table $table): Table
    {
        return $table
            ->query(static::getEloquentQuery())
            ->columns([
                Tables\Columns\TextColumn::make('name')
                    ->label(__('Nom'))
                    ->searchable()
                    ->sortable(),

                Tables\Columns\TextColumn::make('code')
                    ->label(__('Code'))
                    ->searchable()
                    ->sortable(),

                Tables\Columns\TextColumn::make('country')
                    ->label(__('Pays'))
                    ->sortable(),

                Tables\Columns\TextColumn::make('city')
                    ->label(__('Ville'))
                    ->searchable()
                    ->sortable(),

                Tables\Columns\TextColumn::make('phone')
                    ->label(__('Téléphone'))
                    ->toggleable(isToggledHiddenByDefault: true),

                Tables\Columns\TextColumn::make('email')
                    ->label(__('Email'))
                    ->toggleable(isToggledHiddenByDefault: true),

                Tables\Columns\IconColumn::make('is_active')
                    ->label(__('Active'))
                    ->boolean(),

                Tables\Columns\TextColumn::make('created_at')
                    ->label(__('Créée le'))
                    ->dateTime('d/m/Y H:i')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                Tables\Filters\TernaryFilter::make('is_active')
                    ->label(__('Statut'))
                    ->nullable()
                    ->trueLabel(__('Actives'))
                    ->falseLabel(__('Inactives'))
                    ->placeholder(__('Toutes')),
            ])
            ->actions([
                Tables\Actions\ViewAction::make()
                    ->label(__('Voir')),
                Tables\Actions\EditAction::make()
                    ->label(__('Modifier')),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make()
                        ->label(__('Supprimer')),
                ]),
            ]);
    }

    /**
     * Permissions d’accès à la Resource au niveau Filament.
     */

    public static function canViewAny(): bool
    {
        $user = Auth::user();

        if (! $user) {
            return false;
        }

        // Seul super_admin (et éventuellement agency_admin) voit le menu Agences
        if (method_exists($user, 'isSuperAdmin') && $user->isSuperAdmin()) {
            return true;
        }

        // Si tu veux que agency_admin voie SON agence via ce menu, mets true ici :
        if (method_exists($user, 'isAgencyAdmin') && $user->isAgencyAdmin()) {
            return true;
        }

        return false;
    }

    public static function canView($record): bool
    {
        $user = Auth::user();

        if (! $user) {
            return false;
        }

        if (method_exists($user, 'isSuperAdmin') && $user->isSuperAdmin()) {
            return true;
        }

        // agency_admin : seulement son agence
        if (method_exists($user, 'isAgencyAdmin') && $user->isAgencyAdmin() && ! is_null($user->agency_id)) {
            return $record->id === $user->agency_id;
        }

        return false;
    }

    public static function canCreate(): bool
    {
        $user = Auth::user();

        // Seul super_admin peut créer des agences
        return $user && method_exists($user, 'isSuperAdmin') && $user->isSuperAdmin();
    }

    public static function canEdit($record): bool
    {
        $user = Auth::user();

        if (! $user) {
            return false;
        }

        if (method_exists($user, 'isSuperAdmin') && $user->isSuperAdmin()) {
            return true;
        }

        // agency_admin : peut éditer uniquement SON agence
        if (method_exists($user, 'isAgencyAdmin') && $user->isAgencyAdmin() && ! is_null($user->agency_id)) {
            return $record->id === $user->agency_id;
        }

        return false;
    }

    public static function canDelete($record): bool
    {
        $user = Auth::user();

        if (! $user) {
            return false;
        }

        // En pratique, on limite la suppression aux super_admin
        return method_exists($user, 'isSuperAdmin') && $user->isSuperAdmin();
    }

    public static function canRestore($record): bool
    {
        return false;
    }

    public static function canForceDelete($record): bool
    {
        return false;
    }

    /**
     * Relations éventuelles (agents d’une agence, applications liées…)
     */
    public static function getRelations(): array
    {
        return [
            // ex: Relations\AgentsRelationManager::class,
        ];
    }

    /**
     * Pages Filament (index, create, view, edit).
     */
    public static function getPages(): array
    {
        return [
            'index'  => Pages\ListAgencies::route('/'),
            'create' => Pages\CreateAgency::route('/create'),
            'view'   => Pages\ViewAgency::route('/{record}'),
            'edit'   => Pages\EditAgency::route('/{record}/edit'),
        ];
    }
}
