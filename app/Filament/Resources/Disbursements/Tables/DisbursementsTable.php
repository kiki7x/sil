<?php

namespace App\Filament\Resources\Disbursements\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class DisbursementsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('progressInspection.id')
                    ->searchable(),
                TextColumn::make('contract_term_id')
                    ->numeric()
                    ->sortable(),
                TextColumn::make('contract.id')
                    ->searchable(),
                TextColumn::make('sp2d_number')
                    ->searchable(),
                TextColumn::make('amount')
                    ->numeric()
                    ->sortable(),
                TextColumn::make('disbursement_date')
                    ->date()
                    ->sortable(),
                IconColumn::make('spj_verified')
                    ->boolean(),
                TextColumn::make('spj_verified_by')
                    ->numeric()
                    ->sortable(),
                TextColumn::make('spj_verified_at')
                    ->dateTime()
                    ->sortable(),
                TextColumn::make('sp2d_file')
                    ->searchable(),
                TextColumn::make('status')
                    ->badge()
                    ->searchable(),
                TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('updated_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                //
            ])
            ->recordActions([
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
