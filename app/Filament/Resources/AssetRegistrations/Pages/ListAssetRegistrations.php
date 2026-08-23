<?php

namespace App\Filament\Resources\AssetRegistrations\Pages;

use App\Filament\Resources\AssetRegistrations\AssetRegistrationResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;
use Illuminate\Support\Facades\Auth;

class ListAssetRegistrations extends ListRecords
{
    protected static string $resource = AssetRegistrationResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make()
                ->mutateFormDataUsing(function (array $data): array {
                    $data['registered_by'] = Auth::id() ?? 1;
                    return $data;
                }),
        ];
    }
}
