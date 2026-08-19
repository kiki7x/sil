<?php

namespace App\Filament\Resources\ProcurementPackages\Tables;

use App\Enums\PackageStatus;
use App\Enums\ProcurementMethod;
use Filament\Actions\Action;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ForceDeleteBulkAction;
use Filament\Actions\RestoreBulkAction;
use Filament\Actions\ViewAction;
use Filament\Notifications\Notification;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\TrashedFilter;
use Filament\Tables\Table;
use Illuminate\Support\Facades\Auth;

class ProcurementPackagesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('package_number')
                    ->label('No. Paket')
                    ->badge()
                    ->color('primary')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('name')
                    ->label('Nama Paket')
                    ->searchable()
                    ->sortable()
                    ->wrap()
                    ->weight('bold'),
                TextColumn::make('mak_code')
                    ->label('MAK')
                    ->badge()
                    ->color('gray')
                    ->searchable(),
                TextColumn::make('budget_ceiling')
                    ->label('Pagu Anggaran')
                    ->money('IDR', locale: 'id')
                    ->sortable(),
                TextColumn::make('hps_amount')
                    ->label('Nilai HPS')
                    ->money('IDR', locale: 'id')
                    ->sortable(),
                TextColumn::make('procurement_method')
                    ->label('Metode PBJ')
                    ->badge()
                    ->sortable(),
                TextColumn::make('status')
                    ->label('Status')
                    ->badge()
                    ->sortable(),
                TextColumn::make('published_at')
                    ->label('Diterbitkan Pada')
                    ->dateTime('d M Y H:i')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                SelectFilter::make('status')
                    ->label('Status')
                    ->options(PackageStatus::class),
                SelectFilter::make('procurement_method')
                    ->label('Metode PBJ')
                    ->options(ProcurementMethod::class),
                TrashedFilter::make(),
            ])
            ->recordActions([
                ViewAction::make(),
                EditAction::make()
                    ->visible(fn ($record) => $record->status === PackageStatus::Draft),

                // Publish Action (PPK)
                Action::make('publish_package')
                    ->label('Terbitkan Paket')
                    ->icon('heroicon-o-megaphone')
                    ->color('success')
                    ->requiresConfirmation()
                    ->modalHeading('Terbitkan Paket Pengadaan')
                    ->modalDescription('Apakah Anda yakin ingin mempublikasikan paket ini agar dapat diproses oleh Pejabat Pengadaan?')
                    ->visible(fn ($record) => $record->status === PackageStatus::Draft)
                    ->action(function ($record) {
                        if (! $record->hps_file) {
                            Notification::make()
                                ->title('Dokumen HPS Belum Diunggah')
                                ->body('Harap unggah dokumen HPS terlebih dahulu.')
                                ->warning()
                                ->send();
                            return;
                        }

                        $record->update([
                            'status' => PackageStatus::Published,
                            'published_by' => Auth::id(),
                            'published_at' => now(),
                        ]);

                        Notification::make()
                            ->title('Paket Berhasil Diterbitkan')
                            ->body('Paket pengadaan kini siap untuk proses pemilihan vendor / penyedia.')
                            ->success()
                            ->send();
                    }),

                DeleteAction::make()
                    ->visible(fn ($record) => $record->status === PackageStatus::Draft),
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
