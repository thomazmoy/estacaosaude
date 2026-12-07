<?php

declare(strict_types=1);

namespace App\Enums;

use Filament\Support\Contracts\HasColor;
use Filament\Support\Contracts\HasLabel;

enum TelemedicineMode: string implements HasColor, HasLabel
{
    case InPersonOnly = 'in_person_only';
    case OnlineOnly = 'online_only';
    case Both = 'both';

    public function label(): string
    {
        return match ($this) {
            self::InPersonOnly => 'Somente Presencial',
            self::OnlineOnly => 'Somente Consulta Online',
            self::Both => 'Ambos (Presencial e Online)',
        };
    }

    public function getLabel(): string
    {
        return $this->label();
    }

    public function getColor(): string
    {
        return match ($this) {
            self::InPersonOnly => 'gray',
            self::OnlineOnly => 'primary',
            self::Both => 'success',
        };
    }
}
