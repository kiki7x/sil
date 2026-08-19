<?php

namespace App\Filament\Resources\ProgressClaims\Schemas;

use App\Enums\ClaimStatus;
use App\Enums\TermStatus;
use App\Models\ContractTerm;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class ProgressClaimForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Informasi Pengajuan Klaim Termin')
                    ->schema([
                        Select::make('contract_term_id')
                            ->label('Termin Kontrak Yang Diklaim')
                            ->relationship(
                                name: 'term',
                                titleAttribute: 'id',
                                modifyQueryUsing: fn ($query) => $query->whereIn('status', [TermStatus::Pending, TermStatus::Claimed])
                            )
                            ->getOptionLabelFromRecordUsing(fn ($record) => "{$record->contract->contract_number} - {$record->term_name} ({$record->percentage}% / Rp " . number_format($record->amount, 0, ',', '.') . ")")
                            ->searchable()
                            ->preload()
                            ->required()
                            ->live()
                            ->afterStateUpdated(function ($state, $set) {
                                if ($state) {
                                    $term = ContractTerm::with('contract')->find($state);
                                    if ($term) {
                                        $set('contract_id', $term->contract_id);
                                        $set('vendor_id', $term->contract->vendor_id);
                                        $set('progress_percentage', $term->percentage);
                                    }
                                }
                            }),
                        Grid::make(2)->schema([
                            Select::make('contract_id')
                                ->label('Kontrak / SPK')
                                ->relationship('contract', 'contract_number')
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
                            DatePicker::make('claim_date')
                                ->label('Tanggal Pengajuan')
                                ->default(now())
                                ->required(),
                            TextInput::make('progress_percentage')
                                ->label('Klaim Bobot Progres (%)')
                                ->numeric()
                                ->suffix('%')
                                ->required(),
                            Select::make('status')
                                ->label('Status Klaim')
                                ->options(ClaimStatus::class)
                                ->default(ClaimStatus::Submitted)
                                ->required(),
                        ]),
                        Textarea::make('description')
                            ->label('Keterangan / Laporan Kemajuan Pekerjaan')
                            ->placeholder('Rincikan kemajuan pekerjaan fisik di lapangan...')
                            ->rows(3)
                            ->columnSpanFull(),
                    ]),

                Section::make('Lampiran Dokumen Bukti & Keuangan')
                    ->schema([
                        Grid::make(2)->schema([
                            FileUpload::make('invoice_file')
                                ->label('Kuitansi / Tagihan Pembayaran (PDF)')
                                ->disk('public')
                                ->directory('claims/invoices')
                                ->acceptedFileTypes(['application/pdf'])
                                ->openable()
                                ->downloadable()
                                ->maxSize(10240),
                            FileUpload::make('tax_invoice_file')
                                ->label('Faktur Pajak (PDF / Gambar)')
                                ->disk('public')
                                ->directory('claims/tax')
                                ->openable()
                                ->downloadable()
                                ->maxSize(10240),
                        ]),
                        FileUpload::make('evidence_files')
                            ->label('Dokumentasi Foto Progres Fisik / Berkas Teknis (Multiple)')
                            ->disk('public')
                            ->directory('claims/evidence')
                            ->multiple()
                            ->openable()
                            ->downloadable()
                            ->columnSpanFull(),
                    ]),
            ]);
    }
}
