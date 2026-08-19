<?php

namespace App\Filament\Resources\Vendors\Schemas;

use App\Enums\VendorVerificationStatus;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class VendorForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Informasi Perusahaan')
                    ->schema([
                        Grid::make(2)->schema([
                            TextInput::make('company_name')
                                ->label('Nama Perusahaan / Badan Usaha')
                                ->placeholder('PT / CV...')
                                ->required()
                                ->maxLength(255),
                            TextInput::make('director_name')
                                ->label('Nama Direktur / Penanggung Jawab')
                                ->required()
                                ->maxLength(255),
                        ]),
                        Grid::make(2)->schema([
                            TextInput::make('npwp')
                                ->label('Nomor Pokok Wajib Pajak (NPWP)')
                                ->unique(ignoreRecord: true)
                                ->required()
                                ->maxLength(30),
                            TextInput::make('nib')
                                ->label('Nomor Induk Berusaha (NIB)')
                                ->unique(ignoreRecord: true)
                                ->required()
                                ->maxLength(30),
                        ]),
                        Grid::make(2)->schema([
                            TextInput::make('email')
                                ->label('Email Perusahaan')
                                ->email()
                                ->required()
                                ->maxLength(255),
                            TextInput::make('phone')
                                ->label('Nomor Telepon / WhatsApp')
                                ->tel()
                                ->required()
                                ->maxLength(30),
                        ]),
                        Textarea::make('address')
                            ->label('Alamat Lengkap Perusahaan')
                            ->required()
                            ->rows(2)
                            ->columnSpanFull(),
                        Select::make('user_id')
                            ->label('Akun Pengguna Terkait')
                            ->relationship('user', 'name')
                            ->searchable()
                            ->preload()
                            ->nullable(),
                    ]),

                Section::make('Dokumen Legalitas')
                    ->description('Unggah dokumen legalitas perusahaan (Format: PDF / Gambar, maks 10MB)')
                    ->collapsible()
                    ->schema([
                        Grid::make(2)->schema([
                            FileUpload::make('ktp_file')
                                ->label('KTP Direktur')
                                ->disk('public')
                                ->directory('vendors/ktp')
                                ->openable()
                                ->downloadable()
                                ->maxSize(10240),
                            FileUpload::make('deed_file')
                                ->label('Akta Pendirian / Perubahan')
                                ->disk('public')
                                ->directory('vendors/akta')
                                ->openable()
                                ->downloadable()
                                ->maxSize(10240),
                        ]),
                        Grid::make(2)->schema([
                            FileUpload::make('nib_file')
                                ->label('Dokumen NIB')
                                ->disk('public')
                                ->directory('vendors/nib')
                                ->openable()
                                ->downloadable()
                                ->maxSize(10240),
                            FileUpload::make('npwp_file')
                                ->label('Dokumen NPWP Perusahaan')
                                ->disk('public')
                                ->directory('vendors/npwp')
                                ->openable()
                                ->downloadable()
                                ->maxSize(10240),
                        ]),
                        FileUpload::make('tax_report_file')
                            ->label('Laporan SPT Pajak 1 Tahun Terakhir')
                            ->disk('public')
                            ->directory('vendors/pajak')
                            ->openable()
                            ->downloadable()
                            ->maxSize(10240)
                            ->columnSpanFull(),
                    ]),

                Section::make('Status Verifikasi')
                    ->schema([
                        Select::make('verification_status')
                            ->label('Status Verifikasi')
                            ->options(VendorVerificationStatus::class)
                            ->default(VendorVerificationStatus::Pending)
                            ->required(),
                        Textarea::make('rejection_note')
                            ->label('Catatan Penolakan (Jika ditolak)')
                            ->rows(2)
                            ->columnSpanFull(),
                    ]),
            ]);
    }
}
