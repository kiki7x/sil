<?php

namespace App\Filament\Resources\VendorOffers;

use App\Filament\Resources\VendorOffers\Pages\ListVendorOffers;
use App\Filament\Resources\VendorOffers\Schemas\VendorOfferForm;
use App\Filament\Resources\VendorOffers\Tables\VendorOffersTable;
use App\Models\VendorOffer;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use UnitEnum;

class VendorOfferResource extends Resource
{
    protected static ?string $model = VendorOffer::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedDocumentCurrencyBangladeshi;

    protected static UnitEnum|string|null $navigationGroup = 'Pengadaan';

    protected static ?string $navigationLabel = 'Penawaran Penyedia';

    protected static ?string $modelLabel = 'Penawaran Penyedia';

    protected static ?string $pluralModelLabel = 'Penawaran Penyedia';

    protected static ?int $navigationSort = 4;

    public static function form(Schema $schema): Schema
    {
        return VendorOfferForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return VendorOffersTable::configure($table);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListVendorOffers::route('/'),
        ];
    }
}
