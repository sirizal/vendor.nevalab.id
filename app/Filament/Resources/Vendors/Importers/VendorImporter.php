<?php

namespace App\Filament\Resources\Vendors\Importers;

use App\Models\Vendor;
use App\Models\VendorContact;
use Filament\Actions\Imports\ImportColumn;
use Filament\Actions\Imports\Importer;
use Filament\Actions\Imports\Models\Import;

class VendorImporter extends Importer
{
    protected static ?string $model = Vendor::class;

    public static function getColumns(): array
    {
        return [
            ImportColumn::make('code')
                ->label('Code')
                ->rules(['required', 'max:10'])
                ->examples(['VND001']),
            ImportColumn::make('name')
                ->label('Name')
                ->rules(['required', 'max:255'])
                ->examples(['PT Maju Mundur']),
            ImportColumn::make('description')
                ->label('Description')
                ->examples(['Distributor resmi produk elektronik dan gadget']),
            ImportColumn::make('address')
                ->rules(['max:65535'])
                ->examples(['Jl. Sudirman No. 123']),
            ImportColumn::make('city')
                ->rules(['max:255'])
                ->examples(['Jakarta Selatan']),
            ImportColumn::make('contact_email')
                ->examples(['info@majumundur.co.id']),
            ImportColumn::make('contact_name')
                ->rules(['max:255'])
                ->examples(['Budi Santoso']),
            ImportColumn::make('contact_title')
                ->rules(['max:255'])
                ->examples(['Sales Manager']),
            ImportColumn::make('phone')
                ->rules(['max:255'])
                ->examples(['021-1234567']),
            ImportColumn::make('website')
                ->rules(['max:255'])
                ->examples(['https://www.majumundur.co.id']),
            ImportColumn::make('is_active')
                ->rules(['boolean'])
                ->examples(['true', 'false']),
            ImportColumn::make('is_preferred')
                ->rules(['boolean'])
                ->examples(['true', 'false']),
        ];
    }

    public static function getCompletedNotificationBody(Import $import): string
    {
        $body = 'Your vendors import has been completed and '.number_format($import->successful_rows).' '.str('row')->plural($import->successful_rows).' imported.';

        if ($failedRowsCount = $import->getFailedRowsCount()) {
            $body .= ' '.number_format($failedRowsCount).' '.str('row')->plural($failedRowsCount).' failed to import.';
        }

        return $body;
    }

    public function handleRecordCreation(array $data): Vendor
    {
        return Vendor::create($data);
    }

    public function resolveRecord(): ?Vendor
    {
        return new Vendor;
    }

    public function afterCreate(): void
    {
        $contactName = $this->data['contact_name'] ?? null;
        $contactEmail = $this->data['contact_email'] ?? null;
        $contactTitle = $this->data['contact_title'] ?? null;
        $phone = $this->data['phone'] ?? null;

        $hasContactData = ! empty($contactName) && ! empty($contactEmail) && ! empty($contactTitle) && ! empty($phone);

        if ($hasContactData && $this->record instanceof Vendor) {
            VendorContact::create([
                'vendor_id' => $this->record->id,
                'contact_name' => $contactName,
                'contact_email' => $contactEmail,
                'contact_title' => $contactTitle,
                'contact_phone' => $phone,
                'is_primary' => true,
            ]);
        }
    }
}
