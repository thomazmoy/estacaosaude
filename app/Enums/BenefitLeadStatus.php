<?php

declare(strict_types=1);

namespace App\Enums;

enum BenefitLeadStatus: string
{
    case New = 'new';
    case Contacted = 'contacted';
    case Converted = 'converted';
    case Cancelled = 'cancelled';

    public function label(): string
    {
        return match ($this) {
            self::New => 'Novo',
            self::Contacted => 'Em Contato',
            self::Converted => 'Adesão Concluída',
            self::Cancelled => 'Cancelado / Sem Interesse',
        };
    }
}
