<?php

namespace App\Filament\Resources\BuyerSpecialists;

use App\Filament\Resources\BuyerSpecialists\Pages\CreateBuyerSpecialist;
use App\Filament\Resources\BuyerSpecialists\Pages\EditBuyerSpecialist;
use App\Filament\Resources\BuyerSpecialists\Pages\ListBuyerSpecialists;
use App\Filament\Resources\BuyerSpecialists\Schemas\BuyerSpecialistForm;
use App\Filament\Resources\BuyerSpecialists\Tables\BuyerSpecialistsTable;
use App\Models\BuyerSpecialist;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class BuyerSpecialistResource extends Resource
{
    protected static ?string $model = BuyerSpecialist::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    public static function form(Schema $schema): Schema
    {
        return BuyerSpecialistForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return BuyerSpecialistsTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListBuyerSpecialists::route('/'),
            'create' => CreateBuyerSpecialist::route('/create'),
            'edit' => EditBuyerSpecialist::route('/{record}/edit'),
        ];
    }
}
