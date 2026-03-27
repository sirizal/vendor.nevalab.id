<?php

namespace App\Filament\Resources\Brands\Schemas;

use App\Models\Brand;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Placeholder;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class BrandForm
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
                FileUpload::make('logo')
                    ->image(),
                Toggle::make('is_active')
                    ->default(true),
                Placeholder::make('created_at')
                    ->content(fn (?Brand $record): string => $record?->created_at?->format('Y-m-d H:i:s') ?? '-')
                    ->visible(fn (?Brand $record): bool => $record !== null),
                Placeholder::make('updated_at')
                    ->content(fn (?Brand $record): string => $record?->updated_at?->format('Y-m-d H:i:s') ?? '-')
                    ->visible(fn (?Brand $record): bool => $record !== null),
            ]);
    }
}
