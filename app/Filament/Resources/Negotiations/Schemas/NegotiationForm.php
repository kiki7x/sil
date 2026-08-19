<?php

namespace App\Filament\Resources\Negotiations\Schemas;

use App\Enums\NegotiationStatus;
use App\Models\VendorOffer;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class NegotiationForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Proses Negosiasi Harga')
                    ->schema([
                        Select::make('vendor_offer_id')
                            ->label('Penawaran Vendor Terpilih')
                            ->relationship('offer', 'id')
                            ->getOptionLabelFromRecordUsing(fn ($record) => "{$record->package->name} - {$record->vendor->company_name} (Rp " . number_format($record->offer_amount, 0, ',', '.') . ")")
                            ->searchable()
                            ->preload()
                            ->required()
                            ->live()
                            ->afterStateUpdated(function ($state, $set) {
                                if ($state) {
                                    $offer = VendorOffer::with(['package', 'vendor'])->find($state);
                                    if ($offer) {
                                        $set('procurement_package_id', $offer->procurement_package_id);
                                        $set('vendor_id', $offer->vendor_id);
                                        $set('initial_amount', $offer->offer_amount);
                                        $set('negotiated_amount', $offer->offer_amount);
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
                                ->label('Penyedia / Vendor')
                                ->relationship('vendor', 'company_name')
                                ->disabled()
                                ->dehydrated()
                                ->required(),
                        ]),
                        Grid::make(3)->schema([
                            TextInput::make('initial_amount')
                                ->label('Harga Penawaran Awal (Rp)')
                                ->numeric()
                                ->prefix('Rp')
                                ->readOnly()
                                ->required(),
                            TextInput::make('negotiated_amount')
                                ->label('Harga Hasil Negosiasi (Rp)')
                                ->numeric()
                                ->prefix('Rp')
                                ->required()
                                ->lte('initial_amount'),
                            DatePicker::make('negotiation_date')
                                ->label('Tanggal Negosiasi')
                                ->default(now())
                                ->required(),
                        ]),
                        Select::make('status')
                            ->label('Status Hasil Negosiasi')
                            ->options(NegotiationStatus::class)
                            ->default(NegotiationStatus::InProgress)
                            ->required(),
                        Textarea::make('negotiation_note')
                            ->label('Catatan Hasil Klarifikasi & Negosiasi')
                            ->placeholder('Jelaskan poin-poin kesepakatan harga dan spesifikasi teknis...')
                            ->rows(3)
                            ->columnSpanFull(),
                        FileUpload::make('negotiation_file')
                            ->label('Berita Acara Klarifikasi & Negosiasi (PDF)')
                            ->disk('public')
                            ->directory('negotiations')
                            ->acceptedFileTypes(['application/pdf'])
                            ->openable()
                            ->downloadable()
                            ->maxSize(10240)
                            ->columnSpanFull(),
                    ]),
            ]);
    }
}
