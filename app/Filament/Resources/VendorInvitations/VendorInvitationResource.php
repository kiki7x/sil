<?php

namespace App\Filament\Resources\VendorInvitations;

use App\Filament\Resources\VendorInvitations\Pages\ListVendorInvitations;
use App\Filament\Resources\VendorInvitations\Schemas\VendorInvitationForm;
use App\Filament\Resources\VendorInvitations\Tables\VendorInvitationsTable;
use App\Models\VendorInvitation;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use UnitEnum;

class VendorInvitationResource extends Resource
{
    protected static ?string $model = VendorInvitation::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedEnvelope;

    protected static UnitEnum|string|null $navigationGroup = 'Pengadaan';

    protected static ?string $navigationLabel = 'Undangan Pengadaan';

    protected static ?string $modelLabel = 'Undangan Pengadaan';

    protected static ?string $pluralModelLabel = 'Undangan Pengadaan';

    protected static ?int $navigationSort = 3;

    public static function form(Schema $schema): Schema
    {
        return VendorInvitationForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return VendorInvitationsTable::configure($table);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListVendorInvitations::route('/'),
        ];
    }
}
