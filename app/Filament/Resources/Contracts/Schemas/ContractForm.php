<?php

namespace App\Filament\Resources\Contracts\Schemas;

use App\Enums\ContractStatus;
use App\Enums\ContractType;
use App\Models\SelectionReport;
use App\Services\NumberingService;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class ContractForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Informasi Surat Perintah Kerja / Kontrak')
                    ->schema([
                        Grid::make(2)->schema([
                            TextInput::make('contract_number')
                                ->label('Nomor Kontrak / SPK')
                                ->default(fn () => NumberingService::generate('contract'))
                                ->readOnly()
                                ->required(),
                            Select::make('contract_type')
                                ->label('Bentuk Dokumen')
                                ->options(ContractType::class)
                                ->default(ContractType::Spk)
                                ->required(),
                        ]),
                        Select::make('selection_report_id')
                            ->label('Dasar Berita Acara Hasil Pemilihan (BAHP)')
                            ->relationship('selectionReport', 'bahp_number')
                            ->searchable()
                            ->preload()
                            ->required()
                            ->live()
                            ->afterStateUpdated(function ($state, $set) {
                                if ($state) {
                                    $report = SelectionReport::with(['package', 'vendor'])->find($state);
                                    if ($report) {
                                        $set('procurement_package_id', $report->procurement_package_id);
                                        $set('vendor_id', $report->vendor_id);
                                        $set('contract_amount', $report->final_amount);
                                    }
                                }
                            }),
                        Grid::make(2)->schema([
                            Select::make('procurement_package_id')
                                ->label('Paket Pekerjaan')
                                ->relationship('package', 'name')
                                ->disabled()
                                ->dehydrated()
                                ->required(),
                            Select::make('vendor_id')
                                ->label('Penyedia / Vendor Pelaksana')
                                ->relationship('vendor', 'company_name')
                                ->disabled()
                                ->dehydrated()
                                ->required(),
                        ]),
                        Grid::make(3)->schema([
                            DatePicker::make('contract_date')
                                ->label('Tanggal Kontrak')
                                ->default(now())
                                ->required(),
                            DatePicker::make('start_date')
                                ->label('Tanggal Mulai')
                                ->default(now())
                                ->required(),
                            DatePicker::make('end_date')
                                ->label('Tanggal Selesai (Jatuh Tempo)')
                                ->afterOrEqual('start_date')
                                ->required(),
                        ]),
                        Grid::make(3)->schema([
                            TextInput::make('contract_amount')
                                ->label('Nilai Total Kontrak (Rp)')
                                ->numeric()
                                ->prefix('Rp')
                                ->required(),
                            TextInput::make('term_count')
                                ->label('Jumlah Termin Pembayaran')
                                ->numeric()
                                ->default(1)
                                ->minValue(1)
                                ->required(),
                            Select::make('status')
                                ->label('Status Kontrak')
                                ->options(ContractStatus::class)
                                ->default(ContractStatus::Active)
                                ->required(),
                        ]),
                        FileUpload::make('contract_file')
                            ->label('Dokumen Fisik Kontrak / SPK Ditandatangani (PDF)')
                            ->disk('public')
                            ->directory('contracts')
                            ->acceptedFileTypes(['application/pdf'])
                            ->openable()
                            ->downloadable()
                            ->maxSize(10240)
                            ->columnSpanFull(),
                    ]),
            ]);
    }
}
