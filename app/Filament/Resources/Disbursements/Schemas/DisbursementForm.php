<?php

namespace App\Filament\Resources\Disbursements\Schemas;

use App\Enums\DisbursementStatus;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class DisbursementForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('progress_inspection_id')
                    ->relationship('progressInspection', 'id')
                    ->required(),
                TextInput::make('contract_term_id')
                    ->required()
                    ->numeric(),
                Select::make('contract_id')
                    ->relationship('contract', 'id')
                    ->required(),
                TextInput::make('sp2d_number')
                    ->required(),
                TextInput::make('amount')
                    ->required()
                    ->numeric(),
                DatePicker::make('disbursement_date')
                    ->required(),
                Toggle::make('spj_verified')
                    ->required(),
                TextInput::make('spj_verified_by')
                    ->numeric(),
                DateTimePicker::make('spj_verified_at'),
                TextInput::make('sp2d_file'),
                Select::make('status')
                    ->options(DisbursementStatus::class)
                    ->default('pending')
                    ->required(),
            ]);
    }
}
