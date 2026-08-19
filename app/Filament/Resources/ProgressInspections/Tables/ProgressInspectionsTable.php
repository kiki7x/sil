<?php

namespace App\Filament\Resources\ProgressInspections\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class ProgressInspectionsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('progress_claim_id')
                    ->numeric()
                    ->sortable(),
                TextColumn::make('contract_term_id')
                    ->numeric()
                    ->sortable(),
                TextColumn::make('bapk_number')
                    ->searchable(),
                TextColumn::make('inspection_date')
                    ->date()
                    ->sortable(),
                TextColumn::make('result')
                    ->badge()
                    ->searchable(),
                TextColumn::make('bapk_file')
                    ->searchable(),
                TextColumn::make('inspected_by')
                    ->numeric()
                    ->sortable(),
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
