<?php

namespace App\Filament\Resources\Handovers\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class HandoversTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('bast_number')
                    ->label('No. BAST')
                    ->badge()
                    ->color('primary')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('contract.contract_number')
                    ->label('No. Kontrak')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('contract.package.name')
                    ->label('Nama Paket')
                    ->searchable()
                    ->sortable()
                    ->wrap()
                    ->weight('bold'),
                TextColumn::make('vendor.company_name')
                    ->label('Penyedia / Vendor')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('handover_date')
                    ->label('Tgl BAST')
                    ->date('d M Y')
                    ->sortable(),
                TextColumn::make('approver.name')
                    ->label('Disetujui Oleh (PPK)')
                    ->searchable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                //
            ])
            ->recordActions([
                ViewAction::make(),
                EditAction::make(),
                DeleteAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
