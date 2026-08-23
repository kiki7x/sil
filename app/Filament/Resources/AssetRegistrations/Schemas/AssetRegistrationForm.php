<?php

namespace App\Filament\Resources\AssetRegistrations\Schemas;

use App\Enums\AssetCondition;
use App\Models\Handover;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class AssetRegistrationForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Pencatatan Aset / Barang Milik Negara (BMN)')
                    ->schema([
                        Select::make('handover_id')
                            ->label('Dasar Berita Acara Serah Terima (BAST)')
                            ->relationship('handover', 'bast_number')
                            ->getOptionLabelFromRecordUsing(fn ($record) => "{$record->bast_number} - {$record->contract->package->name} ({$record->vendor->company_name})")
                            ->searchable()
                            ->preload()
                            ->required()
                            ->live()
                            ->afterStateUpdated(function ($state, $set) {
                                if ($state) {
                                    $handover = Handover::find($state);
                                    if ($handover) {
                                        $set('contract_id', $handover->contract_id);
                                    }
                                }
                            }),
                        Select::make('contract_id')
                            ->label('Kontrak Pekerjaan')
                            ->relationship('contract', 'contract_number')
                            ->disabled()
                            ->dehydrated()
                            ->required(),
                        Grid::make(2)->schema([
                            TextInput::make('item_name')
                                ->label('Nama Barang / Aset Tetap')
                                ->placeholder('Contoh: Oven Konveksi 4 Deck, Meja Stainless Steel')
                                ->required()
                                ->maxLength(255),
                            TextInput::make('nup_number')
                                ->label('Nomor Urut Pendaftaran (NUP BMN)')
                                ->placeholder('Contoh: 3.05.01.04.001.0001')
                                ->required()
                                ->maxLength(100),
                        ]),
                        Grid::make(3)->schema([
                            TextInput::make('quantity')
                                ->label('Jumlah')
                                ->numeric()
                                ->default(1)
                                ->minValue(1)
                                ->required(),
                            TextInput::make('unit')
                                ->label('Satuan')
                                ->placeholder('Unit / Buah / Set')
                                ->default('Unit')
                                ->required(),
                            TextInput::make('acquisition_value')
                                ->label('Nilai Perolehan Aset (Rp)')
                                ->numeric()
                                ->prefix('Rp')
                                ->required(),
                        ]),
                        Grid::make(3)->schema([
                            DatePicker::make('acquisition_date')
                                ->label('Tanggal Perolehan')
                                ->default(now())
                                ->required(),
                            Select::make('condition')
                                ->label('Kondisi Fisik Barang')
                                ->options(AssetCondition::class)
                                ->default(AssetCondition::Good)
                                ->required(),
                            TextInput::make('location')
                                ->label('Lokasi Penempatan / Ruangan')
                                ->placeholder('Gedung Kuliner Lt. 2, Lab TH')
                                ->maxLength(255),
                        ]),
                    ]),
            ]);
    }
}
