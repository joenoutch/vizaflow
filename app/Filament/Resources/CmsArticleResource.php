<?php

namespace App\Filament\Resources;

use App\Filament\Resources\CmsArticleResource\Pages;
use App\Models\CmsArticle;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class CmsArticleResource extends Resource
{
    protected static ?string $model = CmsArticle::class;

    protected static ?string $navigationIcon  = 'heroicon-o-document-text';
    protected static ?string $navigationGroup = 'CMS';
    protected static ?string $navigationLabel = 'Articles';
    protected static ?int    $navigationSort  = 11;

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Informations générales')
                    ->schema([
                        Forms\Components\TextInput::make('title')
                            ->label('Titre')
                            ->required()
                            ->maxLength(255),

                        Forms\Components\TextInput::make('slug')
                            ->required()
                            ->unique(ignoreRecord: true),

                        Forms\Components\Select::make('section_id')
                            ->label('Section')
                            ->relationship('section', 'title')
                            ->searchable(),

                        Forms\Components\Select::make('status')
                            ->label('Statut')
                            ->options([
                                'draft'     => 'Brouillon',
                                'published' => 'Publié',
                                'archived'  => 'Archivé',
                            ])
                            ->default('draft'),

                        Forms\Components\Toggle::make('is_featured')
                            ->label('À la une')
                            ->default(false),

                        Forms\Components\DateTimePicker::make('published_at')
                            ->label('Date de publication')
                            ->seconds(false),
                    ])->columns(2),

                Forms\Components\Section::make('Contenu')
                    ->schema([
                        Forms\Components\Textarea::make('intro_text')
                            ->label('Introduction')
                            ->rows(3),

                        Forms\Components\RichEditor::make('content')
                            ->label('Contenu')
                            ->fileAttachmentsDirectory('cms/articles')
                            ->columnSpanFull(),
                    ]),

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

                Tables\Columns\TextColumn::make('section.title')
                    ->label('Section')
                    ->sortable()
                    ->toggleable(),

                Tables\Columns\BadgeColumn::make('status')
                    ->label('Statut')
                    ->colors([
                        'secondary' => 'draft',
                        'success'   => 'published',
                        'warning'   => 'archived',
                    ])
                    ->formatStateUsing(fn (string $state) => match ($state) {
                        'draft'     => 'Brouillon',
                        'published' => 'Publié',
                        'archived'  => 'Archivé',
                        default     => $state,
                    }),

                Tables\Columns\IconColumn::make('is_featured')
                    ->boolean()
                    ->label('À la une'),

                Tables\Columns\TextColumn::make('published_at')
                    ->label('Publié le')
                    ->dateTime('d/m/Y H:i')
                    ->sortable(),

                Tables\Columns\TextColumn::make('created_at')
                    ->label('Créé le')
                    ->dateTime('d/m/Y H:i')
                    ->sortable(),
            ])
            ->defaultSort('created_at', 'desc')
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
            'index'  => Pages\ListCmsArticles::route('/'),
            'create' => Pages\CreateCmsArticle::route('/create'),
            'edit'   => Pages\EditCmsArticle::route('/{record}/edit'),
        ];
    }
}
