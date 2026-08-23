<?php

namespace App\Filament\Resources\Disbursements\Schemas;

use App\Enums\DisbursementStatus;
use App\Enums\InspectionResult;
use App\Models\ProgressInspection;
use App\Services\NumberingService;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class DisbursementForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Informasi Pencairan Dana (SP2D)')
                    ->schema([
                        Grid::make(2)->schema([
                            TextInput::make('sp2d_number')
                                ->label('Nomor SP2D')
                                ->default(fn () => NumberingService::generate('sp2d'))
                                ->readOnly()
                                ->required(),
                            DatePicker::make('disbursement_date')
                                ->label('Tanggal Pencairan')
                                ->default(now())
                                ->required(),
                        ]),
                        Select::make('progress_inspection_id')
                            ->label('Dasar Berita Acara Pemeriksaan (BAPK Lolos)')
                            ->relationship(
                                name: 'progressInspection',
                                titleAttribute: 'bapk_number',
                                modifyQueryUsing: fn ($query) => $query->where('result', InspectionResult::Passed)
                            )
                            ->searchable()
                            ->preload()
                            ->required()
                            ->live()
                            ->afterStateUpdated(function ($state, $set) {
                                if ($state) {
                                    $inspection = ProgressInspection::with(['term.contract'])->find($state);
                                    if ($inspection) {
                                        $set('contract_term_id', $inspection->contract_term_id);
                                        $set('contract_id', $inspection->term->contract_id);
                                        $set('amount', $inspection->term->amount);
                                    }
                                }
                            }),
                        Grid::make(2)->schema([
                            Select::make('contract_id')
                                ->label('Kontrak Terkait')
                                ->relationship('contract', 'contract_number')
                                ->disabled()
                                ->dehydrated()
                                ->required(),
                            Select::make('contract_term_id')
                                ->label('Tahapan Termin')
                                ->relationship('term', 'term_name')
                                ->disabled()
                                ->dehydrated()
                                ->required(),
                        ]),
                        Grid::make(2)->schema([
                            TextInput::make('amount')
                                ->label('Nilai Pencairan Dana (Rp)')
                                ->numeric()
                                ->prefix('Rp')
                                ->required(),
                            Select::make('status')
                                ->label('Status Pencairan')
                                ->options(DisbursementStatus::class)
                                ->default(DisbursementStatus::Pending)
                                ->required(),
                        ]),
                        Toggle::make('spj_verified')
                            ->label('Kelengkapan Berkas SPJ Terverifikasi')
                            ->default(false),
                        FileUpload::make('sp2d_file')
                            ->label('Dokumen Bukti Transfer / SP2D (PDF)')
                            ->disk('public')
                            ->directory('disbursements')
                            ->acceptedFileTypes(['application/pdf'])
                            ->openable()
                            ->downloadable()
                            ->maxSize(10240)
                            ->columnSpanFull(),
                    ]),
            ]);
    }
}
