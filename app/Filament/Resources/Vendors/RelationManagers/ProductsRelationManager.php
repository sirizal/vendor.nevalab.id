<?php

namespace App\Filament\Resources\Vendors\RelationManagers;

use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class ProductsRelationManager
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')
                    ->required()
                    ->maxLength(255),
                TextInput::make('price')
                    ->required()
                    ->numeric()
                    ->prefix('Rp'),
                TextInput::make('unit'),
            ]);
    }
}
