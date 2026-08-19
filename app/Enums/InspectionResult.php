<?php

namespace App\Enums;

use Filament\Support\Contracts\HasColor;
use Filament\Support\Contracts\HasLabel;

enum InspectionResult: string implements HasLabel, HasColor
{
    case Passed = 'passed';
    case Failed = 'failed';

    public function getLabel(): ?string
    {
        return match ($this) {
            self::Passed => 'Lolos (Sesuai Spesifikasi)',
            self::Failed => 'Tidak Lolos (Perbaikan)',
        };
    }

    public function getColor(): string|array|null
    {
        return match ($this) {
            self::Passed => 'success',
            self::Failed => 'danger',
        };
    }
}
