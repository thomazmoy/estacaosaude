<?php

declare(strict_types=1);

namespace App\Enums;

use Filament\Support\Contracts\HasColor;
use Filament\Support\Contracts\HasLabel;

enum AttendanceCategory: string implements HasColor, HasLabel
{
    case Consultation = 'consultation';
    case Exam = 'exam';
    case Combo = 'combo';
    case Therapy = 'therapy';
    case Dentistry = 'dentistry';

    public function label(): string
    {
        return match ($this) {
            self::Consultation => 'Consulta',
            self::Exam => 'Exames',
            self::Combo => 'Combo',
            self::Therapy => 'Terapia',
            self::Dentistry => 'Odontologia',
        };
    }

    public function getLabel(): string
    {
        return $this->label();
    }

    public function getColor(): string
    {
        return match ($this) {
            self::Consultation => 'info',
            self::Exam => 'warning',
            self::Combo => 'primary',
            self::Therapy => 'success',
            self::Dentistry => 'gray',
        };
    }
}
