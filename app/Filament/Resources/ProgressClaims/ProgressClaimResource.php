<?php

namespace App\Filament\Resources\ProgressClaims;

use App\Filament\Resources\ProgressClaims\Pages\ListProgressClaims;
use App\Filament\Resources\ProgressClaims\Schemas\ProgressClaimForm;
use App\Filament\Resources\ProgressClaims\Tables\ProgressClaimsTable;
use App\Models\ProgressClaim;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use UnitEnum;

class ProgressClaimResource extends Resource
{
    protected static ?string $model = ProgressClaim::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedClipboardDocumentList;

    protected static UnitEnum|string|null $navigationGroup = 'Kontrak & Termin';

    protected static ?string $navigationLabel = 'Klaim Progres Vendor';

    protected static ?string $modelLabel = 'Klaim Progres';

    protected static ?string $pluralModelLabel = 'Klaim Progres';

    protected static ?int $navigationSort = 2;

    public static function form(Schema $schema): Schema
    {
        return ProgressClaimForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return ProgressClaimsTable::configure($table);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListProgressClaims::route('/'),
        ];
    }
}
