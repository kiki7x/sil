<?php

namespace App\Filament\Resources\Disbursements;

use App\Filament\Resources\Disbursements\Pages\ListDisbursements;
use App\Filament\Resources\Disbursements\Schemas\DisbursementForm;
use App\Filament\Resources\Disbursements\Tables\DisbursementsTable;
use App\Models\Disbursement;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use UnitEnum;

class DisbursementResource extends Resource
{
    protected static ?string $model = Disbursement::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedBanknotes;

    protected static UnitEnum|string|null $navigationGroup = 'Kontrak & Termin';

    protected static ?string $navigationLabel = 'Pencairan Dana (SP2D)';

    protected static ?string $modelLabel = 'Pencairan Dana (SP2D)';

    protected static ?string $pluralModelLabel = 'Pencairan Dana (SP2D)';

    protected static ?int $navigationSort = 4;

    public static function form(Schema $schema): Schema
    {
        return DisbursementForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return DisbursementsTable::configure($table);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListDisbursements::route('/'),
        ];
    }
}
