<?php

namespace App\Filament\Resources\Negotiations\Tables;

use App\Enums\NegotiationStatus;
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

class NegotiationsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('package.name')
                    ->label('Paket Pengadaan')
                    ->searchable()
                    ->sortable()
                    ->wrap()
                    ->weight('bold'),
                TextColumn::make('vendor.company_name')
                    ->label('Penyedia / Vendor')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('initial_amount')
                    ->label('Harga Awal')
                    ->money('IDR', locale: 'id')
                    ->sortable(),
                TextColumn::make('negotiated_amount')
                    ->label('Harga Negosiasi')
                    ->money('IDR', locale: 'id')
                    ->sortable(),
                TextColumn::make('negotiation_date')
                    ->label('Tgl Negosiasi')
                    ->date('d M Y')
                    ->sortable(),
                TextColumn::make('status')
                    ->label('Status')
                    ->badge()
                    ->sortable(),
            ])
            ->filters([
                SelectFilter::make('status')
                    ->label('Status')
                    ->options(NegotiationStatus::class),
                SelectFilter::make('procurement_package_id')
                    ->label('Paket')
                    ->relationship('package', 'name'),
            ])
            ->recordActions([
                ViewAction::make(),
                EditAction::make()
                    ->visible(fn ($record) => $record->status === NegotiationStatus::InProgress),

                // Agree Action
                Action::make('agree_negotiation')
                    ->label('Sepakat')
                    ->icon('heroicon-o-check-badge')
                    ->color('success')
                    ->requiresConfirmation()
                    ->modalHeading('Konfirmasi Kesepakatan Negosiasi')
                    ->modalDescription('Apakah proses negosiasi telah mencapai kesepakatan harga final?')
                    ->visible(fn ($record) => $record->status === NegotiationStatus::InProgress)
                    ->action(function ($record) {
                        $record->update([
                            'status' => NegotiationStatus::Agreed,
                        ]);

                        Notification::make()
                            ->title('Negosiasi Disepakati')
                            ->body('Hasil negosiasi telah disetujui. Langkah selanjutnya: terbitkan BAHP.')
                            ->success()
                            ->send();
                    }),

                // Fail Action
                Action::make('fail_negotiation')
                    ->label('Gagal')
                    ->icon('heroicon-o-x-circle')
                    ->color('danger')
                    ->requiresConfirmation()
                    ->modalHeading('Konfirmasi Kegagalan Negosiasi')
                    ->modalDescription('Apakah negosiasi tidak mencapai kesepakatan harga?')
                    ->visible(fn ($record) => $record->status === NegotiationStatus::InProgress)
                    ->action(function ($record) {
                        $record->update([
                            'status' => NegotiationStatus::Failed,
                        ]);

                        Notification::make()
                            ->title('Negosiasi Gagal')
                            ->body('Status negosiasi ditandai gagal / tidak sepakat.')
                            ->warning()
                            ->send();
                    }),

                DeleteAction::make()
                    ->visible(fn ($record) => $record->status === NegotiationStatus::InProgress),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
