<?php

namespace App\Filament\Resources\ProgressInspections\Schemas;

use App\Enums\InspectionResult;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Schema;

class ProgressInspectionForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('progress_claim_id')
                    ->required()
                    ->numeric(),
                TextInput::make('contract_term_id')
                    ->required()
                    ->numeric(),
                TextInput::make('bapk_number')
                    ->required(),
                DatePicker::make('inspection_date')
                    ->required(),
                Select::make('result')
                    ->options(InspectionResult::class)
                    ->required(),
                Textarea::make('note')
                    ->columnSpanFull(),
                TextInput::make('bapk_file'),
                TextInput::make('inspected_by')
                    ->required()
                    ->numeric(),
            ]);
    }
}
