<?php

namespace App\Filament\Resources\Contracts\Tables;

use App\Enums\ContractStatus;
use App\Enums\ContractType;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\TrashedFilter;
use Filament\Tables\Table;

class ContractsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('contract_number')
                    ->label('No. Kontrak / SPK')
                    ->badge()
                    ->color('primary')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('package.name')
                    ->label('Paket Pekerjaan')
                    ->searchable()
                    ->sortable()
                    ->wrap()
                    ->weight('bold'),
                TextColumn::make('vendor.company_name')
                    ->label('Vendor Pelaksana')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('contract_type')
                    ->label('Bentuk')
                    ->badge()
                    ->sortable(),
                TextColumn::make('contract_amount')
                    ->label('Nilai Kontrak')
                    ->money('IDR', locale: 'id')
                    ->sortable(),
                TextColumn::make('term_count')
                    ->label('Termin')
                    ->badge()
                    ->color('gray')
                    ->alignCenter(),
                TextColumn::make('status')
                    ->label('Status')
                    ->badge()
                    ->sortable(),
                TextColumn::make('end_date')
                    ->label('Batas Waktu')
                    ->date('d M Y')
                    ->sortable(),
            ])
            ->filters([
                SelectFilter::make('status')
                    ->label('Status')
                    ->options(ContractStatus::class),
                SelectFilter::make('contract_type')
                    ->label('Bentuk')
                    ->options(ContractType::class),
                TrashedFilter::make(),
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
