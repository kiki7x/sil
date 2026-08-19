<?php

namespace App\Filament\Resources\VendorInvitations\Tables;

use App\Enums\InvitationStatus;
use Filament\Actions\Action;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Notifications\Notification;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class VendorInvitationsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('invitation_number')
                    ->label('No. Undangan')
                    ->badge()
                    ->color('primary')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('package.name')
                    ->label('Paket Pengadaan')
                    ->searchable()
                    ->sortable()
                    ->wrap()
                    ->weight('bold'),
                TextColumn::make('vendor.company_name')
                    ->label('Vendor Terundang')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('invitation_date')
                    ->label('Tgl Undangan')
                    ->date('d M Y')
                    ->sortable(),
                TextColumn::make('response_status')
                    ->label('Status Respons')
                    ->badge()
                    ->sortable(),
                TextColumn::make('responded_at')
                    ->label('Direspons Pada')
                    ->dateTime('d M Y H:i')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                SelectFilter::make('response_status')
                    ->label('Status Respons')
                    ->options(InvitationStatus::class),
                SelectFilter::make('procurement_package_id')
                    ->label('Paket')
                    ->relationship('package', 'name'),
            ])
            ->recordActions([
                ViewAction::make(),
                EditAction::make()
                    ->visible(fn ($record) => $record->response_status === InvitationStatus::Pending),

                // Vendor Accept Action
                Action::make('accept_invitation')
                    ->label('Terima Undangan')
                    ->icon('heroicon-o-check-circle')
                    ->color('success')
                    ->requiresConfirmation()
                    ->modalHeading('Konfirmasi Penerimaan Undangan')
                    ->modalDescription('Apakah vendor bersedia mengikuti proses pengadaan ini?')
                    ->visible(fn ($record) => $record->response_status === InvitationStatus::Pending)
                    ->action(function ($record) {
                        $record->update([
                            'response_status' => InvitationStatus::Accepted,
                            'responded_at' => now(),
                        ]);

                        Notification::make()
                            ->title('Undangan Diterima')
                            ->body('Penyedia telah menyetujui undangan pengadaan ini.')
                            ->success()
                            ->send();
                    }),

                // Vendor Decline Action
                Action::make('decline_invitation')
                    ->label('Tolak Undangan')
                    ->icon('heroicon-o-x-circle')
                    ->color('danger')
                    ->requiresConfirmation()
                    ->modalHeading('Konfirmasi Penolakan Undangan')
                    ->modalDescription('Apakah penyedia menyatakan tidak dapat mengikuti pengadaan ini?')
                    ->visible(fn ($record) => $record->response_status === InvitationStatus::Pending)
                    ->action(function ($record) {
                        $record->update([
                            'response_status' => InvitationStatus::Declined,
                            'responded_at' => now(),
                        ]);

                        Notification::make()
                            ->title('Undangan Ditolak')
                            ->body('Penyedia menolak undangan pengadaan.')
                            ->warning()
                            ->send();
                    }),

                DeleteAction::make()
                    ->visible(fn ($record) => $record->response_status === InvitationStatus::Pending),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
