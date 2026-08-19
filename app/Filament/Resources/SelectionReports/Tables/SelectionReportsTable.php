<?php

namespace App\Filament\Resources\SelectionReports\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class SelectionReportsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('bahp_number')
                    ->label('No. BAHP')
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
                    ->label('Vendor Terpilih')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('final_amount')
                    ->label('Nilai Akhir')
                    ->money('IDR', locale: 'id')
                    ->sortable(),
                TextColumn::make('bahp_date')
                    ->label('Tgl BAHP')
                    ->date('d M Y')
                    ->sortable(),
                TextColumn::make('issuer.name')
                    ->label('Diterbitkan Oleh')
                    ->searchable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                SelectFilter::make('procurement_package_id')
                    ->label('Paket')
                    ->relationship('package', 'name'),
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
