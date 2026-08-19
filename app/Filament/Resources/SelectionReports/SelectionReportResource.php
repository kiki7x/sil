<?php

namespace App\Filament\Resources\SelectionReports;

use App\Filament\Resources\SelectionReports\Pages\ListSelectionReports;
use App\Filament\Resources\SelectionReports\Schemas\SelectionReportForm;
use App\Filament\Resources\SelectionReports\Tables\SelectionReportsTable;
use App\Models\SelectionReport;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use UnitEnum;

class SelectionReportResource extends Resource
{
    protected static ?string $model = SelectionReport::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedDocumentCheck;

    protected static UnitEnum|string|null $navigationGroup = 'Pengadaan';

    protected static ?string $navigationLabel = 'Hasil Pemilihan (BAHP)';

    protected static ?string $modelLabel = 'Hasil Pemilihan (BAHP)';

    protected static ?string $pluralModelLabel = 'Hasil Pemilihan (BAHP)';

    protected static ?int $navigationSort = 6;

    public static function form(Schema $schema): Schema
    {
        return SelectionReportForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return SelectionReportsTable::configure($table);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListSelectionReports::route('/'),
        ];
    }
}
