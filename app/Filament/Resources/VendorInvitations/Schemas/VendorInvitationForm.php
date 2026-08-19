<?php

namespace App\Filament\Resources\VendorInvitations\Schemas;

use App\Enums\InvitationStatus;
use App\Enums\PackageStatus;
use App\Enums\VendorVerificationStatus;
use App\Services\NumberingService;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class VendorInvitationForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Surat Undangan Pengadaan')
                    ->schema([
                        Grid::make(2)->schema([
                            TextInput::make('invitation_number')
                                ->label('Nomor Undangan')
                                ->default(fn () => NumberingService::generate('invitation'))
                                ->readOnly()
                                ->required(),
                            DatePicker::make('invitation_date')
                                ->label('Tanggal Undangan')
                                ->default(now())
                                ->required(),
                        ]),
                        Select::make('procurement_package_id')
                            ->label('Paket Pekerjaan / Pengadaan')
                            ->relationship(
                                name: 'package',
                                titleAttribute: 'name',
                                modifyQueryUsing: fn ($query) => $query->whereIn('status', [PackageStatus::Published, PackageStatus::InProcess])
                            )
                            ->searchable()
                            ->preload()
                            ->required(),
                        Select::make('vendor_id')
                            ->label('Penyedia / Vendor (Terverifikasi)')
                            ->relationship(
                                name: 'vendor',
                                titleAttribute: 'company_name',
                                modifyQueryUsing: fn ($query) => $query->where('verification_status', VendorVerificationStatus::Verified)
                            )
                            ->searchable()
                            ->preload()
                            ->required(),
                        Select::make('response_status')
                            ->label('Status Respons Vendor')
                            ->options(InvitationStatus::class)
                            ->default(InvitationStatus::Pending)
                            ->disabled()
                            ->dehydrated(),
                        FileUpload::make('invitation_file')
                            ->label('Dokumen Surat Undangan (PDF)')
                            ->disk('public')
                            ->directory('invitations')
                            ->acceptedFileTypes(['application/pdf'])
                            ->openable()
                            ->downloadable()
                            ->maxSize(10240)
                            ->columnSpanFull(),
                    ]),
            ]);
    }
}
