<?php

declare(strict_types=1);

namespace App\Enums;

use Filament\Support\Contracts\HasColor;
use Filament\Support\Contracts\HasLabel;

enum GlosaStatus: string implements HasColor, HasLabel
{
    case Pending = 'pending';
    case Accepted = 'accepted';
    case Appealed = 'appealed';
    case Recovered = 'recovered';

    public function label(): string
    {
        return match ($this) {
            self::Pending => 'Pendente',
            self::Accepted => 'Glosa Aceita (Perda)',
            self::Appealed => 'Recorrida (Em Recurso)',
            self::Recovered => 'Recuperada e Paga',
        };
    }

    public function getLabel(): string
    {
        return $this->label();
    }

    public function getColor(): string
    {
        return match ($this) {
            self::Pending => 'warning',
            self::Accepted => 'danger',
            self::Appealed => 'info',
            self::Recovered => 'success',
        };
    }
}
