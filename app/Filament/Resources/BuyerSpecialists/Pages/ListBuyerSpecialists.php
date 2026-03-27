<?php

namespace App\Filament\Resources\BuyerSpecialists\Pages;

use App\Filament\Resources\BuyerSpecialists\BuyerSpecialistResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListBuyerSpecialists extends ListRecords
{
    protected static string $resource = BuyerSpecialistResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
