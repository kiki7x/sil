<?php

namespace App\Filament\Resources\ProcurementProposals\Pages;

use App\Filament\Resources\ProcurementProposals\ProcurementProposalResource;
use App\Services\NumberingService;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;
use Illuminate\Support\Facades\Auth;

class ListProcurementProposals extends ListRecords
{
    protected static string $resource = ProcurementProposalResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make()
                ->mutateFormDataUsing(function (array $data): array {
                    $data['proposed_by'] = Auth::id() ?? 1;
                    if (empty($data['proposal_number'])) {
                        $data['proposal_number'] = NumberingService::generate('proposal');
                    }
                    return $data;
                }),
        ];
    }
}
