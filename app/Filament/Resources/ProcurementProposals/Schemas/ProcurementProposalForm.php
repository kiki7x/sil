<?php

namespace App\Filament\Resources\ProcurementProposals\Schemas;

use App\Enums\ProposalStatus;
use App\Models\WorkUnit;
use App\Services\NumberingService;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Illuminate\Support\Facades\Auth;

class ProcurementProposalForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Informasi Usulan Pengadaan')
                    ->schema([
                        Grid::make(2)->schema([
                            TextInput::make('proposal_number')
                                ->label('Nomor Usulan')
                                ->default(fn () => NumberingService::generate('proposal'))
                                ->readOnly()
                                ->required(),
                            Select::make('work_unit_id')
                                ->label('Unit Kerja / Program Studi Pengusul')
                                ->relationship('workUnit', 'name')
                                ->default(fn () => Auth::user()?->work_unit_id)
                                ->searchable()
                                ->preload()
                                ->required(),
                        ]),
                        TextInput::make('title')
                            ->label('Judul Pengadaan / Kebutuhan BMN')
                            ->placeholder('Contoh: Pengadaan Alat Praktik Dapur Seni Kuliner')
                            ->required()
                            ->maxLength(255),
                        Textarea::make('description')
                            ->label('Deskripsi / Justifikasi Kebutuhan')
                            ->placeholder('Jelaskan urgensi dan rincian kebutuhan pengadaan...')
                            ->rows(3)
                            ->columnSpanFull(),
                        Grid::make(2)->schema([
                            TextInput::make('estimated_budget')
                                ->label('Estimasi Total Anggaran (Rp)')
                                ->numeric()
                                ->prefix('Rp')
                                ->required(),
                            Select::make('status')
                                ->label('Status Usulan')
                                ->options(ProposalStatus::class)
                                ->default(ProposalStatus::Draft)
                                ->disabled()
                                ->dehydrated(),
                        ]),
                        FileUpload::make('nota_dinas_file')
                            ->label('Nota Dinas Usulan Kebutuhan BMN (PDF)')
                            ->disk('public')
                            ->directory('proposals/nota-dinas')
                            ->acceptedFileTypes(['application/pdf'])
                            ->openable()
                            ->downloadable()
                            ->maxSize(10240)
                            ->columnSpanFull(),
                    ]),

                Section::make('Hasil Telaah Aset Eksisting (Kasubbag ADUM)')
                    ->collapsible()
                    ->collapsed(fn ($record) => empty($record?->asset_reviewed_at))
                    ->schema([
                        Textarea::make('asset_review_note')
                            ->label('Catatan Hasil Telaah Aset')
                            ->readOnly()
                            ->rows(2)
                            ->columnSpanFull(),
                    ]),

                Section::make('Persetujuan Prinsip KPA')
                    ->collapsible()
                    ->collapsed(fn ($record) => empty($record?->kpa_approved_at))
                    ->schema([
                        Textarea::make('kpa_approval_note')
                            ->label('Catatan KPA')
                            ->readOnly()
                            ->rows(2)
                            ->columnSpanFull(),
                        FileUpload::make('kpa_approval_file')
                            ->label('Nota Dinas Persetujuan KPA')
                            ->disk('public')
                            ->disabled()
                            ->openable()
                            ->downloadable()
                            ->columnSpanFull(),
                    ]),

                Section::make('Disposisi PPK & Cek POK DIPA')
                    ->collapsible()
                    ->collapsed(fn ($record) => empty($record?->ppk_reviewed_at))
                    ->schema([
                        Textarea::make('ppk_disposition_note')
                            ->label('Catatan Disposisi PPK')
                            ->readOnly()
                            ->rows(2)
                            ->columnSpanFull(),
                        FileUpload::make('ppk_disposition_file')
                            ->label('Lembar Disposisi PPK')
                            ->disk('public')
                            ->disabled()
                            ->openable()
                            ->downloadable()
                            ->columnSpanFull(),
                    ]),
            ]);
    }
}
