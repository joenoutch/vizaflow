<?php

namespace App\Filament\Resources;

use App\Filament\Resources\CmsSectionResource\Pages;
use App\Models\CmsSection;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class CmsSectionResource extends Resource
{
    protected static ?string $model = CmsSection::class;

    protected static ?string $navigationIcon  = 'heroicon-o-rectangle-stack';
    protected static ?string $navigationGroup = 'CMS';
    protected static ?string $navigationLabel = 'Sections';
    protected static ?int    $navigationSort  = 10;

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make()
                    ->schema([
                        Forms\Components\TextInput::make('title')
                            ->label('Titre')
                            ->required()
                            ->maxLength(255),

                        Forms\Components\TextInput::make('slug')
                            ->required()
                            ->unique(ignoreRecord: true),

                        Forms\Components\Select::make('parent_id')
                            ->label('Section parente')
                            ->relationship('parent', 'title')
                            ->searchable()
                            ->nullable(),

                        Forms\Components\Textarea::make('description')
                            ->label('Description')
                            ->rows(3),

                        Forms\Components\Toggle::make('is_published')
                            ->label('Publiée')
                            ->default(true),

                        Forms\Components\TextInput::make('ordering')
                            ->label('Ordre')
                            ->numeric()
                            ->default(0),
                    ])->columns(2),

                Forms\Components\Section::make('SEO / Meta')
                    ->schema([
                        Forms\Components\TextInput::make('meta.meta_title')
                            ->label('Meta title')
                            ->maxLength(255),

                        Forms\Components\Textarea::make('meta.meta_description')
                            ->label('Meta description')
                            ->rows(2),
                    ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('title')
                    ->label('Titre')
                    ->searchable(),

                Tables\Columns\TextColumn::make('parent.title')
                    ->label('Parent')
                    ->toggleable(),

                Tables\Columns\IconColumn::make('is_published')
                    ->boolean()
                    ->label('Publiée'),

                Tables\Columns\TextColumn::make('ordering')
                    ->label('Ordre')
                    ->sortable(),

                Tables\Columns\TextColumn::make('created_at')
                    ->label('Créée le')
                    ->dateTime('d/m/Y H:i')
                    ->sortable(),
            ])
            ->defaultSort('ordering')
            ->filters([])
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
            'index'  => Pages\ListCmsSections::route('/'),
            'create' => Pages\CreateCmsSection::route('/create'),
            'edit'   => Pages\EditCmsSection::route('/{record}/edit'),
        ];
    }
}
