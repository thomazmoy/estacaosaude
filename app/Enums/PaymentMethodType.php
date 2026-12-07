<?php

declare(strict_types=1);

namespace App\Enums;

use Filament\Support\Contracts\HasColor;
use Filament\Support\Contracts\HasLabel;

enum PaymentMethodType: string implements HasColor, HasLabel
{
    case Cash = 'cash';
    case Pix = 'pix';
    case CreditCard = 'credit_card';
    case DebitCard = 'debit_card';
    case BankSlip = 'bank_slip';
    case Convenio = 'convenio';
    case Other = 'other';

    public function label(): string
    {
        return match ($this) {
            self::Cash => 'Dinheiro',
            self::Pix => 'PIX',
            self::CreditCard => 'Cartão de Crédito',
            self::DebitCard => 'Cartão de Débito',
            self::BankSlip => 'Boleto Bancário',
            self::Convenio => 'Convênio / Faturamento',
            self::Other => 'Outro',
        };
    }

    public function getLabel(): string
    {
        return $this->label();
    }

    public function getColor(): string
    {
        return match ($this) {
            self::Cash => 'success',
            self::Pix => 'primary',
            self::CreditCard => 'warning',
            self::DebitCard => 'info',
            self::BankSlip => 'gray',
            self::Convenio => 'secondary',
            self::Other => 'gray',
        };
    }
}
