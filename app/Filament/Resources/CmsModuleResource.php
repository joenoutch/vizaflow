<?php

namespace App\Filament\Resources;

use App\Filament\Resources\CmsModuleResource\Pages;
use App\Models\CmsModule;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Forms\Get;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class CmsModuleResource extends Resource
{
    protected static ?string $model = CmsModule::class;

    protected static ?string $navigationIcon = 'heroicon-o-cube';
    protected static ?string $navigationLabel = 'Modules';
    protected static ?string $navigationGroup = 'CMS';
    protected static ?int $navigationSort = 12;

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Module')
                    ->schema([
                        Forms\Components\TextInput::make('title')
                            ->label('Titre')
                            ->required()
                            ->maxLength(255),

                        Forms\Components\Select::make('type')
                            ->label('Type de module')
                            ->options([
                                'custom_html'     => 'HTML personnalisé',
                                'menu'            => 'Menu',
                                'latest_articles' => 'Derniers articles',
                            ])
                            ->required()
                            ->default('custom_html'),

                        Forms\Components\TextInput::make('position')
                            ->label('Position (thème)')
                            ->helperText('Ex: sidebar-left, footer-1')
                            ->maxLength(100),

                        Forms\Components\Toggle::make('show_title')
                            ->label('Afficher le titre')
                            ->default(true),

                        Forms\Components\Toggle::make('is_published')
                            ->label('Publié')
                            ->default(true),

                        Forms\Components\TextInput::make('ordering')
                            ->label('Ordre')
                            ->numeric()
                            ->default(0),
                    ])
                    ->columns(2),

                Forms\Components\Section::make('Assignation aux menus')
                    ->schema([
                        Forms\Components\Select::make('menu_assignment')
                            ->label('Assignation')
                            ->options([
                                'all'      => 'Sur tous les éléments de menu',
                                'none'     => 'Aucun élément de menu',
                                'selected' => 'Éléments de menu sélectionnés',
                            ])
                            ->default('all'),

                        Forms\Components\Select::make('menuItems')
                            ->relationship('menuItems', 'title')
                            ->label('Éléments de menu')
                            ->multiple()
                            ->searchable()
                            ->preload()
                            ->visible(fn (Get $get) => $get('menu_assignment') === 'selected'),
                    ])
                    ->columns(2),

                Forms\Components\Section::make('Paramètres du module')
                    ->schema([
                        Forms\Components\KeyValue::make('params')
                            ->label('Paramètres (JSON)')
                            ->keyLabel('Clé')
                            ->valueLabel('Valeur')
                            ->columnSpanFull(),
                    ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('title')
                    ->label('Titre')
                    ->sortable()
                    ->searchable(),

                Tables\Columns\TextColumn::make('type')
                    ->label('Type')
                    ->badge(),

                Tables\Columns\TextColumn::make('position')
                    ->label('Position')
                    ->sortable(),

                Tables\Columns\IconColumn::make('is_published')
                    ->label('Publié')
                    ->boolean(),

                Tables\Columns\TextColumn::make('ordering')
                    ->label('Ordre')
                    ->sortable(),
            ])
            ->defaultSort('ordering')
            ->actions([
                Tables\Actions\EditAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\DeleteBulkAction::make(),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index'  => Pages\ListCmsModules::route('/'),
            'create' => Pages\CreateCmsModule::route('/create'),
            'edit'   => Pages\EditCmsModule::route('/{record}/edit'),
        ];
    }
}
