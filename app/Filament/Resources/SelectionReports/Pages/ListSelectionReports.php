<?php

namespace App\Filament\Resources\SelectionReports\Pages;

use App\Filament\Resources\SelectionReports\SelectionReportResource;
use App\Services\NumberingService;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;
use Illuminate\Support\Facades\Auth;

class ListSelectionReports extends ListRecords
{
    protected static string $resource = SelectionReportResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make()
                ->mutateFormDataUsing(function (array $data): array {
                    $data['issued_by'] = Auth::id() ?? 1;
                    if (empty($data['bahp_number'])) {
                        $data['bahp_number'] = NumberingService::generate('bahp');
                    }
                    return $data;
                }),
        ];
    }
}
