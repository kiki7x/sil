<?php

namespace App\Filament\Resources\Contracts\RelationManagers;

use App\Enums\TermStatus;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\CreateAction;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class TermsRelationManager extends RelationManager
{
    protected static string $relationship = 'terms';

    protected static ?string $title = 'Skema Termin Pembayaran';

    protected static ?string $modelLabel = 'Termin Pembayaran';

    protected static ?string $pluralModelLabel = 'Termin Pembayaran';

    public function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                Grid::make(2)->schema([
                    TextInput::make('term_number')
                        ->label('Nomor Urut Termin')
                        ->numeric()
                        ->default(fn () => $this->getOwnerRecord()->terms()->count() + 1)
                        ->required(),
                    TextInput::make('term_name')
                        ->label('Nama / Keterangan Termin')
                        ->placeholder('Contoh: Uang Muka 30%, Termin I (50%), Pelunasan 100%')
                        ->required()
                        ->maxLength(255),
                ]),
                Grid::make(3)->schema([
                    TextInput::make('percentage')
                        ->label('Bobot Persentase (%)')
                        ->numeric()
                        ->suffix('%')
                        ->required()
                        ->live()
                        ->afterStateUpdated(function ($state, $set) {
                            $contractAmount = $this->getOwnerRecord()->contract_amount ?? 0;
                            if ($state && $contractAmount > 0) {
                                $amount = ($state / 100) * $contractAmount;
                                $set('amount', round($amount, 2));
                            }
                        }),
                    TextInput::make('amount')
                        ->label('Nilai Termin (Rp)')
                        ->numeric()
                        ->prefix('Rp')
                        ->required(),
                    DatePicker::make('due_date')
                        ->label('Perkiraan Jatuh Tempo')
                        ->nullable(),
                ]),
                Select::make('status')
                    ->label('Status Termin')
                    ->options(TermStatus::class)
                    ->default(TermStatus::Pending)
                    ->required(),
            ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->recordTitleAttribute('term_name')
            ->columns([
                TextColumn::make('term_number')
                    ->label('Termin Ke')
                    ->alignCenter()
                    ->badge()
                    ->color('gray')
                    ->sortable(),
                TextColumn::make('term_name')
                    ->label('Keterangan Tahapan')
                    ->searchable()
                    ->weight('bold'),
                TextColumn::make('percentage')
                    ->label('Persentase')
                    ->suffix('%')
                    ->alignEnd()
                    ->sortable(),
                TextColumn::make('amount')
                    ->label('Nilai Pembayaran')
                    ->money('IDR', locale: 'id')
                    ->alignEnd()
                    ->sortable(),
                TextColumn::make('due_date')
                    ->label('Jatuh Tempo')
                    ->date('d M Y')
                    ->placeholder('-'),
                TextColumn::make('status')
                    ->label('Status')
                    ->badge()
                    ->sortable(),
            ])
            ->headerActions([
                CreateAction::make(),
            ])
            ->recordActions([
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
