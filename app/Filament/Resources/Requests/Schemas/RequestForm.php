<?php

namespace App\Filament\Resources\Requests\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class RequestForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('request_no')
                    ->required()
                    ->label('Request No.')
                    ->columnSpan(3),
                Select::make('category_id')
                    ->relationship('category', 'name')
                    ->required()
                    ->label('Category')
                    ->columnSpan(3),
                Select::make('buyer_specialist_id')
                    ->relationship('buyerSpecialist', 'name')
                    ->label('Buyer Specialist')
                    ->columnSpan(3),
                TextInput::make('status')
                    ->required()
                    ->default('New')
                    ->label('Status')
                    ->columnSpan(3),

                TextInput::make('user_name')
                    ->required()
                    ->label('Name')
                    ->columnSpan(3),
                TextInput::make('user_position')
                    ->required()
                    ->label('Position')
                    ->columnSpan(3),
                TextInput::make('user_key_account')
                    ->label('Key Account')
                    ->columnSpan(3),
                TextInput::make('user_area')
                    ->required()
                    ->label('Area')
                    ->columnSpan(3),
                TextInput::make('user_phone')
                    ->tel()
                    ->required()
                    ->label('Phone')
                    ->columnSpan(6),
                TextInput::make('user_email')
                    ->email()
                    ->required()
                    ->label('Email')
                    ->columnSpan(6),

                TextInput::make('project_name')
                    ->required()
                    ->label('Project Name')
                    ->columnSpan(6),
                TextInput::make('project_city')
                    ->label('Project City')
                    ->columnSpan(6),
                Textarea::make('project_scope')
                    ->required()
                    ->label('Project Scope')
                    ->columnSpanFull(),
                TextInput::make('project_location')
                    ->required()
                    ->label('Location')
                    ->columnSpan(6),
                TextInput::make('request_type')
                    ->required()
                    ->label('Request Type')
                    ->columnSpan(3),
                TextInput::make('budget')
                    ->required()
                    ->numeric()
                    ->label('Budget')
                    ->columnSpan(3),

                Toggle::make('has_competitor')
                    ->required()
                    ->label('Has Competitor')
                    ->columnSpan(3),
                Textarea::make('competitor_details')
                    ->label('Competitor Details')
                    ->columnSpan(9),

                Toggle::make('has_reference_vendor')
                    ->required()
                    ->label('Has Reference Vendor')
                    ->columnSpan(3),
                TextInput::make('reference_vendor_name')
                    ->label('Vendor Name')
                    ->columnSpan(3),
                TextInput::make('reference_vendor_pic')
                    ->label('PIC')
                    ->columnSpan(3),
                TextInput::make('reference_vendor_phone')
                    ->tel()
                    ->label('Phone')
                    ->columnSpan(3),
                TextInput::make('reference_vendor_email')
                    ->email()
                    ->label('Email')
                    ->columnSpan(6),

                TextInput::make('quotation_count')
                    ->required()
                    ->numeric()
                    ->default(1)
                    ->label('Quotation Count')
                    ->columnSpan(3),
                TextInput::make('coverage_area')
                    ->numeric()
                    ->label('Coverage Area')
                    ->columnSpan(3),
                TextInput::make('volume')
                    ->numeric()
                    ->label('Volume')
                    ->columnSpan(3),
                TextInput::make('volume_unit')
                    ->label('Volume Unit')
                    ->columnSpan(3),

                Toggle::make('has_boq')
                    ->label('Has BOQ')
                    ->columnSpan(3),
                TextInput::make('boq_file')
                    ->label('BOQ File')
                    ->columnSpan(9),
                TextInput::make('survey_address')
                    ->label('Survey Address')
                    ->columnSpan(6),
                TextInput::make('survey_contact_name')
                    ->label('Survey Contact Name')
                    ->columnSpan(3),
                TextInput::make('survey_contact_phone')
                    ->tel()
                    ->label('Survey Contact Phone')
                    ->columnSpan(3),
                TextInput::make('survey_date')
                    ->label('Survey Date')
                    ->columnSpan(12),

                Toggle::make('has_sla')
                    ->label('Has SLA')
                    ->columnSpan(3),
                TextInput::make('sla_client')
                    ->label('SLA Client')
                    ->columnSpan(6),
                TextInput::make('due_date')
                    ->label('Due Date')
                    ->columnSpan(3),

                Textarea::make('high_risk_works')
                    ->label('High Risk Works')
                    ->columnSpan(6),
                Textarea::make('special_license')
                    ->label('Special License')
                    ->columnSpan(6),
                TextInput::make('timeframe')
                    ->label('Timeframe')
                    ->columnSpan(6),
                TextInput::make('attachment_path')
                    ->label('Attachment Path')
                    ->columnSpan(6),
            ]);
    }
}
