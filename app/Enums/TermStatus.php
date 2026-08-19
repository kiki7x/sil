<?php

namespace App\Enums;

use Filament\Support\Contracts\HasColor;
use Filament\Support\Contracts\HasLabel;

enum TermStatus: string implements HasLabel, HasColor
{
    case Pending = 'pending';
    case Claimed = 'claimed';
    case Inspected = 'inspected';
    case Disbursed = 'disbursed';

    public function getLabel(): ?string
    {
        return match ($this) {
            self::Pending => 'Menunggu Pengajuan',
            self::Claimed => 'Diajukan Vendor',
            self::Inspected => 'Inspeksi BAPK Lolos',
            self::Disbursed => 'Dana Dicairkan (SP2D)',
        };
    }

    public function getColor(): string|array|null
    {
        return match ($this) {
            self::Pending => 'gray',
            self::Claimed => 'info',
            self::Inspected => 'warning',
            self::Disbursed => 'success',
        };
    }
}
