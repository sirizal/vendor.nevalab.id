<?php

namespace App\Filament\Resources\Requests\Pages;

use App\Filament\Resources\Requests\RequestResource;
use App\Models\RequestSolution;
use Filament\Actions\DeleteAction;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Resources\Pages\EditRecord;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Illuminate\Database\Eloquent\Model;

class EditRequest extends EditRecord
{
    protected static string $resource = RequestResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }

    public function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Informasi Request')
                    ->schema([
                        TextInput::make('request_no')->readOnly(),
                        Select::make('status')
                            ->options([
                                'New' => 'New',
                                'In Progress' => 'In Progress',
                                'Completed' => 'Completed',
                                'Rejected' => 'Rejected',
                            ]),
                        Select::make('buyer_specialist_id')
                            ->relationship('buyerSpecialist', 'name')
                            ->label('Buyer Specialist'),
                    ]),
                Section::make('Informasi User')
                    ->schema([
                        TextInput::make('user_name')->readOnly(),
                        TextInput::make('user_position')->readOnly(),
                        TextInput::make('user_area')->readOnly(),
                        TextInput::make('user_phone')->readOnly(),
                        TextInput::make('user_email')->readOnly(),
                    ]),
                Section::make('Informasi Proyek')
                    ->schema([
                        TextInput::make('category.name')->label('Category')->readOnly(),
                        TextInput::make('project_name')->readOnly(),
                        Textarea::make('project_scope')->readOnly(),
                        TextInput::make('project_location')->readOnly(),
                        TextInput::make('request_type')->readOnly(),
                        TextInput::make('budget')->readOnly(),
                        TextInput::make('coverage_area')->readOnly(),
                        TextInput::make('timeframe')->readOnly(),
                    ]),
                Section::make('Solusi')
                    ->schema([
                        Repeater::make('solutions')
                            ->label('Daftar Solusi')
                            ->schema([
                                TextInput::make('solution_name')->label('Nama Solusi')->required(),
                                DatePicker::make('completion_date')->label('Tanggal Penyelesaian'),
                                FileUpload::make('attachment_path')
                                    ->label('Lampiran')
                                    ->directory('request-solutions'),
                            ])
                            ->columns(3)
                            ->defaultItems(0)
                            ->addActionLabel('Tambah Solusi'),
                    ]),
            ]);
    }

    protected function mutateFormDataBeforeFill(array $data): array
    {
        $record = $this->getRecord();

        $solutions = $record->solutions()->get()->toArray();
        $data['solutions'] = $solutions;

        return $data;
    }

    protected function handleRecordUpdate($record, array $data): Model
    {
        $solutionsData = $data['solutions'] ?? [];
        unset($data['solutions']);

        $record->update($data);

        foreach ($solutionsData as $solutionData) {
            if (isset($solutionData['id'])) {
                RequestSolution::find($solutionData['id'])?->update($solutionData);
            } else {
                $record->solutions()->create($solutionData);
            }
        }

        return $record;
    }
}
