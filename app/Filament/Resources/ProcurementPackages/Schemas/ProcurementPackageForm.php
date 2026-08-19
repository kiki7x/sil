<?php

namespace App\Filament\Resources\ProcurementPackages\Schemas;

use App\Enums\PackageStatus;
use App\Enums\ProcurementMethod;
use App\Enums\ProposalStatus;
use App\Models\ProcurementProposal;
use App\Services\NumberingService;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class ProcurementPackageForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Rincian Paket Pengadaan')
                    ->schema([
                        Grid::make(2)->schema([
                            TextInput::make('package_number')
                                ->label('Nomor Paket')
                                ->default(fn () => NumberingService::generate('package'))
                                ->readOnly()
                                ->required(),
                            Select::make('procurement_proposal_id')
                                ->label('Dasar Usulan Pengadaan (Disetujui PPK)')
                                ->relationship(
                                    name: 'proposal',
                                    titleAttribute: 'title',
                                    modifyQueryUsing: fn ($query) => $query->where('status', ProposalStatus::PpkApproved)
                                )
                                ->searchable()
                                ->preload()
                                ->required()
                                ->live()
                                ->afterStateUpdated(function ($state, $set) {
                                    if ($state) {
                                        $proposal = ProcurementProposal::find($state);
                                        if ($proposal) {
                                            $set('name', $proposal->title);
                                            $set('budget_ceiling', $proposal->estimated_budget);
                                        }
                                    }
                                }),
                        ]),
                        TextInput::make('name')
                            ->label('Nama Paket Pekerjaan / Pengadaan')
                            ->placeholder('Contoh: Pengadaan Alat Praktik Dapur Seni Kuliner Tahun 2026')
                            ->required()
                            ->maxLength(255),
                        Grid::make(3)->schema([
                            TextInput::make('mak_code')
                                ->label('Kode Akun / MAK DIPA')
                                ->placeholder('Contoh: 521811')
                                ->required()
                                ->maxLength(50),
                            TextInput::make('budget_ceiling')
                                ->label('Pagu Anggaran (Rp)')
                                ->numeric()
                                ->prefix('Rp')
                                ->required(),
                            TextInput::make('hps_amount')
                                ->label('Nilai HPS (Rp)')
                                ->numeric()
                                ->prefix('Rp')
                                ->required()
                                ->lte('budget_ceiling'),
                        ]),
                        Grid::make(2)->schema([
                            Select::make('procurement_method')
                                ->label('Metode Pemilihan Penyedia')
                                ->options(ProcurementMethod::class)
                                ->default(ProcurementMethod::DirectAppointment)
                                ->required(),
                            Select::make('status')
                                ->label('Status Paket')
                                ->options(PackageStatus::class)
                                ->default(PackageStatus::Draft)
                                ->disabled()
                                ->dehydrated(),
                        ]),
                        FileUpload::make('hps_file')
                            ->label('Dokumen HPS / Rincian Harga Perkiraan Sendiri (PDF)')
                            ->disk('public')
                            ->directory('packages/hps')
                            ->acceptedFileTypes(['application/pdf'])
                            ->openable()
                            ->downloadable()
                            ->maxSize(10240)
                            ->columnSpanFull(),
                    ]),
            ]);
    }
}
