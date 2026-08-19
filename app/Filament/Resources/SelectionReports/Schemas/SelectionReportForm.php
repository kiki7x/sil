<?php

namespace App\Filament\Resources\SelectionReports\Schemas;

use App\Enums\NegotiationStatus;
use App\Models\Negotiation;
use App\Services\NumberingService;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class SelectionReportForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Berita Acara Hasil Pemilihan (BAHP)')
                    ->schema([
                        Grid::make(2)->schema([
                            TextInput::make('bahp_number')
                                ->label('Nomor BAHP')
                                ->default(fn () => NumberingService::generate('bahp'))
                                ->readOnly()
                                ->required(),
                            DatePicker::make('bahp_date')
                                ->label('Tanggal Penerbitan BAHP')
                                ->default(now())
                                ->required(),
                        ]),
                        Select::make('negotiation_id')
                            ->label('Dasar Kesepakatan Negosiasi')
                            ->relationship(
                                name: 'negotiation',
                                titleAttribute: 'id',
                                modifyQueryUsing: fn ($query) => $query->where('status', NegotiationStatus::Agreed)
                            )
                            ->getOptionLabelFromRecordUsing(fn ($record) => "{$record->package->name} - {$record->vendor->company_name} (Final: Rp " . number_format($record->negotiated_amount, 0, ',', '.') . ")")
                            ->searchable()
                            ->preload()
                            ->required()
                            ->live()
                            ->afterStateUpdated(function ($state, $set) {
                                if ($state) {
                                    $neg = Negotiation::with(['package', 'vendor'])->find($state);
                                    if ($neg) {
                                        $set('procurement_package_id', $neg->procurement_package_id);
                                        $set('vendor_id', $neg->vendor_id);
                                        $set('final_amount', $neg->negotiated_amount);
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
                                ->label('Penyedia / Vendor Pemenang')
                                ->relationship('vendor', 'company_name')
                                ->disabled()
                                ->dehydrated()
                                ->required(),
                        ]),
                        TextInput::make('final_amount')
                            ->label('Nilai Akhir Hasil Pemilihan (Rp)')
                            ->numeric()
                            ->prefix('Rp')
                            ->readOnly()
                            ->required(),
                        FileUpload::make('bahp_file')
                            ->label('Dokumen Berita Acara Hasil Pemilihan (PDF)')
                            ->disk('public')
                            ->directory('bahp')
                            ->acceptedFileTypes(['application/pdf'])
                            ->openable()
                            ->downloadable()
                            ->maxSize(10240)
                            ->columnSpanFull(),
                    ]),
            ]);
    }
}
