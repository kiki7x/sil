<?php

namespace App\Filament\Resources\ProcurementProposals;

use App\Filament\Resources\ProcurementProposals\Pages\ListProcurementProposals;
use App\Filament\Resources\ProcurementProposals\Schemas\ProcurementProposalForm;
use App\Filament\Resources\ProcurementProposals\Tables\ProcurementProposalsTable;
use App\Models\ProcurementProposal;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

use UnitEnum;

class ProcurementProposalResource extends Resource
{
    protected static ?string $model = ProcurementProposal::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedDocumentText;

    protected static UnitEnum|string|null $navigationGroup = 'Perencanaan & Usulan';

    protected static ?string $navigationLabel = 'Usulan Pengadaan';

    protected static ?string $modelLabel = 'Usulan Pengadaan';

    protected static ?string $pluralModelLabel = 'Usulan Pengadaan';

    protected static ?int $navigationSort = 1;

    public static function form(Schema $schema): Schema
    {
        return ProcurementProposalForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return ProcurementProposalsTable::configure($table);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListProcurementProposals::route('/'),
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
