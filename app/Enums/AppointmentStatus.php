<?php

declare(strict_types=1);

namespace App\Enums;

use Filament\Support\Contracts\HasColor;
use Filament\Support\Contracts\HasLabel;

enum AppointmentStatus: string implements HasColor, HasLabel
{
    case AwaitingDeposit = 'awaiting_deposit';
    case Pending = 'pending';
    case Confirmed = 'confirmed';
    case Cancelled = 'cancelled';
    case Completed = 'completed';
    case NoShow = 'no_show';

    public function label(): string
    {
        return match ($this) {
            self::AwaitingDeposit => 'Aguardando Sinal',
            self::Pending => 'Pendente',
            self::Confirmed => 'Confirmado',
            self::Cancelled => 'Cancelado',
            self::Completed => 'Realizado',
            self::NoShow => 'Não Compareceu',
        };
    }

    public function getLabel(): string
    {
        return $this->label();
    }

    public function getColor(): string
    {
        return match ($this) {
            self::AwaitingDeposit => 'warning',
            self::Pending => 'warning',
            self::Confirmed => 'info',
            self::Cancelled => 'danger',
            self::Completed => 'success',
            self::NoShow => 'gray',
        };
    }
}
