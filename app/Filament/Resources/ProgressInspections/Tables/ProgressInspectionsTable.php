<?php

namespace App\Filament\Resources\ProgressInspections\Tables;

use App\Enums\InspectionResult;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class ProgressInspectionsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('bapk_number')
                    ->label('No. BAPK')
                    ->badge()
                    ->color('primary')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('claim.contract.contract_number')
                    ->label('No. Kontrak')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('term.term_name')
                    ->label('Tahapan Termin')
                    ->searchable()
                    ->sortable()
                    ->weight('bold'),
                TextColumn::make('claim.vendor.company_name')
                    ->label('Vendor')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('inspection_date')
                    ->label('Tgl Pemeriksaan')
                    ->date('d M Y')
                    ->sortable(),
                TextColumn::make('result')
                    ->label('Hasil')
                    ->badge()
                    ->sortable(),
                TextColumn::make('inspector.name')
                    ->label('Pemeriksa (PPK)')
                    ->searchable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                SelectFilter::make('result')
                    ->label('Hasil Pemeriksaan')
                    ->options(InspectionResult::class),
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
