<?php

namespace App\Filament\Resources\Vendors\Pages;

use App\Filament\Resources\Vendors\VendorResource;
use App\Models\VendorContact;
use Filament\Resources\Pages\CreateRecord;

class CreateVendor extends CreateRecord
{
    protected static string $resource = VendorResource::class;

    protected function afterCreate(): void
    {
        $vendor = $this->getRecord();
        $data = $this->form->getState();

        $hasContactData = ! empty($data['contact_name'] ?? null)
            && ! empty($data['contact_email'] ?? null)
            && ! empty($data['contact_title'] ?? null)
            && ! empty($data['phone'] ?? null);

        if ($hasContactData) {
            VendorContact::create([
                'vendor_id' => $vendor->id,
                'contact_name' => $data['contact_name'],
                'contact_title' => $data['contact_title'],
                'contact_phone' => $data['phone'],
                'contact_email' => $data['contact_email'],
                'is_primary' => true,
            ]);
        }
    }
}
