<?php

declare(strict_types=1);

namespace App\Enums;

use Filament\Support\Contracts\HasColor;
use Filament\Support\Contracts\HasLabel;

enum CommissionSettlementStatus: string implements HasColor, HasLabel
{
    case Draft = 'draft';
    case Approved = 'approved';
    case Paid = 'paid';
    case Cancelled = 'cancelled';

    public function label(): string
    {
        return match ($this) {
            self::Draft => 'Em Apuração / Aberto',
            self::Approved => 'Aprovado (Gerou Despesa)',
            self::Paid => 'Pago / Liquidado',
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
            self::Draft => 'warning',
            self::Approved => 'info',
            self::Paid => 'success',
            self::Cancelled => 'danger',
        };
    }

    public function isClosed(): bool
    {
        return in_array($this, [self::Paid, self::Cancelled], true);
    }
}
