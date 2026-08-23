<?php

namespace App\Filament\Resources\ProgressInspections\Pages;

use App\Enums\InspectionResult;
use App\Enums\TermStatus;
use App\Filament\Resources\ProgressInspections\ProgressInspectionResource;
use App\Models\ContractTerm;
use App\Services\NumberingService;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;
use Illuminate\Support\Facades\Auth;

class ListProgressInspections extends ListRecords
{
    protected static string $resource = ProgressInspectionResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make()
                ->mutateFormDataUsing(function (array $data): array {
                    $data['inspected_by'] = Auth::id() ?? 1;
                    if (empty($data['bapk_number'])) {
                        $data['bapk_number'] = NumberingService::generate('bapk');
                    }
                    return $data;
                })
                ->after(function ($record) {
                    if ($record->result === InspectionResult::Passed) {
                        $record->term?->update(['status' => TermStatus::Inspected]);
                    }
                }),
        ];
    }
}
