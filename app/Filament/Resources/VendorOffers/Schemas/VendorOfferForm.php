<?php

namespace App\Filament\Resources\VendorOffers\Schemas;

use App\Enums\InvitationStatus;
use App\Enums\OfferStatus;
use App\Models\VendorInvitation;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class VendorOfferForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Rincian Surat Penawaran')
                    ->schema([
                        Select::make('vendor_invitation_id')
                            ->label('Undangan Pengadaan Terkait')
                            ->relationship(
                                name: 'invitation',
                                titleAttribute: 'invitation_number',
                                modifyQueryUsing: fn ($query) => $query->where('response_status', InvitationStatus::Accepted)
                            )
                            ->searchable()
                            ->preload()
                            ->required()
                            ->live()
                            ->afterStateUpdated(function ($state, $set) {
                                if ($state) {
                                    $invitation = VendorInvitation::with(['package', 'vendor'])->find($state);
                                    if ($invitation) {
                                        $set('procurement_package_id', $invitation->procurement_package_id);
                                        $set('vendor_id', $invitation->vendor_id);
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
                        Grid::make(2)->schema([
                            TextInput::make('offer_amount')
                                ->label('Nilai Penawaran / RAB (Rp)')
                                ->numeric()
                                ->prefix('Rp')
                                ->required(),
                            Select::make('status')
                                ->label('Status Penawaran')
                                ->options(OfferStatus::class)
                                ->default(OfferStatus::Submitted)
                                ->required(),
                        ]),
                        FileUpload::make('offer_file')
                            ->label('Dokumen Surat Penawaran & RAB (PDF)')
                            ->disk('public')
                            ->directory('offers')
                            ->acceptedFileTypes(['application/pdf'])
                            ->openable()
                            ->downloadable()
                            ->maxSize(10240)
                            ->columnSpanFull(),
                        FileUpload::make('supporting_documents')
                            ->label('Dokumen Teknis Pendukung (Multiple)')
                            ->disk('public')
                            ->directory('offers/supporting')
                            ->multiple()
                            ->openable()
                            ->downloadable()
                            ->columnSpanFull(),
                    ]),
            ]);
    }
}
