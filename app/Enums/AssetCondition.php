<?php

namespace App\Enums;

use Filament\Support\Contracts\HasColor;
use Filament\Support\Contracts\HasLabel;

enum AssetCondition: string implements HasLabel, HasColor
{
    case Good = 'good';
    case Fair = 'fair';
    case Poor = 'poor';

    public function getLabel(): ?string
    {
        return match ($this) {
            self::Good => 'Baik (B)',
            self::Fair => 'Kurang Baik (KB)',
            self::Poor => 'Rusak Berat (RB)',
        };
    }

    public function getColor(): string|array|null
    {
        return match ($this) {
            self::Good => 'success',
            self::Fair => 'warning',
            self::Poor => 'danger',
        };
    }
}
