<?php

declare(strict_types=1);

namespace App\Enums;

use Filament\Support\Contracts\HasColor;
use Filament\Support\Contracts\HasLabel;

enum ScheduleExceptionType: string implements HasColor, HasLabel
{
    case Block = 'block';
    case Extra = 'extra';

    public function label(): string
    {
        return match ($this) {
            self::Block => 'Bloqueio / Ausência',
            self::Extra => 'Horário Extra',
        };
    }

    public function getLabel(): string
    {
        return $this->label();
    }

    public function getColor(): string
    {
        return match ($this) {
            self::Block => 'danger',
            self::Extra => 'success',
        };
    }
}
