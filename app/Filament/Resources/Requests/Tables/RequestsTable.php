<?php

namespace App\Filament\Resources\Requests\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class RequestsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('request_no')
                    ->searchable(),
                TextColumn::make('category.name')
                    ->searchable(),
                TextColumn::make('buyerSpecialist.name')
                    ->searchable(),
                TextColumn::make('user_name')
                    ->searchable(),
                TextColumn::make('user_position')
                    ->searchable(),
                TextColumn::make('user_area')
                    ->searchable(),
                TextColumn::make('user_phone')
                    ->searchable(),
                TextColumn::make('user_email')
                    ->searchable(),
                TextColumn::make('project_name')
                    ->searchable(),
                TextColumn::make('project_location')
                    ->searchable(),
                TextColumn::make('request_type')
                    ->searchable(),
                TextColumn::make('budget')
                    ->numeric()
                    ->sortable(),
                IconColumn::make('has_competitor')
                    ->boolean(),
                IconColumn::make('has_reference_vendor')
                    ->boolean(),
                TextColumn::make('reference_vendor_name')
                    ->searchable(),
                TextColumn::make('reference_vendor_pic')
                    ->searchable(),
                TextColumn::make('reference_vendor_phone')
                    ->searchable(),
                TextColumn::make('reference_vendor_email')
                    ->searchable(),
                TextColumn::make('quotation_count')
                    ->numeric()
                    ->sortable(),
                TextColumn::make('coverage_area')
                    ->numeric()
                    ->sortable(),
                TextColumn::make('timeframe')
                    ->searchable(),
                TextColumn::make('attachment_path')
                    ->searchable(),
                TextColumn::make('status')
                    ->searchable(),
                TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('updated_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                //
            ])
            ->recordActions([
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
