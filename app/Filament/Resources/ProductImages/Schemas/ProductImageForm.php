<?php

namespace App\Filament\Resources\ProductImages\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class ProductImageForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('product_id')
                    ->relationship('product', 'name')
                    ->required()
                    ->searchable(),
                FileUpload::make('image_path')
                    ->image()
                    ->required(),
                Toggle::make('is_primary')
                    ->default(false),
                TextInput::make('order')
                    ->numeric()
                    ->default(0),
            ]);
    }
}
