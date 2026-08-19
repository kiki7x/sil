<?php

namespace App\Filament\Resources\ProcurementProposals\Tables;

use App\Enums\ProposalStatus;
use Filament\Actions\Action;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ForceDeleteBulkAction;
use Filament\Actions\RestoreBulkAction;
use Filament\Actions\ViewAction;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Radio;
use Filament\Forms\Components\Textarea;
use Filament\Notifications\Notification;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\TrashedFilter;
use Filament\Tables\Table;
use Illuminate\Support\Facades\Auth;

class ProcurementProposalsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('proposal_number')
                    ->label('No. Usulan')
                    ->badge()
                    ->color('gray')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('title')
                    ->label('Judul Pengadaan')
                    ->searchable()
                    ->sortable()
                    ->wrap()
                    ->weight('bold'),
                TextColumn::make('workUnit.name')
                    ->label('Unit Pengusul')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('estimated_budget')
                    ->label('Estimasi Anggaran')
                    ->money('IDR', locale: 'id')
                    ->sortable(),
                TextColumn::make('status')
                    ->label('Status Usulan')
                    ->badge()
                    ->sortable(),
                TextColumn::make('created_at')
                    ->label('Tgl Pengajuan')
                    ->dateTime('d M Y')
                    ->sortable(),
            ])
            ->filters([
                SelectFilter::make('status')
                    ->label('Status')
                    ->options(ProposalStatus::class),
                SelectFilter::make('work_unit_id')
                    ->label('Unit Kerja')
                    ->relationship('workUnit', 'name'),
                TrashedFilter::make(),
            ])
            ->recordActions([
                ViewAction::make(),
                EditAction::make()
                    ->visible(fn ($record) => $record->status === ProposalStatus::Draft),

                // 1. Submit Action (Pengusul)
                Action::make('submit_proposal')
                    ->label('Ajukan Usulan')
                    ->icon('heroicon-o-paper-airplane')
                    ->color('info')
                    ->requiresConfirmation()
                    ->modalHeading('Ajukan Usulan Pengadaan')
                    ->modalDescription('Apakah Anda yakin ingin mengajukan usulan pengadaan ini untuk ditelaah oleh Kasubbag ADUM?')
                    ->visible(fn ($record) => $record->status === ProposalStatus::Draft)
                    ->action(function ($record) {
                        if (! $record->nota_dinas_file) {
                            Notification::make()
                                ->title('Gagal Mengajukan')
                                ->body('Nota Dinas Usulan Kebutuhan BMN wajib diunggah sebelum mengajukan usulan.')
                                ->danger()
                                ->send();
                            return;
                        }

                        $record->update([
                            'status' => ProposalStatus::Submitted,
                            'proposed_by' => Auth::id() ?? $record->proposed_by,
                        ]);

                        Notification::make()
                            ->title('Usulan Berhasil Diajukan')
                            ->body('Usulan telah diteruskan ke Kasubbag ADUM untuk telaah aset eksisting.')
                            ->success()
                            ->send();
                    }),

                // 2. Telaah Aset (Kasubbag ADUM)
                Action::make('asset_review')
                    ->label('Telaah Aset')
                    ->icon('heroicon-o-clipboard-document-check')
                    ->color('warning')
                    ->visible(fn ($record) => $record->status === ProposalStatus::Submitted)
                    ->schema([
                        Radio::make('decision')
                            ->label('Keputusan Telaah Aset')
                            ->options([
                                'approve' => 'Lolos Telaah Aset (Lanjut ke KPA)',
                                'reject' => 'Tolak Usulan',
                            ])
                            ->default('approve')
                            ->required(),
                        Textarea::make('asset_review_note')
                            ->label('Catatan Telaah Aset Eksisting')
                            ->placeholder('Tuliskan hasil pengecekan aset eksisting dan ketersediaan barang...')
                            ->required()
                            ->rows(3),
                    ])
                    ->action(function ($record, array $data) {
                        $isApproved = $data['decision'] === 'approve';

                        $record->update([
                            'status' => $isApproved ? ProposalStatus::AssetReviewed : ProposalStatus::Rejected,
                            'asset_review_note' => $data['asset_review_note'],
                            'asset_reviewed_by' => Auth::id(),
                            'asset_reviewed_at' => now(),
                        ]);

                        Notification::make()
                            ->title($isApproved ? 'Telaah Aset Selesai' : 'Usulan Ditolak')
                            ->body($isApproved ? 'Usulan diteruskan ke KPA untuk persetujuan prinsip anggaran.' : 'Usulan pengadaan ditolak.')
                            ->status($isApproved ? 'success' : 'danger')
                            ->send();
                    }),

                // 3. Persetujuan Prinsip (KPA)
                Action::make('kpa_approval')
                    ->label('Persetujuan KPA')
                    ->icon('heroicon-o-check-badge')
                    ->color('primary')
                    ->visible(fn ($record) => $record->status === ProposalStatus::AssetReviewed)
                    ->schema([
                        Radio::make('decision')
                            ->label('Keputusan KPA')
                            ->options([
                                'approve' => 'Setujui Usulan Anggaran (Lanjut ke PPK)',
                                'reject' => 'Tolak Usulan Anggaran',
                            ])
                            ->default('approve')
                            ->required(),
                        Textarea::make('kpa_approval_note')
                            ->label('Catatan Persetujuan KPA')
                            ->rows(3),
                        FileUpload::make('kpa_approval_file')
                            ->label('Nota Dinas Persetujuan KPA (PDF)')
                            ->disk('public')
                            ->directory('proposals/kpa-approvals')
                            ->acceptedFileTypes(['application/pdf'])
                            ->openable()
                            ->maxSize(10240),
                    ])
                    ->action(function ($record, array $data) {
                        $isApproved = $data['decision'] === 'approve';

                        $record->update([
                            'status' => $isApproved ? ProposalStatus::KpaApproved : ProposalStatus::Rejected,
                            'kpa_approval_note' => $data['kpa_approval_note'] ?? null,
                            'kpa_approval_file' => $data['kpa_approval_file'] ?? null,
                            'kpa_approved_by' => Auth::id(),
                            'kpa_approved_at' => now(),
                        ]);

                        Notification::make()
                            ->title($isApproved ? 'Persetujuan KPA Diberikan' : 'Usulan Ditolak KPA')
                            ->body($isApproved ? 'Usulan diteruskan ke PPK untuk pengecekan POK DIPA dan disposisi.' : 'Usulan pengadaan ditolak KPA.')
                            ->status($isApproved ? 'success' : 'danger')
                            ->send();
                    }),

                // 4. Disposisi & Cek POK DIPA (PPK)
                Action::make('ppk_disposition')
                    ->label('Disposisi PPK')
                    ->icon('heroicon-o-arrow-right-circle')
                    ->color('success')
                    ->visible(fn ($record) => $record->status === ProposalStatus::KpaApproved)
                    ->schema([
                        Radio::make('decision')
                            ->label('Keputusan Disposisi PPK')
                            ->options([
                                'approve' => 'Sesuai DIPA (Siap Terbitkan Paket Pengadaan)',
                                'reject' => 'Tolak / Tidak Sesuai DIPA',
                            ])
                            ->default('approve')
                            ->required(),
                        Textarea::make('ppk_disposition_note')
                            ->label('Catatan Disposisi PPK')
                            ->placeholder('Catatan terkait akun anggaran, MAK, atau instruksi pelaksanaan...')
                            ->required()
                            ->rows(3),
                        FileUpload::make('ppk_disposition_file')
                            ->label('Lembar Disposisi PPK (PDF)')
                            ->disk('public')
                            ->directory('proposals/ppk-dispositions')
                            ->acceptedFileTypes(['application/pdf'])
                            ->openable()
                            ->maxSize(10240),
                    ])
                    ->action(function ($record, array $data) {
                        $isApproved = $data['decision'] === 'approve';

                        $record->update([
                            'status' => $isApproved ? ProposalStatus::PpkApproved : ProposalStatus::Rejected,
                            'ppk_disposition_note' => $data['ppk_disposition_note'],
                            'ppk_disposition_file' => $data['ppk_disposition_file'] ?? null,
                            'ppk_reviewed_by' => Auth::id(),
                            'ppk_reviewed_at' => now(),
                        ]);

                        Notification::make()
                            ->title($isApproved ? 'Disposisi PPK Selesai' : 'Usulan Ditolak PPK')
                            ->body($isApproved ? 'Usulan siap diterbitkan sebagai Paket Pekerjaan / Pengadaan.' : 'Usulan pengadaan ditolak PPK.')
                            ->status($isApproved ? 'success' : 'danger')
                            ->send();
                    }),

                DeleteAction::make()
                    ->visible(fn ($record) => $record->status === ProposalStatus::Draft),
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
