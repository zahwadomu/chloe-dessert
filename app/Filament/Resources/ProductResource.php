<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ProductResource\Pages;
use App\Models\Product;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class ProductResource extends Resource
{
    protected static ?string $model = Product::class;

    protected static ?string $navigationIcon = 'heroicon-o-shopping-bag';
    protected static ?string $navigationGroup = 'Master Data';

    public static function getNavigationSort(): ?int
    {
        return 2;
    }

    public static function form(Form $form): Form
    {
        return $form->schema([

            Forms\Components\Section::make('Product Information')
                ->schema([

                    // IMAGE (FIX FINAL)
                    Forms\Components\FileUpload::make('image')
                        ->label('Product Image')
                        ->image()
                        ->disk('public')
                        ->directory('products')
                        ->visibility('public')
                        ->preserveFilenames()
                        ->required(),

                    // TITLE
                    Forms\Components\TextInput::make('title')
                        ->label('Product Title')
                        ->required()
                        ->maxLength(255),

                    Forms\Components\Grid::make(3)->schema([

                        // CATEGORY
                        Forms\Components\Select::make('category_id')
                            ->label('Category')
                            ->relationship('category', 'name')
                            ->searchable()
                            ->preload()
                            ->required(),

                        // PRICE (FIX NUMERIC)
                        Forms\Components\TextInput::make('price')
                            ->label('Price')
                            ->numeric()
                            ->required(),

                        // WEIGHT (FIX NUMERIC)
                        Forms\Components\TextInput::make('weight')
                            ->label('Weight (gram)')
                            ->numeric()
                            ->required(),
                    ]),

                    // DESCRIPTION
                    Forms\Components\RichEditor::make('description')
                        ->label('Product Description')
                        ->required(),
                ])
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\ImageColumn::make('image')
                    ->disk('public')
                    ->circular(),

                Tables\Columns\TextColumn::make('title')
                    ->searchable(),

                Tables\Columns\TextColumn::make('category.name')
                    ->searchable(),

                Tables\Columns\TextColumn::make('price')
                    ->money('IDR', locale: 'id'),

                Tables\Columns\TextColumn::make('description')
                    ->limit(50),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListProducts::route('/'),
            'create' => Pages\CreateProduct::route('/create'),
            'edit' => Pages\EditProduct::route('/{record}/edit'),
        ];
    }
}