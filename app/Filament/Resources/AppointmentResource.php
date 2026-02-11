<?php

namespace App\Filament\Resources;

use App\Filament\Resources\AppointmentResource\Pages;
use App\Models\Application;
use App\Models\Appointment;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Support\Facades\Auth;

class AppointmentResource extends Resource
{
    protected static ?string $model = Appointment::class;

    protected static ?string $navigationIcon = 'heroicon-o-calendar-days';
    protected static ?string $navigationGroup = 'Rendez-vous';
    protected static ?string $navigationLabel = 'Rendez-vous';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Select::make('application_id')
                    ->label('Dossier')
                    ->options(
                        Application::query()
                            ->orderByDesc('id')
                            ->pluck('reference', 'id')
                    )
                    ->searchable()
                    ->required(),

                Forms\Components\DatePicker::make('date')
                    ->label('Date')
                    ->required(),

                Forms\Components\TimePicker::make('time')
                    ->label('Heure')
                    ->required(),

                Forms\Components\TextInput::make('location')
                    ->label('Lieu')
                    ->maxLength(255),

                Forms\Components\Select::make('status')
                    ->label('Statut')
                    ->options(Appointment::getStatusOptions())
                    ->default(Appointment::STATUS_SCHEDULED)
                    ->required(),

                Forms\Components\TextInput::make('slot_capacity')
                    ->label('Capacité (personnes)')
                    ->numeric()
                    ->minValue(1)
                    ->default(1),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('date')
                    ->label('Date')
                    ->date('d/m/Y')
                    ->sortable(),

                Tables\Columns\TextColumn::make('time')
                    ->label('Heure')
                    ->time('H:i')
                    ->sortable(),

                Tables\Columns\TextColumn::make('application.reference')
                    ->label('Dossier')
                    ->searchable(),

                Tables\Columns\TextColumn::make('location')
                    ->label('Lieu')
                    ->searchable(),

                Tables\Columns\BadgeColumn::make('status')
                    ->label('Statut')
                    ->formatStateUsing(fn (string $state) => Appointment::getStatusOptions()[$state] ?? $state),
            ])
            ->filters([])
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
            'index' => Pages\ListAppointments::route('/'),
            'create' => Pages\CreateAppointment::route('/create'),
            'view' => Pages\ViewAppointment::route('/{record}'),
            'edit' => Pages\EditAppointment::route('/{record}/edit'),
        ];
    }
}
