<?php

namespace App\Filament\Resources\Disbursements\Tables;

use App\Enums\DisbursementStatus;
use App\Enums\TermStatus;
use Filament\Actions\Action;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Notifications\Notification;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Support\Facades\Auth;

class DisbursementsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('sp2d_number')
                    ->label('No. SP2D')
                    ->badge()
                    ->color('primary')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('contract.contract_number')
                    ->label('No. Kontrak')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('term.term_name')
                    ->label('Tahapan Termin')
                    ->searchable()
                    ->sortable()
                    ->weight('bold'),
                TextColumn::make('amount')
                    ->label('Nilai Dicairkan')
                    ->money('IDR', locale: 'id')
                    ->sortable(),
                TextColumn::make('disbursement_date')
                    ->label('Tgl Cair')
                    ->date('d M Y')
                    ->sortable(),
                IconColumn::make('spj_verified')
                    ->label('SPJ Sah')
                    ->boolean(),
                TextColumn::make('status')
                    ->label('Status')
                    ->badge()
                    ->sortable(),
            ])
            ->filters([
                SelectFilter::make('status')
                    ->label('Status')
                    ->options(DisbursementStatus::class),
            ])
            ->recordActions([
                ViewAction::make(),
                EditAction::make()
                    ->visible(fn ($record) => $record->status !== DisbursementStatus::Disbursed),

                // Verify SPJ Action (Bendahara)
                Action::make('verify_spj')
                    ->label('Verifikasi SPJ')
                    ->icon('heroicon-o-document-check')
                    ->color('info')
                    ->requiresConfirmation()
                    ->modalHeading('Verifikasi Kelengkapan SPJ')
                    ->modalDescription('Apakah berkas kuitansi, faktur pajak, dan bukti transaksi SPJ telah lengkap dan sah?')
                    ->visible(fn ($record) => ! $record->spj_verified)
                    ->action(function ($record) {
                        $record->update([
                            'spj_verified' => true,
                            'spj_verified_by' => Auth::id(),
                            'spj_verified_at' => now(),
                            'status' => DisbursementStatus::SpjVerified,
                        ]);

                        Notification::make()
                            ->title('SPJ Terverifikasi')
                            ->body('Berkas SPJ telah disahkan oleh Bendahara.')
                            ->success()
                            ->send();
                    }),

                // Disburse Action (Bendahara)
                Action::make('disburse')
                    ->label('Cairkan Dana')
                    ->icon('heroicon-o-banknotes')
                    ->color('success')
                    ->requiresConfirmation()
                    ->modalHeading('Konfirmasi Pencairan Dana')
                    ->modalDescription('Apakah transfer dana ke rekening penyedia telah berhasil dieksekusi?')
                    ->visible(fn ($record) => $record->status !== DisbursementStatus::Disbursed)
                    ->action(function ($record) {
                        $record->update([
                            'status' => DisbursementStatus::Disbursed,
                        ]);

                        $record->term?->update(['status' => TermStatus::Disbursed]);

                        Notification::make()
                            ->title('Dana Berhasil Dicairkan')
                            ->body('Status termin dan SP2D telah dimutakhirkan menjadi Dicairkan.')
                            ->success()
                            ->send();
                    }),

                DeleteAction::make()
                    ->visible(fn ($record) => $record->status !== DisbursementStatus::Disbursed),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
