<?php

namespace App\Enums;

use Filament\Support\Contracts\HasColor;
use Filament\Support\Contracts\HasLabel;

enum ContractStatus: string implements HasLabel, HasColor
{
    case Active = 'active';
    case Completed = 'completed';
    case Terminated = 'terminated';

    public function getLabel(): ?string
    {
        return match ($this) {
            self::Active => 'Aktif',
            self::Completed => 'Selesai (BAST)',
            self::Terminated => 'Diputus / Batal',
        };
    }

    public function getColor(): string|array|null
    {
        return match ($this) {
            self::Active => 'primary',
            self::Completed => 'success',
            self::Terminated => 'danger',
        };
    }
}
