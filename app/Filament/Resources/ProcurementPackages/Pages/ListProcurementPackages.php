<?php

namespace App\Filament\Resources\ProcurementPackages\Pages;

use App\Filament\Resources\ProcurementPackages\ProcurementPackageResource;
use App\Services\NumberingService;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;
use Illuminate\Support\Facades\Auth;

class ListProcurementPackages extends ListRecords
{
    protected static string $resource = ProcurementPackageResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make()
                ->mutateFormDataUsing(function (array $data): array {
                    if (empty($data['package_number'])) {
                        $data['package_number'] = NumberingService::generate('package');
                    }
                    return $data;
                }),
        ];
    }
}
