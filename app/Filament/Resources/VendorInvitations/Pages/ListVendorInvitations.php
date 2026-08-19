<?php

namespace App\Filament\Resources\VendorInvitations\Pages;

use App\Filament\Resources\VendorInvitations\VendorInvitationResource;
use App\Services\NumberingService;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;
use Illuminate\Support\Facades\Auth;

class ListVendorInvitations extends ListRecords
{
    protected static string $resource = VendorInvitationResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make()
                ->mutateFormDataUsing(function (array $data): array {
                    $data['invited_by'] = Auth::id() ?? 1;
                    if (empty($data['invitation_number'])) {
                        $data['invitation_number'] = NumberingService::generate('invitation');
                    }
                    return $data;
                }),
        ];
    }
}
