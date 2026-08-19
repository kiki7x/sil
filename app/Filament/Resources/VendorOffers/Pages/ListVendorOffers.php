<?php

namespace App\Filament\Resources\VendorOffers\Pages;

use App\Filament\Resources\VendorOffers\VendorOfferResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListVendorOffers extends ListRecords
{
    protected static string $resource = VendorOfferResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make()
                ->mutateFormDataUsing(function (array $data): array {
                    $data['submitted_at'] = now();
                    return $data;
                }),
        ];
    }
}
