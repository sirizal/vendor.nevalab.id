<?php

namespace App\Filament\Resources\CategoryTypes\Schemas;

use App\Models\CategoryType;
use Filament\Forms\Components\Placeholder;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class CategoryTypeForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')
                    ->required()
                    ->maxLength(255),
                TextInput::make('slug')
                    ->maxLength(255)
                    ->unique(ignoreRecord: true),
                Placeholder::make('created_at')
                    ->content(fn (?CategoryType $record): string => $record?->created_at?->format('Y-m-d H:i:s') ?? '-')
                    ->visible(fn (?CategoryType $record): bool => $record !== null),
                Placeholder::make('updated_at')
                    ->content(fn (?CategoryType $record): string => $record?->updated_at?->format('Y-m-d H:i:s') ?? '-')
                    ->visible(fn (?CategoryType $record): bool => $record !== null),
            ]);
    }
}
