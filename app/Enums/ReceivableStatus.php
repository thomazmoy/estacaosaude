<?php

declare(strict_types=1);

namespace App\Enums;

use Filament\Support\Contracts\HasColor;
use Filament\Support\Contracts\HasLabel;

enum ReceivableStatus: string implements HasColor, HasLabel
{
    case Open = 'open';
    case Partial = 'partial';
    case Paid = 'paid';
    case Overdue = 'overdue';
    case Cancelled = 'cancelled';
    case Disallowed = 'disallowed';

    public function label(): string
    {
        return match ($this) {
            self::Open => 'Em Aberto',
            self::Partial => 'Parcialmente Pago',
            self::Paid => 'Pago',
            self::Overdue => 'Vencido',
            self::Cancelled => 'Cancelado',
            self::Disallowed => 'Glosado',
        };
    }

    public function getLabel(): string
    {
        return $this->label();
    }

    public function getColor(): string
    {
        return match ($this) {
            self::Open => 'warning',
            self::Partial => 'info',
            self::Paid => 'success',
            self::Overdue => 'danger',
            self::Cancelled => 'gray',
            self::Disallowed => 'danger',
        };
    }

    /**
     * Indica se o título ainda tem saldo a receber.
     */
    public function isOutstanding(): bool
    {
        return in_array($this, [self::Open, self::Partial, self::Overdue], true);
    }
}
