<?php

namespace App\Filament\Resources\Categories\Importers;

use App\Models\Category;
use App\Models\CategoryType;
use Filament\Actions\Imports\ImportColumn;
use Filament\Actions\Imports\Importer;
use Filament\Actions\Imports\Models\Import;
use Illuminate\Validation\ValidationException;

class CategoryImporter extends Importer
{
    protected static ?string $model = Category::class;

    public static function getColumns(): array
    {
        return [
            ImportColumn::make('category_type_id')
                ->label('Category Type')
                ->relationship('categoryType', 'name')
                ->rules(['nullable', 'exists:category_types,name'])
                ->examples(['Product', 'Vendor']),
            ImportColumn::make('name')
                ->rules(['required', 'max:255'])
                ->examples(['Elektronik']),
            ImportColumn::make('description')
                ->rules(['nullable', 'max:65535'])
                ->examples(['Kategori untuk produk elektronik']),
            ImportColumn::make('is_active')
                ->boolean()
                ->label('Status')
                ->examples([true]),
        ];
    }

    public function validate(mixed $data): void
    {
        if (! empty($data['category_type_id'])) {
            $exists = CategoryType::where('name', $data['category_type_id'])->exists();
            if (! $exists) {
                throw ValidationException::withMessages([
                    'category_type_id' => ['Category Type "'.$data['category_type_id'].'" tidak ditemukan. Pastikan nilai sesuai dengan data yang ada.'],
                ]);
            }
        }
    }

    public function resolveRecord(): Category
    {
        return new Category;
    }

    public static function getCompletedNotificationBody(Import $import): string
    {
        $body = 'Your categories import has been completed and '.number_format($import->successful_rows).' '.str('row')->plural($import->successful_rows).' imported.';

        if ($failedRowsCount = $import->getFailedRowsCount()) {
            $body .= ' '.number_format($failedRowsCount).' '.str('row')->plural($failedRowsCount).' failed to import.';
        }

        return $body;
    }

    public function handleRecordCreation(array $data): Category
    {
        if (! empty($data['category_type_id'])) {
            $categoryType = CategoryType::where('name', $data['category_type_id'])->first();
            $data['category_type_id'] = $categoryType?->id;
        }

        return Category::create($data);
    }
}
