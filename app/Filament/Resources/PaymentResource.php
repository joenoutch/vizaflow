<?php

namespace App\Filament\Resources;

use App\Filament\Resources\PaymentResource\Pages;
use App\Models\Application;
use App\Models\Payment;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Auth;

class PaymentResource extends Resource
{
    protected static ?string $model = Payment::class;

    protected static ?string $navigationIcon = 'heroicon-o-credit-card';
    protected static ?string $navigationGroup = 'Finances';
    protected static ?string $navigationLabel = 'Paiements';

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

                Forms\Components\TextInput::make('amount')
                    ->label('Montant')
                    ->numeric()
                    ->required(),

                Forms\Components\TextInput::make('currency')
                    ->label('Devise')
                    ->default('XAF')
                    ->maxLength(3),

                Forms\Components\Select::make('provider')
                    ->label('Fournisseur')
                    ->options([
                        'mtn_momo'     => 'MTN MoMo',
                        'orange_money' => 'Orange Money',
                        'cash'         => 'Cash',
                        'card'         => 'Carte',
                    ])
                    ->required(),

                Forms\Components\Select::make('status')
                    ->label('Statut')
                    ->options(Payment::getStatusOptions())
                    ->required(),

                Forms\Components\TextInput::make('internal_reference')
                    ->label('Référence interne')
                    ->helperText('Générée automatiquement si vide.')
                    ->maxLength(255),

                Forms\Components\TextInput::make('external_reference')
                    ->label('Référence opérateur')
                    ->maxLength(255),

                Forms\Components\DateTimePicker::make('paid_at')
                    ->label('Payé le'),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('created_at')
                    ->label('Créé le')
                    ->dateTime('d/m/Y H:i')
                    ->sortable(),

                Tables\Columns\TextColumn::make('application.reference')
                    ->label('Dossier')
                    ->searchable(),

                Tables\Columns\TextColumn::make('provider')
                    ->label('Fournisseur')
                    ->badge(),

                Tables\Columns\TextColumn::make('amount')
                    ->label('Montant')
                    ->money(fn (Payment $payment) => $payment->currency),

                Tables\Columns\BadgeColumn::make('status')
                    ->label('Statut')
                    ->formatStateUsing(fn (string $state) => Payment::getStatusOptions()[$state] ?? $state)
                    ->colors([
                        'warning' => Payment::STATUS_PENDING,
                        'success' => Payment::STATUS_SUCCESS,
                        'danger'  => Payment::STATUS_FAILED,
                    ]),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('provider')
                    ->label('Fournisseur')
                    ->options([
                        'mtn_momo'     => 'MTN MoMo',
                        'orange_money' => 'Orange Money',
                        'cash'         => 'Cash',
                        'card'         => 'Carte',
                    ]),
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

    public static function mutateFormDataBeforeCreate(array $data): array
    {
        if (empty($data['internal_reference'])) {
            $data['internal_reference'] = 'PAY-' . strtoupper(Str::random(10));
        }

        return $data;
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListPayments::route('/'),
            'create' => Pages\CreatePayment::route('/create'),
            'view' => Pages\ViewPayment::route('/{record}'),
            'edit' => Pages\EditPayment::route('/{record}/edit'),
        ];
    }
}
