<?php

namespace App\Filament\Resources\ProcurementPackages;

use App\Filament\Resources\ProcurementPackages\Pages\ListProcurementPackages;
use App\Filament\Resources\ProcurementPackages\Schemas\ProcurementPackageForm;
use App\Filament\Resources\ProcurementPackages\Tables\ProcurementPackagesTable;
use App\Models\ProcurementPackage;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use UnitEnum;

class ProcurementPackageResource extends Resource
{
    protected static ?string $model = ProcurementPackage::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedBriefcase;

    protected static UnitEnum|string|null $navigationGroup = 'Pengadaan';

    protected static ?string $navigationLabel = 'Paket Pengadaan';

    protected static ?string $modelLabel = 'Paket Pengadaan';

    protected static ?string $pluralModelLabel = 'Paket Pengadaan';

    protected static ?int $navigationSort = 2;

    public static function form(Schema $schema): Schema
    {
        return ProcurementPackageForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return ProcurementPackagesTable::configure($table);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListProcurementPackages::route('/'),
        ];
    }

    public static function getRecordRouteBindingEloquentQuery(): Builder
    {
        return parent::getRecordRouteBindingEloquentQuery()
            ->withoutGlobalScopes([
                SoftDeletingScope::class,
            ]);
    }
}
