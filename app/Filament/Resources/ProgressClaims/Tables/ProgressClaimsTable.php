<?php

namespace App\Filament\Resources\ProgressClaims\Tables;

use App\Enums\ClaimStatus;
use App\Enums\TermStatus;
use Filament\Actions\Action;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Forms\Components\Radio;
use Filament\Notifications\Notification;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class ProgressClaimsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('contract.contract_number')
                    ->label('No. Kontrak')
                    ->badge()
                    ->color('primary')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('term.term_name')
                    ->label('Tahapan Termin')
                    ->searchable()
                    ->sortable()
                    ->weight('bold'),
                TextColumn::make('vendor.company_name')
                    ->label('Penyedia / Vendor')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('progress_percentage')
                    ->label('Klaim Bobot')
                    ->suffix('%')
                    ->sortable(),
                TextColumn::make('claim_date')
                    ->label('Tgl Klaim')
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
                    ->options(ClaimStatus::class),
                SelectFilter::make('contract_id')
                    ->label('Kontrak')
                    ->relationship('contract', 'contract_number'),
            ])
            ->recordActions([
                ViewAction::make(),
                EditAction::make()
                    ->visible(fn ($record) => in_array($record->status, [ClaimStatus::Submitted, ClaimStatus::RevisionNeeded])),

                // Review Action (PPK)
                Action::make('review_claim')
                    ->label('Review Klaim')
                    ->icon('heroicon-o-check-badge')
                    ->color('info')
                    ->visible(fn ($record) => in_array($record->status, [ClaimStatus::Submitted, ClaimStatus::UnderReview]))
                    ->schema([
                        Radio::make('status')
                            ->label('Keputusan Review PPK')
                            ->options([
                                'approved' => 'Setujui Klaim (Siap Inspeksi Fisik BAPK)',
                                'under_review' => 'Sedang Ditinjau / Dalam Verifikasi Lapangan',
                                'revision_needed' => 'Minta Revisi / Berkas Tidak Lengkap',
                            ])
                            ->default('approved')
                            ->required(),
                    ])
                    ->action(function ($record, array $data) {
                        $newStatus = ClaimStatus::from($data['status']);

                        $record->update([
                            'status' => $newStatus,
                        ]);

                        if ($newStatus === ClaimStatus::Approved) {
                            $record->term?->update(['status' => TermStatus::Claimed]);
                        }

                        Notification::make()
                            ->title('Status Klaim Diperbarui')
                            ->body("Klaim termin kini berstatus: {$newStatus->getLabel()}")
                            ->success()
                            ->send();
                    }),

                DeleteAction::make()
                    ->visible(fn ($record) => $record->status === ClaimStatus::Submitted),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
