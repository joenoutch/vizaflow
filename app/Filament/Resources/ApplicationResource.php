<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ApplicationResource\Pages;
use App\Models\Application;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class ApplicationResource extends Resource
{
    protected static ?string $model = Application::class;

    protected static ?string $navigationIcon = 'heroicon-o-folder-open';
    protected static ?string $navigationLabel = 'Demandes de visa';
    protected static ?string $modelLabel = 'Demandes';
    protected static ?string $pluralModelLabel = 'Demandes';
    protected static ?string $navigationGroup = 'Demandes VisaFlow';
    protected static ?int $navigationSort = 10;

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\Section::make('Identification du dossier')
                ->columns(3)
                ->schema([
                    Forms\Components\TextInput::make('reference')
                        ->label('Référence')
                        ->disabled()
                        ->dehydrated(false),

                    Forms\Components\Select::make('status')
                        ->label('Statut')
                        ->options([
                            'draft' => 'Brouillon',
                            'submitted' => 'Soumis',
                            'in_review' => 'En cours',
                            'approved' => 'Accepté',
                            'rejected' => 'Refusé',
                        ])
                        ->required(),

                    Forms\Components\Select::make('payment_status')
                        ->label('Paiement')
                        ->options([
                            'unpaid' => 'Non payé',
                            'paid' => 'Payé',
                            'failed' => 'Échec',
                        ])
                        ->required(),
                ]),

            Forms\Components\Section::make('Demandeur')
                ->columns(2)
                ->schema([
                    Forms\Components\TextInput::make('applicant_full_name')
                        ->label('Nom complet')
                        ->required()
                        ->maxLength(255),

                    Forms\Components\TextInput::make('applicant_last_name')
                        ->label('Nom de famille')
                        ->maxLength(255),

                    Forms\Components\TextInput::make('applicant_passport_number')
                        ->label('Passeport')
                        ->required()
                        ->maxLength(50),

                    Forms\Components\DatePicker::make('applicant_passport_expiry_date')
                        ->label('Expiration passeport')
                        ->required(),

                    Forms\Components\TextInput::make('applicant_email')
                        ->label('Email')
                        ->email()
                        ->maxLength(255),

                    Forms\Components\TextInput::make('applicant_phone')
                        ->label('Téléphone')
                        ->required()
                        ->maxLength(40),
                ]),

            Forms\Components\Section::make('Détails visa')
                ->columns(3)
                ->schema([
                    Forms\Components\Select::make('user_id')
                        ->label('Compte client')
                        ->relationship('user', 'email')
                        ->searchable()
                        ->preload()
                        ->required(),

                    Forms\Components\Select::make('agency_id')
                        ->label('Agence')
                        ->relationship('agency', 'name')
                        ->searchable()
                        ->preload()
                        ->required(),

                    Forms\Components\Select::make('country_id')
                        ->label('Pays')
                        ->relationship('country', 'name_fr')
                        ->searchable()
                        ->preload()
                        ->required(),

                    // ✅ ICI : name_fr au lieu de name
                    Forms\Components\Select::make('visa_type_id')
                        ->label('Type de visa')
                        ->relationship('visaType', 'name_fr')
                        ->searchable()
                        ->preload()
                        ->required(),

                    Forms\Components\TextInput::make('progress_percentage')
                        ->label('Progression (%)')
                        ->numeric()
                        ->minValue(0)
                        ->maxValue(100),
                ]),

            Forms\Components\Section::make('Voyage & séjour (metadata)')
                ->columns(2)
                ->schema([
                    Forms\Components\DatePicker::make('metadata.travel_date')
                        ->label('Date de voyage'),

                    Forms\Components\TextInput::make('metadata.duration')
                        ->label('Durée (jours)')
                        ->numeric()
                        ->minValue(1)
                        ->maxValue(365),

                    Forms\Components\Textarea::make('metadata.purpose')
                        ->label('Motif du voyage')
                        ->rows(4)
                        ->columnSpanFull(),
                ]),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('id', 'desc')
            ->columns([
                Tables\Columns\TextColumn::make('reference')
                    ->label('Réf.')
                    ->searchable()
                    ->copyable()
                    ->weight('bold'),

                Tables\Columns\TextColumn::make('user.email')
                    ->label('Client')
                    ->searchable()
                    ->toggleable(),

                Tables\Columns\TextColumn::make('country.name_fr')
                    ->label('Pays')
                    ->sortable()
                    ->toggleable(),

                // ✅ ICI : name_fr au lieu de name
                Tables\Columns\TextColumn::make('visaType.name_fr')
                    ->label('Visa')
                    ->sortable()
                    ->toggleable(),

                Tables\Columns\BadgeColumn::make('status')
                    ->label('Statut')
                    ->colors([
                        'gray' => 'draft',
                        'warning' => 'submitted',
                        'info' => 'in_review',
                        'success' => 'approved',
                        'danger' => 'rejected',
                    ])
                    ->sortable(),

                Tables\Columns\BadgeColumn::make('payment_status')
                    ->label('Paiement')
                    ->colors([
                        'danger' => 'unpaid',
                        'success' => 'paid',
                        'warning' => 'failed',
                    ])
                    ->sortable(),

                Tables\Columns\TextColumn::make('progress_percentage')
                    ->label('Prog.')
                    ->suffix('%')
                    ->sortable(),

                Tables\Columns\TextColumn::make('created_at')
                    ->label('Créé')
                    ->dateTime('d/m/Y H:i')
                    ->sortable(),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('status')
                    ->options([
                        'draft' => 'Brouillon',
                        'submitted' => 'Soumis',
                        'in_review' => 'En cours',
                        'approved' => 'Accepté',
                        'rejected' => 'Refusé',
                    ]),

                Tables\Filters\SelectFilter::make('payment_status')
                    ->options([
                        'unpaid' => 'Non payé',
                        'paid' => 'Payé',
                        'failed' => 'Échec',
                    ]),

                Tables\Filters\SelectFilter::make('country_id')
                    ->relationship('country', 'name_fr')
                    ->label('Pays'),

                // ✅ IMPORTANT : si tu filtres aussi par visa, il faut name_fr ici aussi
                Tables\Filters\SelectFilter::make('visa_type_id')
                    ->relationship('visaType', 'name_fr')
                    ->label('Type de visa'),
            ])
            ->actions([
                Tables\Actions\ViewAction::make(),
                Tables\Actions\EditAction::make(),

                Tables\Actions\Action::make('mark_paid')
                    ->label('Marquer payé')
                    ->icon('heroicon-o-check-badge')
                    ->requiresConfirmation()
                    ->visible(fn (Application $record) => $record->payment_status !== 'paid')
                    ->action(function (Application $record) {
                        $record->payment_status = 'paid';
                        $record->save();
                    }),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListApplications::route('/'),
            'view'  => Pages\ViewApplication::route('/{record}'),
            'edit'  => Pages\EditApplication::route('/{record}/edit'),
        ];
    }
}