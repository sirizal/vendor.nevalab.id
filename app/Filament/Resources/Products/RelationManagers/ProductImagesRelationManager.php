<?php

namespace App\Filament\Resources\Products\RelationManagers;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class ProductImagesRelationManager
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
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
