<?php

namespace App\Filament\Widgets;

use App\Enums\ContractStatus;
use App\Enums\DisbursementStatus;
use App\Enums\PackageStatus;
use App\Enums\VendorVerificationStatus;
use App\Models\Contract;
use App\Models\Disbursement;
use App\Models\ProcurementPackage;
use App\Models\ProcurementProposal;
use App\Models\Vendor;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class StatsOverviewWidget extends BaseWidget
{
    protected static ?int $sort = 1;

    protected function getStats(): array
    {
        $totalProposals = ProcurementProposal::count();
        $activePackages = ProcurementPackage::whereIn('status', [PackageStatus::Published, PackageStatus::InProcess])->count();
        $activeContracts = Contract::where('status', ContractStatus::Active)->count();
        $totalDisbursed = Disbursement::where('status', DisbursementStatus::Disbursed)->sum('amount');
        $pendingVendors = Vendor::where('verification_status', VendorVerificationStatus::Pending)->count();

        return [
            Stat::make('Total Usulan Pengadaan', $totalProposals)
                ->description('Semua usulan masuk')
                ->descriptionIcon('heroicon-m-document-text')
                ->color('info'),
            Stat::make('Paket Pengadaan Berjalan', $activePackages)
                ->description('Tahap pemilihan & negosiasi')
                ->descriptionIcon('heroicon-m-briefcase')
                ->color('warning'),
            Stat::make('Kontrak / SPK Aktif', $activeContracts)
                ->description('Pekerjaan sedang berlangsung')
                ->descriptionIcon('heroicon-m-document-duplicate')
                ->color('primary'),
            Stat::make('Total Dana Dicairkan', 'Rp ' . number_format($totalDisbursed, 0, ',', '.'))
                ->description('Pencairan SP2D terlaksana')
                ->descriptionIcon('heroicon-m-banknotes')
                ->color('success'),
            Stat::make('Vendor Menunggu Verifikasi', $pendingVendors)
                ->description('Pendaftaran vendor baru')
                ->descriptionIcon('heroicon-m-building-storefront')
                ->color($pendingVendors > 0 ? 'danger' : 'gray'),
        ];
    }
}
