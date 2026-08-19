<?php

namespace App\Filament\Resources\ProgressClaims\Pages;

use App\Filament\Resources\ProgressClaims\ProgressClaimResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListProgressClaims extends ListRecords
{
    protected static string $resource = ProgressClaimResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
