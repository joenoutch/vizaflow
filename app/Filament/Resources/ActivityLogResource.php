<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ActivityLogResource\Pages;
use App\Models\ActivityLog;
use Filament\Forms;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class ActivityLogResource extends Resource
{
    protected static ?string $model = ActivityLog::class;

    protected static ?string $navigationIcon  = 'heroicon-o-queue-list';
    protected static ?string $navigationLabel = 'Journal d’activité';
    protected static ?string $navigationGroup = 'Administration';
    protected static ?int    $navigationSort  = 99;

    public static function form(Forms\Form $form): Forms\Form
    {
        // Lecture seule => pas de formulaire d’édition / création
        return $form->schema([]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('created_at')
                    ->label('Date / heure')
                    ->dateTime('d/m/Y H:i')
                    ->sortable()
                    ->searchable(),

                Tables\Columns\TextColumn::make('user.name')
                    ->label('Utilisateur')
                    ->toggleable()
                    ->searchable(),

                Tables\Columns\TextColumn::make('agency.name')
                    ->label('Agence')
                    ->toggleable()
                    ->sortable(),

                Tables\Columns\TextColumn::make('action')
                    ->label('Action')
                    ->searchable(),

                Tables\Columns\TextColumn::make('target_type')
                    ->label('Type')
                    ->formatStateUsing(fn (?string $state) => $state ? class_basename($state) : null)
                    ->toggleable(isToggledHiddenByDefault: true),

                Tables\Columns\TextColumn::make('target_id')
                    ->label('ID cible')
                    ->toggleable(isToggledHiddenByDefault: true),

                Tables\Columns\TextColumn::make('ip_address')
                    ->label('IP')
                    ->toggleable(isToggledHiddenByDefault: true),

                Tables\Columns\TextColumn::make('method')
                    ->label('Méthode')
                    ->toggleable(isToggledHiddenByDefault: true),

                Tables\Columns\TextColumn::make('url')
                    ->label('URL')
                    ->wrap()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                // Tu pourras ajouter plus tard : filtre par action, par modèle, par utilisateur, etc.
            ])
            ->defaultSort('created_at', 'desc')
            ->actions([
                // Journal en lecture seule
            ])
            ->bulkActions([]);
    }

    public static function getEloquentQuery(): Builder
    {
        $query = parent::getEloquentQuery();
        $user  = auth()->user();

        if (! $user) {
            return $query->whereRaw('1 = 0');
        }

        // Super-admin / auditor : voient tout
        if ($user->hasRole('super_admin') || $user->hasRole('auditor')) {
            return $query;
        }

        // Autres : uniquement leur agence
        if ($user->agency_id) {
            $query->where('agency_id', $user->agency_id);
        }

        return $query;
    }

    // ---------- RBAC lecture seule ----------

    public static function canViewAny(): bool
    {
        return auth()->user()?->can('activity_logs.view') ?? false;
    }

    public static function canView($record): bool
    {
        return static::canViewAny();
    }

    public static function canCreate(): bool
    {
        return false;
    }

    public static function canEdit($record): bool
    {
        return false;
    }

    public static function canDelete($record): bool
    {
        return false;
    }

    public static function canDeleteAny(): bool
    {
        return false;
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListActivityLogs::route('/'),
        ];
    }
}
