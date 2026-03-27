<?php

namespace App\Filament\Resources\Vendors\Schemas;

use App\Models\Vendor;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Placeholder;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class VendorForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('code')
                    ->required()
                    ->maxLength(10),
                TextInput::make('name')
                    ->required()
                    ->maxLength(255),
                TextInput::make('slug')
                    ->maxLength(255)
                    ->unique(ignoreRecord: true)
                    ->visible(fn (?Vendor $record): bool => $record !== null),
                Textarea::make('description')
                    ->rows(3),
                FileUpload::make('logo')
                    ->image()
                    ->disk('public'),
                Textarea::make('address')
                    ->rows(2),
                TextInput::make('city')
                    ->maxLength(255),
                TextInput::make('contact_email')
                    ->email()
                    ->required(),
                TextInput::make('contact_name')
                    ->maxLength(255),
                TextInput::make('contact_title')
                    ->maxLength(255),
                TextInput::make('phone'),
                TextInput::make('website')
                    ->url(),
                Toggle::make('is_active')
                    ->default(true),
                Toggle::make('is_preferred')
                    ->default(false),
                Placeholder::make('created_at')
                    ->content(fn (?Vendor $record): string => $record?->created_at?->format('Y-m-d H:i:s') ?? '-')
                    ->visible(fn (?Vendor $record): bool => $record !== null),
                Placeholder::make('updated_at')
                    ->content(fn (?Vendor $record): string => $record?->updated_at?->format('Y-m-d H:i:s') ?? '-')
                    ->visible(fn (?Vendor $record): bool => $record !== null),
            ]);
    }
}
