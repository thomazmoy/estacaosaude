<?php

declare(strict_types=1);

namespace App\Enums;

use Filament\Support\Contracts\HasColor;
use Filament\Support\Contracts\HasLabel;

enum SubscriptionStatus: string implements HasColor, HasLabel
{
    case Active = 'active';
    case Overdue = 'overdue';
    case Suspended = 'suspended';
    case Cancelled = 'cancelled';
    case Expired = 'expired';

    public function getLabel(): string
    {
        return match ($this) {
            self::Active => 'Ativa',
            self::Overdue => 'Em Atraso',
            self::Suspended => 'Suspensa',
            self::Cancelled => 'Cancelada',
            self::Expired => 'Expirada',
        };
    }

    public function getColor(): string
    {
        return match ($this) {
            self::Active => 'success',
            self::Overdue => 'warning',
            self::Suspended => 'danger',
            self::Cancelled => 'gray',
            self::Expired => 'gray',
        };
    }
}
