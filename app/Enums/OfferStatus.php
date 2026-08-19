<?php

namespace App\Enums;

use Filament\Support\Contracts\HasColor;
use Filament\Support\Contracts\HasLabel;

enum OfferStatus: string implements HasLabel, HasColor
{
    case Submitted = 'submitted';
    case Evaluated = 'evaluated';
    case Negotiated = 'negotiated';
    case Rejected = 'rejected';

    public function getLabel(): ?string
    {
        return match ($this) {
            self::Submitted => 'Diajukan',
            self::Evaluated => 'Dievaluasi',
            self::Negotiated => 'Dinegosiasi',
            self::Rejected => 'Ditolak',
        };
    }

    public function getColor(): string|array|null
    {
        return match ($this) {
            self::Submitted => 'info',
            self::Evaluated => 'warning',
            self::Negotiated => 'primary',
            self::Rejected => 'danger',
        };
    }
}
