<?php

namespace App\Filament\Resources;

use App\Filament\Resources\CmsMenuResource\Pages;
use App\Models\CmsMenu;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class CmsMenuResource extends Resource
{
    protected static ?string $model = CmsMenu::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';
    protected static ?string $navigationLabel = 'Menus';
    protected static ?string $navigationGroup = 'CMS';
    protected static ?int $navigationSort = 10;

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Informations du menu')
                    ->schema([
                        Forms\Components\TextInput::make('name')
                            ->label('Nom système')
                            ->helperText('ex: main-menu, footer-menu')
                            ->required()
                            ->maxLength(100),

                        Forms\Components\TextInput::make('title')
                            ->label('Titre affiché')
                            ->required()
                            ->maxLength(255),

                        Forms\Components\TextInput::make('location')
                            ->label('Emplacement (thème)')
                            ->helperText('ex: header, sidebar, footer-1')
                            ->maxLength(100),

                        Forms\Components\Textarea::make('description')
                            ->label('Description')
                            ->rows(3),

                        Forms\Components\Toggle::make('is_active')
                            ->label('Actif')
                            ->default(true),

                        Forms\Components\TextInput::make('ordering')
                            ->label('Ordre')
                            ->numeric()
                            ->default(0),
                    ])
                    ->columns(2),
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

                Tables\Columns\TextColumn::make('name')
                    ->label('Nom système')
                    ->sortable()
                    ->searchable(),

                Tables\Columns\TextColumn::make('location')
                    ->label('Emplacement')
                    ->sortable(),

                Tables\Columns\IconColumn::make('is_active')
                    ->label('Actif')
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
            'index'  => Pages\ListCmsMenus::route('/'),
            'create' => Pages\CreateCmsMenu::route('/create'),
            'edit'   => Pages\EditCmsMenu::route('/{record}/edit'),
        ];
    }
}
