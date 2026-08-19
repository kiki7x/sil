<?php

namespace App\Enums;

use Filament\Support\Contracts\HasColor;
use Filament\Support\Contracts\HasLabel;

enum ProcurementMethod: string implements HasLabel, HasColor
{
    case DirectAppointment = 'direct_appointment';
    case MiniCompetition = 'mini_competition';

    public function getLabel(): ?string
    {
        return match ($this) {
            self::DirectAppointment => 'Penunjukan Langsung (PL)',
            self::MiniCompetition => 'Mini Kompetisi',
        };
    }

    public function getColor(): string|array|null
    {
        return match ($this) {
            self::DirectAppointment => 'info',
            self::MiniCompetition => 'warning',
        };
    }
}
