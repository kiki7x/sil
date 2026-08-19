<?php

namespace App\Filament\Resources\ProgressInspections\Pages;

use App\Filament\Resources\ProgressInspections\ProgressInspectionResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListProgressInspections extends ListRecords
{
    protected static string $resource = ProgressInspectionResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
