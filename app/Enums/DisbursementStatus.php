<?php

namespace App\Enums;

use Filament\Support\Contracts\HasColor;
use Filament\Support\Contracts\HasLabel;

enum DisbursementStatus: string implements HasLabel, HasColor
{
    case Pending = 'pending';
    case SpjVerified = 'spj_verified';
    case Disbursed = 'disbursed';

    public function getLabel(): ?string
    {
        return match ($this) {
            self::Pending => 'Menunggu Verifikasi SPJ',
            self::SpjVerified => 'SPJ Terverifikasi',
            self::Disbursed => 'Dana Telah Dicairkan (SP2D)',
        };
    }

    public function getColor(): string|array|null
    {
        return match ($this) {
            self::Pending => 'warning',
            self::SpjVerified => 'info',
            self::Disbursed => 'success',
        };
    }
}
