<?php

namespace App\Filament\Resources\ProgressInspections;

use App\Filament\Resources\ProgressInspections\Pages\ListProgressInspections;
use App\Filament\Resources\ProgressInspections\Schemas\ProgressInspectionForm;
use App\Filament\Resources\ProgressInspections\Tables\ProgressInspectionsTable;
use App\Models\ProgressInspection;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use UnitEnum;

class ProgressInspectionResource extends Resource
{
    protected static ?string $model = ProgressInspection::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedDocumentMagnifyingGlass;

    protected static UnitEnum|string|null $navigationGroup = 'Kontrak & Termin';

    protected static ?string $navigationLabel = 'Pemeriksaan Kemajuan (BAPK)';

    protected static ?string $modelLabel = 'Pemeriksaan BAPK';

    protected static ?string $pluralModelLabel = 'Pemeriksaan BAPK';

    protected static ?int $navigationSort = 3;

    public static function form(Schema $schema): Schema
    {
        return ProgressInspectionForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return ProgressInspectionsTable::configure($table);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListProgressInspections::route('/'),
        ];
    }
}
