<?php

namespace App\Filament\Resources\Handovers\Pages;

use App\Enums\ContractStatus;
use App\Filament\Resources\Handovers\HandoverResource;
use App\Services\NumberingService;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;
use Illuminate\Support\Facades\Auth;

class ListHandovers extends ListRecords
{
    protected static string $resource = HandoverResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make()
                ->mutateFormDataUsing(function (array $data): array {
                    $data['approved_by'] = Auth::id() ?? 1;
                    if (empty($data['bast_number'])) {
                        $data['bast_number'] = NumberingService::generate('bast');
                    }
                    return $data;
                })
                ->after(function ($record) {
                    $record->contract?->update(['status' => ContractStatus::Completed]);
                }),
        ];
    }
}
