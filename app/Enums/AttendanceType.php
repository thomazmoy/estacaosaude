<?php

declare(strict_types=1);

namespace App\Enums;

use Filament\Support\Contracts\HasColor;
use Filament\Support\Contracts\HasLabel;

enum AttendanceType: string implements HasColor, HasLabel
{
    case Continuous = 'continuous';
    case Duration = 'duration';

    public function label(): string
    {
        return match ($this) {
            self::Continuous => 'Contínuo',
            self::Duration => 'Por Duração',
        };
    }

    public function getLabel(): string
    {
        return $this->label();
    }

    public function getColor(): string
    {
        return match ($this) {
            self::Continuous => 'info',
            self::Duration => 'primary',
        };
    }
}
