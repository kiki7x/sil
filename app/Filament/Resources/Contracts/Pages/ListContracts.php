<?php

namespace App\Filament\Resources\Contracts\Pages;

use App\Filament\Resources\Contracts\ContractResource;
use App\Services\NumberingService;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;
use Illuminate\Support\Facades\Auth;

class ListContracts extends ListRecords
{
    protected static string $resource = ContractResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make()
                ->mutateFormDataUsing(function (array $data): array {
                    $data['signed_by'] = Auth::id() ?? 1;
                    if (empty($data['contract_number'])) {
                        $data['contract_number'] = NumberingService::generate('contract');
                    }
                    return $data;
                }),
        ];
    }
}
