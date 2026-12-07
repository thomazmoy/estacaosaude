<?php

declare(strict_types=1);

namespace App\Enums;

use Filament\Support\Contracts\HasColor;
use Filament\Support\Contracts\HasLabel;

enum CashMovementType: string implements HasColor, HasLabel
{
    case Suprimento = 'suprimento';
    case Sangria = 'sangria';

    public function label(): string
    {
        return match ($this) {
            self::Suprimento => 'Suprimento (Entrada)',
            self::Sangria => 'Sangria (Retirada)',
        };
    }

    public function getLabel(): string
    {
        return $this->label();
    }

    public function getColor(): string
    {
        return match ($this) {
            self::Suprimento => 'success',
            self::Sangria => 'danger',
        };
    }
}
