<?php

namespace App\Filament\Resources\Negotiations;

use App\Filament\Resources\Negotiations\Pages\ListNegotiations;
use App\Filament\Resources\Negotiations\Schemas\NegotiationForm;
use App\Filament\Resources\Negotiations\Tables\NegotiationsTable;
use App\Models\Negotiation;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use UnitEnum;

class NegotiationResource extends Resource
{
    protected static ?string $model = Negotiation::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedScale;

    protected static UnitEnum|string|null $navigationGroup = 'Pengadaan';

    protected static ?string $navigationLabel = 'Negosiasi Harga';

    protected static ?string $modelLabel = 'Negosiasi Harga';

    protected static ?string $pluralModelLabel = 'Negosiasi Harga';

    protected static ?int $navigationSort = 5;

    public static function form(Schema $schema): Schema
    {
        return NegotiationForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return NegotiationsTable::configure($table);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListNegotiations::route('/'),
        ];
    }
}
