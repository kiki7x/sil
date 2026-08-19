<?php

namespace App\Enums;

use Filament\Support\Contracts\HasColor;
use Filament\Support\Contracts\HasLabel;

enum NotificationType: string implements HasLabel, HasColor
{
    case InApp = 'in_app';
    case Whatsapp = 'whatsapp';
    case Both = 'both';

    public function getLabel(): ?string
    {
        return match ($this) {
            self::InApp => 'In-App',
            self::Whatsapp => 'WhatsApp',
            self::Both => 'In-App & WhatsApp',
        };
    }

    public function getColor(): string|array|null
    {
        return match ($this) {
            self::InApp => 'info',
            self::Whatsapp => 'success',
            self::Both => 'primary',
        };
    }
}
