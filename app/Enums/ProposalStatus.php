<?php

namespace App\Enums;

use Filament\Support\Contracts\HasColor;
use Filament\Support\Contracts\HasLabel;

enum ProposalStatus: string implements HasLabel, HasColor
{
    case Draft = 'draft';
    case Submitted = 'submitted';
    case AssetReviewed = 'asset_reviewed';
    case KpaApproved = 'kpa_approved';
    case PpkApproved = 'ppk_approved';
    case Rejected = 'rejected';

    public function getLabel(): ?string
    {
        return match ($this) {
            self::Draft => 'Draft',
            self::Submitted => 'Diajukan',
            self::AssetReviewed => 'Telaah Aset Selesai',
            self::KpaApproved => 'Disetujui KPA',
            self::PpkApproved => 'Disetujui PPK',
            self::Rejected => 'Ditolak',
        };
    }

    public function getColor(): string|array|null
    {
        return match ($this) {
            self::Draft => 'gray',
            self::Submitted => 'info',
            self::AssetReviewed => 'warning',
            self::KpaApproved => 'primary',
            self::PpkApproved => 'success',
            self::Rejected => 'danger',
        };
    }
}
