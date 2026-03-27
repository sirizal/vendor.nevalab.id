<?php

namespace App\Filament\Resources\Categories\Actions;

use App\Filament\Resources\Categories\Importers\CategoryImporter;
use Filament\Actions\Action;
use League\Csv\Writer;

class DownloadExampleAction extends Action
{
    public static function getDefaultName(): ?string
    {
        return 'downloadExample';
    }

    protected function setUp(): void
    {
        parent::setUp();

        $this
            ->label('Download Example CSV')
            ->icon('heroicon-o-document-arrow-down')
            ->action(function (): void {
                $columns = array_keys(CategoryImporter::getColumns());

                $headers = [
                    'Content-Type' => 'text/csv',
                    'Content-Disposition' => 'attachment; filename="categories_import_example.csv"',
                    'Pragma' => 'no-cache',
                    'Cache-Control' => 'must-revalidate, post-check=0, pre-check=0',
                    'Expires' => '0',
                ];

                $csv = Writer::createFromString('');

                $csv->insertOne($columns);

                $exampleData = [];
                foreach (CategoryImporter::getColumns() as $column) {
                    $examples = $column->getExamples();
                    $exampleData[] = $examples[0] ?? '';
                }
                $csv->insertOne($exampleData);

                response()->stream(
                    fn () => print ($csv->toString()),
                    200,
                    $headers,
                )->send();
            });
    }
}
