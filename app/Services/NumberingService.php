<?php

namespace App\Services;

use App\Models\Contract;
use App\Models\Disbursement;
use App\Models\Handover;
use App\Models\ProcurementPackage;
use App\Models\ProcurementProposal;
use App\Models\ProgressInspection;
use App\Models\SelectionReport;
use App\Models\VendorInvitation;
use Carbon\Carbon;

class NumberingService
{
    public static function generate(string $type): string
    {
        $now = Carbon::now();
        $year = $now->format('Y');
        $month = $now->format('m');

        $prefix = match ($type) {
            'proposal' => 'PROP',
            'package' => 'PKT',
            'invitation' => 'UND',
            'bahp' => 'BAHP',
            'contract' => 'SPK',
            'bapk' => 'BAPK',
            'sp2d' => 'SP2D',
            'bast' => 'BAST',
            default => 'DOC',
        };

        $modelClass = match ($type) {
            'proposal' => ProcurementProposal::class,
            'package' => ProcurementPackage::class,
            'invitation' => VendorInvitation::class,
            'bahp' => SelectionReport::class,
            'contract' => Contract::class,
            'bapk' => ProgressInspection::class,
            'sp2d' => Disbursement::class,
            'bast' => Handover::class,
            default => null,
        };

        $count = 1;
        if ($modelClass) {
            $count = $modelClass::whereYear('created_at', $year)
                ->whereMonth('created_at', $month)
                ->count() + 1;
        }

        $sequence = str_pad((string) $count, 3, '0', STR_PAD_LEFT);

        return "{$prefix}/{$year}/{$month}/{$sequence}";
    }
}
