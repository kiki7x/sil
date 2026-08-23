<?php

namespace App\Filament\Resources\Handovers\Schemas;

use App\Enums\ContractStatus;
use App\Models\Contract;
use App\Services\NumberingService;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class HandoverForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Berita Acara Serah Terima (BAST 100%)')
                    ->schema([
                        Grid::make(2)->schema([
                            TextInput::make('bast_number')
                                ->label('Nomor BAST')
                                ->default(fn () => NumberingService::generate('bast'))
                                ->readOnly()
                                ->required(),
                            DatePicker::make('handover_date')
                                ->label('Tanggal Serah Terima')
                                ->default(now())
                                ->required(),
                        ]),
                        Select::make('contract_id')
                            ->label('Kontrak / SPK Pekerjaan')
                            ->relationship(
                                name: 'contract',
                                titleAttribute: 'contract_number',
                                modifyQueryUsing: fn ($query) => $query->where('status', ContractStatus::Active)
                            )
                            ->getOptionLabelFromRecordUsing(fn ($record) => "{$record->contract_number} - {$record->package->name} ({$record->vendor->company_name})")
                            ->searchable()
                            ->preload()
                            ->required()
                            ->live()
                            ->afterStateUpdated(function ($state, $set) {
                                if ($state) {
                                    $contract = Contract::find($state);
                                    if ($contract) {
                                        $set('vendor_id', $contract->vendor_id);
                                    }
                                }
                            }),
                        Select::make('vendor_id')
                            ->label('Penyedia / Vendor Pelaksana')
                            ->relationship('vendor', 'company_name')
                            ->disabled()
                            ->dehydrated()
                            ->required(),
                        Textarea::make('note')
                            ->label('Catatan Serah Terima Hasil Pekerjaan / Barang')
                            ->placeholder('Keterangan kondisi akhir pekerjaan 100%, kelengkapan garansi, dll...')
                            ->rows(3)
                            ->columnSpanFull(),
                        FileUpload::make('bast_file')
                            ->label('Dokumen Fisik BAST 100% Ditandatangani (PDF)')
                            ->disk('public')
                            ->directory('bast')
                            ->acceptedFileTypes(['application/pdf'])
                            ->openable()
                            ->downloadable()
                            ->maxSize(10240)
                            ->columnSpanFull(),
                    ]),
            ]);
    }
}
