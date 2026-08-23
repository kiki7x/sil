<?php

namespace App\Filament\Resources\ProgressInspections\Schemas;

use App\Enums\ClaimStatus;
use App\Enums\InspectionResult;
use App\Models\ProgressClaim;
use App\Services\NumberingService;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class ProgressInspectionForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Pemeriksaan Kemajuan Pekerjaan (BAPK)')
                    ->schema([
                        Grid::make(2)->schema([
                            TextInput::make('bapk_number')
                                ->label('Nomor BAPK')
                                ->default(fn () => NumberingService::generate('bapk'))
                                ->readOnly()
                                ->required(),
                            DatePicker::make('inspection_date')
                                ->label('Tanggal Pemeriksaan Fisik')
                                ->default(now())
                                ->required(),
                        ]),
                        Select::make('progress_claim_id')
                            ->label('Dasar Klaim Termin (Disetujui)')
                            ->relationship(
                                name: 'claim',
                                titleAttribute: 'id',
                                modifyQueryUsing: fn ($query) => $query->where('status', ClaimStatus::Approved)
                            )
                            ->getOptionLabelFromRecordUsing(fn ($record) => "{$record->contract->contract_number} - {$record->term->term_name} ({$record->progress_percentage}% oleh {$record->vendor->company_name})")
                            ->searchable()
                            ->preload()
                            ->required()
                            ->live()
                            ->afterStateUpdated(function ($state, $set) {
                                if ($state) {
                                    $claim = ProgressClaim::find($state);
                                    if ($claim) {
                                        $set('contract_term_id', $claim->contract_term_id);
                                    }
                                }
                            }),
                        Select::make('contract_term_id')
                            ->label('Termin Terkait')
                            ->relationship('term', 'term_name')
                            ->disabled()
                            ->dehydrated()
                            ->required(),
                        Select::make('result')
                            ->label('Hasil Pemeriksaan Lapangan')
                            ->options(InspectionResult::class)
                            ->default(InspectionResult::Passed)
                            ->required(),
                        Textarea::make('note')
                            ->label('Catatan Pemeriksaan Fisik & Kesesuaian Spesifikasi')
                            ->placeholder('Hasil uji fungsi, kesesuaian kuantitas/kualitas...')
                            ->rows(3)
                            ->columnSpanFull(),
                        FileUpload::make('bapk_file')
                            ->label('Dokumen Berita Acara Pemeriksaan Kemajuan / BAPK (PDF)')
                            ->disk('public')
                            ->directory('bapk')
                            ->acceptedFileTypes(['application/pdf'])
                            ->openable()
                            ->downloadable()
                            ->maxSize(10240)
                            ->columnSpanFull(),
                    ]),
            ]);
    }
}
