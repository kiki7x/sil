<?php

namespace App\Enums;

use Filament\Support\Contracts\HasColor;
use Filament\Support\Contracts\HasLabel;

enum PackageStatus: string implements HasLabel, HasColor
{
    case Draft = 'draft';
    case Published = 'published';
    case InProcess = 'in_process';
    case Completed = 'completed';

    public function getLabel(): ?string
    {
        return match ($this) {
            self::Draft => 'Draft',
            self::Published => 'Diterbitkan',
            self::InProcess => 'Dalam Proses',
            self::Completed => 'Selesai',
        };
    }

    public function getColor(): string|array|null
    {
        return match ($this) {
            self::Draft => 'gray',
            self::Published => 'info',
            self::InProcess => 'warning',
            self::Completed => 'success',
        };
    }
}
