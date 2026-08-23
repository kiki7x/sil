<?php

namespace App\Filament\Resources\AssetRegistrations;

use App\Filament\Resources\AssetRegistrations\Pages\ListAssetRegistrations;
use App\Filament\Resources\AssetRegistrations\Schemas\AssetRegistrationForm;
use App\Filament\Resources\AssetRegistrations\Tables\AssetRegistrationsTable;
use App\Models\AssetRegistration;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use UnitEnum;

class AssetRegistrationResource extends Resource
{
    protected static ?string $model = AssetRegistration::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedArchiveBox;

    protected static UnitEnum|string|null $navigationGroup = 'Serah Terima & BMN';

    protected static ?string $navigationLabel = 'Pencatatan NUP BMN';

    protected static ?string $modelLabel = 'Aset BMN';

    protected static ?string $pluralModelLabel = 'Aset BMN';

    protected static ?int $navigationSort = 2;

    public static function form(Schema $schema): Schema
    {
        return AssetRegistrationForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return AssetRegistrationsTable::configure($table);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListAssetRegistrations::route('/'),
        ];
    }
}
