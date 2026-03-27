<?php

namespace App\Filament\Resources\Products\Schemas;

use App\Models\Product;
use Filament\Forms\Components\Placeholder;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class ProductForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('category_id')
                    ->relationship('category', 'name')
                    ->required()
                    ->searchable(),
                Select::make('vendor_id')
                    ->relationship('vendor', 'name')
                    ->required()
                    ->searchable(),
                Select::make('brand_id')
                    ->relationship('brand', 'name')
                    ->nullable()
                    ->searchable(),
                TextInput::make('name')
                    ->required()
                    ->maxLength(255),
                TextInput::make('slug')
                    ->maxLength(255)
                    ->unique(ignoreRecord: true),
                Textarea::make('description')
                    ->rows(3),
                TextInput::make('price')
                    ->required()
                    ->numeric()
                    ->prefix('Rp'),
                TextInput::make('unit'),
                Toggle::make('is_active')
                    ->default(true),
                Placeholder::make('created_at')
                    ->content(fn (?Product $record): string => $record?->created_at?->format('Y-m-d H:i:s') ?? '-')
                    ->visible(fn (?Product $record): bool => $record !== null),
                Placeholder::make('updated_at')
                    ->content(fn (?Product $record): string => $record?->updated_at?->format('Y-m-d H:i:s') ?? '-')
                    ->visible(fn (?Product $record): bool => $record !== null),
            ]);
    }
}
