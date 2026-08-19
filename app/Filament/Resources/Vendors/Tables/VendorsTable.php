<?php

namespace App\Filament\Resources\Vendors\Tables;

use App\Enums\VendorVerificationStatus;
use Filament\Actions\Action;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ForceDeleteBulkAction;
use Filament\Actions\RestoreBulkAction;
use Filament\Actions\ViewAction;
use Filament\Forms\Components\Textarea;
use Filament\Notifications\Notification;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\TrashedFilter;
use Filament\Tables\Table;
use Illuminate\Support\Facades\Auth;

class VendorsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('company_name')
                    ->label('Nama Perusahaan')
                    ->searchable()
                    ->sortable()
                    ->weight('bold'),
                TextColumn::make('director_name')
                    ->label('Direktur')
                    ->searchable(),
                TextColumn::make('npwp')
                    ->label('NPWP')
                    ->searchable()
                    ->badge()
                    ->color('gray'),
                TextColumn::make('nib')
                    ->label('NIB')
                    ->searchable(),
                TextColumn::make('phone')
                    ->label('Telepon / WA')
                    ->searchable(),
                TextColumn::make('verification_status')
                    ->label('Status Verifikasi')
                    ->badge()
                    ->sortable(),
                TextColumn::make('verified_at')
                    ->label('Diverifikasi Pada')
                    ->dateTime('d M Y H:i')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('created_at')
                    ->label('Terdaftar')
                    ->dateTime('d M Y')
                    ->sortable(),
            ])
            ->filters([
                SelectFilter::make('verification_status')
                    ->label('Status Verifikasi')
                    ->options(VendorVerificationStatus::class),
                TrashedFilter::make(),
            ])
            ->recordActions([
                ViewAction::make(),
                EditAction::make(),
                Action::make('verify')
                    ->label('Verifikasi')
                    ->icon('heroicon-o-check-badge')
                    ->color('success')
                    ->requiresConfirmation()
                    ->modalHeading('Verifikasi Berkas Vendor')
                    ->modalDescription('Apakah Anda yakin dokumen legalitas vendor ini telah lengkap dan valid?')
                    ->visible(fn ($record) => $record->verification_status !== VendorVerificationStatus::Verified)
                    ->action(function ($record) {
                        $record->update([
                            'verification_status' => VendorVerificationStatus::Verified,
                            'verified_by' => Auth::id(),
                            'verified_at' => now(),
                            'rejection_note' => null,
                        ]);

                        Notification::make()
                            ->title('Vendor Berhasil Diverifikasi')
                            ->success()
                            ->send();
                    }),
                Action::make('reject')
                    ->label('Tolak')
                    ->icon('heroicon-o-x-circle')
                    ->color('danger')
                    ->schema([
                        Textarea::make('rejection_note')
                            ->label('Alasan Penolakan')
                            ->placeholder('Sebutkan dokumen atau alasan ketidaksesuaian...')
                            ->required()
                            ->rows(3),
                    ])
                    ->visible(fn ($record) => $record->verification_status !== VendorVerificationStatus::Rejected)
                    ->action(function ($record, array $data) {
                        $record->update([
                            'verification_status' => VendorVerificationStatus::Rejected,
                            'verified_by' => Auth::id(),
                            'verified_at' => now(),
                            'rejection_note' => $data['rejection_note'],
                        ]);

                        Notification::make()
                            ->title('Vendor Ditolak')
                            ->warning()
                            ->send();
                    }),
                DeleteAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                    ForceDeleteBulkAction::make(),
                    RestoreBulkAction::make(),
                ]),
            ]);
    }
}
