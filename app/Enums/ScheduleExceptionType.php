<?php

declare(strict_types=1);

namespace App\Enums;

enum ScheduleExceptionType: string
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
}
