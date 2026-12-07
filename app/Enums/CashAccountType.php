<?php

declare(strict_types=1);

namespace App\Enums;

use Filament\Support\Contracts\HasColor;
use Filament\Support\Contracts\HasLabel;

enum CashAccountType: string implements HasColor, HasLabel
{
    case CashDrawer = 'cash_drawer';
    case BankAccount = 'bank_account';
    case CardMachine = 'card_machine';
    case DigitalWallet = 'digital_wallet';
    case Other = 'other';

    public function label(): string
    {
        return match ($this) {
            self::CashDrawer => 'Caixa Físico / Balcão',
            self::BankAccount => 'Conta Bancária',
            self::CardMachine => 'Maquininha de Cartão',
            self::DigitalWallet => 'Carteira Digital',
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
            self::CashDrawer => 'success',
            self::BankAccount => 'info',
            self::CardMachine => 'warning',
            self::DigitalWallet => 'primary',
            self::Other => 'gray',
        };
    }
}
