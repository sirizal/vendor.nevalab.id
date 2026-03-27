<?php

namespace App\Filament\Resources\Vendors\Pages;

use App\Filament\Resources\Vendors\RelationManagers\VendorContactsRelationManager;
use App\Filament\Resources\Vendors\RelationManagers\VendorSpecialitiesRelationManager;
use App\Filament\Resources\Vendors\VendorResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditVendor extends EditRecord
{
    protected static string $resource = VendorResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }

    public function getRelationManagers(): array
    {
        return [
            VendorContactsRelationManager::class,
            VendorSpecialitiesRelationManager::class,
        ];
    }
}
