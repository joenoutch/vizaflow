<?php

namespace App\Filament\Resources;

use App\Filament\Resources\CountryResource\Pages;
use App\Models\Country;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Support\Facades\Auth;

class CountryResource extends Resource
{
    protected static ?string $model = Country::class;

    protected static ?string $navigationIcon = 'heroicon-o-globe-alt';

    protected static ?string $navigationGroup = 'Configuration';

    protected static ?string $navigationLabel = 'Pays';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\TextInput::make('code')
                    ->label('Code ISO')
                    ->required()
                    ->maxLength(2),

                Forms\Components\TextInput::make('name_fr')
                    ->label('Nom (FR)')
                    ->required(),

                Forms\Components\TextInput::make('name_en')
                    ->label('Nom (EN)')
                    ->required(),

                Forms\Components\Toggle::make('is_active')
                    ->label('Actif')
                    ->default(true),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('code')
                    ->label('Code')
                    ->sortable()
                    ->searchable(),

                Tables\Columns\TextColumn::make('name_fr')
                    ->label('Nom (FR)')
                    ->sortable()
                    ->searchable(),

                Tables\Columns\TextColumn::make('name_en')
                    ->label('Nom (EN)')
                    ->sortable()
                    ->searchable(),

                Tables\Columns\IconColumn::make('is_active')
                    ->label('Actif')
                    ->boolean(),
            ])
            ->filters([
                Tables\Filters\TernaryFilter::make('is_active')
                    ->label('Actifs')
                    ->boolean()
                    ->nullable(),
            ])
            ->actions([
                Tables\Actions\ViewAction::make(),
                Tables\Actions\EditAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\DeleteBulkAction::make(),
            ]);
    }

	public static function canCreate(): bool
    {
        $user = Auth::user();

        return $user?->can('applications.create') ?? false;
    }
	
	public static function canEdit($record): bool
    {
        $user = Auth::user();

        if (! $user) {
            return false;
        }

        if ($user->hasRole('super_admin')) {
            return true;
        }

        // agency_admin : peut éditer les dossiers de son agence
        if ($user->hasRole('agency_admin') && $user->can('applications.update')) {
            return $record->agency_id === $user->agency_id;
        }

        // agent : peut éditer ses propres dossiers
        if ($user->hasRole('agent') && $user->can('applications.update')) {
            return $record->created_by === $user->id;
        }

        return false;
    }
	
	public static function canDelete($record): bool
    {
        $user = Auth::user();

        if (! $user) {
            return false;
        }

        if ($user->hasRole('super_admin')) {
            return true;
        }

        // Option : interdiction de suppression hors super_admin
        return false;
    }

	public static function canViewAny(): bool
    {
        $user = Auth::user();

        if (! $user) {
            return false;
        }

        // super admin : tout voir
        if ($user->hasRole('super_admin')) {
            return true;
        }

        // permission fine :
        return $user->can('applications.view_any')
            || $user->can('applications.view_agency')
            || $user->can('applications.view_own');
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListCountries::route('/'),
            'create' => Pages\CreateCountry::route('/create'),
            'view' => Pages\ViewCountry::route('/{record}'),
            'edit' => Pages\EditCountry::route('/{record}/edit'),
        ];
    }
}
