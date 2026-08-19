<?php

namespace App\Enums;

use Filament\Support\Contracts\HasColor;
use Filament\Support\Contracts\HasLabel;

enum ContractType: string implements HasLabel, HasColor
{
    case Spk = 'spk';
    case Contract = 'contract';

    public function getLabel(): ?string
    {
        return match ($this) {
            self::Spk => 'Surat Perintah Kerja (SPK)',
            self::Contract => 'Surat Perjanjian / Kontrak',
        };
    }

    public function getColor(): string|array|null
    {
        return match ($this) {
            self::Spk => 'info',
            self::Contract => 'primary',
        };
    }
}
