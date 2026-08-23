<?php

namespace App\Filament\Widgets;

use App\Enums\ProcurementMethod;
use App\Models\ProcurementPackage;
use Filament\Widgets\ChartWidget;

class ProcurementMethodChartWidget extends ChartWidget
{
    protected ?string $heading = 'Distribusi Metode Pemilihan Pengadaan';

    protected static ?int $sort = 3;

    protected function getData(): array
    {
        $plCount = ProcurementPackage::where('procurement_method', ProcurementMethod::DirectAppointment)->count();
        $mkCount = ProcurementPackage::where('procurement_method', ProcurementMethod::MiniCompetition)->count();

        return [
            'datasets' => [
                [
                    'label' => 'Jumlah Paket',
                    'data' => [$plCount, $mkCount],
                    'backgroundColor' => [
                        '#0284c7',
                        '#f59e0b',
                    ],
                ],
            ],
            'labels' => ['Penunjukan Langsung (PL)', 'Mini Kompetisi'],
        ];
    }

    protected function getType(): string
    {
        return 'doughnut';
    }
}
