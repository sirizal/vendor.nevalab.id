<?php

namespace App\Filament\Resources\BuyerSpecialists\Pages;

use App\Filament\Resources\BuyerSpecialists\BuyerSpecialistResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditBuyerSpecialist extends EditRecord
{
    protected static string $resource = BuyerSpecialistResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
