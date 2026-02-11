<?php

namespace App\Filament\Resources;

use App\Filament\Resources\CmsMenuItemResource\Pages;
use App\Models\CmsMenu;
use App\Models\CmsMenuItem;
use App\Models\CmsArticle;
use App\Models\CmsSection;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Forms\Get;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class CmsMenuItemResource extends Resource
{
    protected static ?string $model = CmsMenuItem::class;

    protected static ?string $navigationIcon = 'heroicon-o-bars-3';
    protected static ?string $navigationLabel = 'Éléments de menu';
    protected static ?string $navigationGroup = 'CMS';
    protected static ?int $navigationSort = 11;

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Lien de menu')
                    ->schema([
                        Forms\Components\Select::make('cms_menu_id')
                            ->label('Menu')
                            ->options(CmsMenu::query()->orderBy('title')->pluck('title', 'id'))
                            ->required()
                            ->searchable(),

                        Forms\Components\Select::make('parent_id')
                            ->label('Élément parent')
                            ->options(
                                CmsMenuItem::query()
                                    ->orderBy('title')
                                    ->pluck('title', 'id')
                            )
                            ->searchable()
                            ->nullable(),

                        Forms\Components\TextInput::make('title')
                            ->label('Titre')
                            ->required()
                            ->maxLength(255),

                        Forms\Components\TextInput::make('alias')
                            ->label('Alias (slug)')
                            ->maxLength(255),

                        Forms\Components\Select::make('type')
                            ->label('Type de lien')
                            ->options([
                                'article' => 'Article',
                                'section' => 'Section',
                                'url'     => 'URL externe',
                                'route'   => 'Route Laravel',
                                'custom'  => 'Personnalisé',
                            ])
                            ->required()
                            ->default('article'),
                    ])
                    ->columns(2),

                Forms\Components\Section::make('Cible du lien')
                    ->schema([
                        Forms\Components\Select::make('cms_article_id')
                            ->label('Article')
                            ->options(
                                CmsArticle::query()
                                    ->orderBy('title')
                                    ->pluck('title', 'id')
                            )
                            ->searchable()
                            ->visible(fn (Get $get) => $get('type') === 'article')
                            ->nullable(),

                        Forms\Components\Select::make('cms_section_id')
                            ->label('Section')
                            ->options(
                                CmsSection::query()
                                    ->orderBy('title')
                                    ->pluck('title', 'id')
                            )
                            ->searchable()
                            ->visible(fn (Get $get) => $get('type') === 'section')
                            ->nullable(),

                        Forms\Components\TextInput::make('url')
                            ->label('URL')
                            ->visible(fn (Get $get) => $get('type') === 'url')
                            ->maxLength(255),

                        Forms\Components\TextInput::make('route')
                            ->label('Nom de route Laravel')
                            ->visible(fn (Get $get) => $get('type') === 'route')
                            ->maxLength(255),

                        Forms\Components\Select::make('target')
                            ->label('Ouverture')
                            ->options([
                                'self'  => 'Même onglet',
                                'blank' => 'Nouvel onglet',
                            ])
                            ->default('self'),

                        Forms\Components\Toggle::make('is_home')
                            ->label('Page d’accueil ?')
                            ->default(false),

                        Forms\Components\Toggle::make('is_published')
                            ->label('Publié')
                            ->default(true),

                        Forms\Components\TextInput::make('ordering')
                            ->label('Ordre')
                            ->numeric()
                            ->default(0),
                    ])
                    ->columns(2),

                Forms\Components\KeyValue::make('params')
                    ->label('Paramètres avancés')
                    ->keyLabel('Clé')
                    ->valueLabel('Valeur')
                    ->columnSpanFull(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('menu.title')
                    ->label('Menu')
                    ->sortable()
                    ->searchable(),

                Tables\Columns\TextColumn::make('title')
                    ->label('Titre')
                    ->sortable()
                    ->searchable(),

                Tables\Columns\TextColumn::make('type')
                    ->label('Type')
                    ->badge(),

                Tables\Columns\IconColumn::make('is_published')
                    ->label('Publié')
                    ->boolean(),

                Tables\Columns\IconColumn::make('is_home')
                    ->label('Accueil')
                    ->boolean(),

                Tables\Columns\TextColumn::make('ordering')
                    ->label('Ordre')
                    ->sortable(),
            ])
            ->defaultSort('cms_menu_id')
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
            'index'  => Pages\ListCmsMenuItems::route('/'),
            'create' => Pages\CreateCmsMenuItem::route('/create'),
            'edit'   => Pages\EditCmsMenuItem::route('/{record}/edit'),
        ];
    }
}
