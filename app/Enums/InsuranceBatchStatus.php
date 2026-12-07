<?php

declare(strict_types=1);

namespace App\Enums;

use Filament\Support\Contracts\HasColor;
use Filament\Support\Contracts\HasLabel;

enum InsuranceBatchStatus: string implements HasColor, HasLabel
{
    case Draft = 'draft';
    case Submitted = 'submitted';
    case Paid = 'paid';
    case PartiallyGlosado = 'partially_glosado';
    case Cancelled = 'cancelled';

    public function label(): string
    {
        return match ($this) {
            self::Draft => 'Aberto / Em Digitação',
            self::Submitted => 'Enviado ao Convênio',
            self::Paid => 'Liquidado',
            self::PartiallyGlosado => 'Liquidado com Glosa',
            self::Cancelled => 'Cancelado',
        };
    }

    public function getLabel(): string
    {
        return $this->label();
    }

    public function getColor(): string
    {
        return match ($this) {
            self::Draft => 'gray',
            self::Submitted => 'info',
            self::Paid => 'success',
            self::PartiallyGlosado => 'warning',
            self::Cancelled => 'danger',
        };
    }

    public function isClosed(): bool
    {
        return in_array($this, [self::Paid, self::PartiallyGlosado, self::Cancelled], true);
    }
}
