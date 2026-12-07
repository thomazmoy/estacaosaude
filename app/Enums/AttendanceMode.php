<?php

declare(strict_types=1);

namespace App\Enums;

use Filament\Support\Contracts\HasColor;
use Filament\Support\Contracts\HasLabel;

enum AttendanceMode: string implements HasColor, HasLabel
{
    case Both = 'both';
    case Particular = 'particular';
    case Convenio = 'convenio';

    public function label(): string
    {
        return match ($this) {
            self::Both => 'Ambos (Particular e Convênio)',
            self::Particular => 'Somente Particular',
            self::Convenio => 'Somente Convênio',
        };
    }

    public function getLabel(): string
    {
        return $this->label();
    }

    public function getColor(): string
    {
        return match ($this) {
            self::Both => 'success',
            self::Particular => 'info',
            self::Convenio => 'warning',
        };
    }
}
