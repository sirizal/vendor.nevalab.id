<?php

namespace App\Filament\Resources\Banners\Schemas;

use App\Models\Banner;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Placeholder;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class BannerForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('title')
                    ->required()
                    ->maxLength(255),
                FileUpload::make('image_path')
                    ->image()
                    ->disk('public')
                    ->directory('banners')
                    ->required(),
                TextInput::make('link')
                    ->url()
                    ->maxLength(255),
                TextInput::make('order')
                    ->numeric()
                    ->default(0),
                Toggle::make('is_active')
                    ->default(true),
                Placeholder::make('created_at')
                    ->content(fn (?Banner $record): string => $record?->created_at?->format('Y-m-d H:i:s') ?? '-')
                    ->visible(fn (?Banner $record): bool => $record !== null),
                Placeholder::make('updated_at')
                    ->content(fn (?Banner $record): string => $record?->updated_at?->format('Y-m-d H:i:s') ?? '-')
                    ->visible(fn (?Banner $record): bool => $record !== null),
            ]);
    }
}
