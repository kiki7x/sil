<?php

namespace App\Enums;

use Filament\Support\Contracts\HasColor;
use Filament\Support\Contracts\HasLabel;

enum ClaimStatus: string implements HasLabel, HasColor
{
    case Submitted = 'submitted';
    case UnderReview = 'under_review';
    case Approved = 'approved';
    case RevisionNeeded = 'revision_needed';

    public function getLabel(): ?string
    {
        return match ($this) {
            self::Submitted => 'Diajukan',
            self::UnderReview => 'Sedang Direview PPK',
            self::Approved => 'Disetujui',
            self::RevisionNeeded => 'Perlu Revisi',
        };
    }

    public function getColor(): string|array|null
    {
        return match ($this) {
            self::Submitted => 'info',
            self::UnderReview => 'warning',
            self::Approved => 'success',
            self::RevisionNeeded => 'danger',
        };
    }
}
