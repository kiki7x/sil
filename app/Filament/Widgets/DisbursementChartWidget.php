<?php

namespace App\Filament\Widgets;

use App\Enums\DisbursementStatus;
use App\Models\Disbursement;
use Filament\Widgets\ChartWidget;
use Illuminate\Support\Carbon;

class DisbursementChartWidget extends ChartWidget
{
    protected ?string $heading = 'Realisasi Pencairan Dana per Bulan (Tahun Berjalan)';

    protected static ?int $sort = 2;

    protected function getData(): array
    {
        $year = Carbon::now()->year;

        $monthlyData = Disbursement::where('status', DisbursementStatus::Disbursed)
            ->whereYear('disbursement_date', $year)
            ->get()
            ->groupBy(function ($d) {
                return Carbon::parse($d->disbursement_date)->format('n');
            });

        $months = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];
        $values = [];

        for ($m = 1; $m <= 12; $m++) {
            $values[] = isset($monthlyData[$m]) ? $monthlyData[$m]->sum('amount') : 0;
        }

        return [
            'datasets' => [
                [
                    'label' => 'Total Pencairan SP2D (Rp)',
                    'data' => $values,
                    'backgroundColor' => 'rgba(16, 185, 129, 0.2)',
                    'borderColor' => '#10b981',
                    'fill' => true,
                ],
            ],
            'labels' => $months,
        ];
    }

    protected function getType(): string
    {
        return 'line';
    }
}
