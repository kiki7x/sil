<?php

namespace App\Enums;

use Filament\Support\Contracts\HasColor;
use Filament\Support\Contracts\HasLabel;

enum NegotiationStatus: string implements HasLabel, HasColor
{
    case InProgress = 'in_progress';
    case Agreed = 'agreed';
    case Failed = 'failed';

    public function getLabel(): ?string
    {
        return match ($this) {
            self::InProgress => 'Sedang Negosiasi',
            self::Agreed => 'Sepakat',
            self::Failed => 'Gagal / Tidak Sepakat',
        };
    }

    public function getColor(): string|array|null
    {
        return match ($this) {
            self::InProgress => 'warning',
            self::Agreed => 'success',
            self::Failed => 'danger',
        };
    }
}
