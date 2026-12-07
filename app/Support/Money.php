<?php

declare(strict_types=1);

namespace App\Support;

use InvalidArgumentException;
use JsonSerializable;
use Stringable;

/**
 * Valor monetário imutável armazenado em centavos (BRL).
 */
final readonly class Money implements JsonSerializable, Stringable
{
    private function __construct(public int $cents) {}

    public static function fromCents(int $cents): self
    {
        return new self($cents);
    }

    public static function zero(): self
    {
        return new self(0);
    }

    /**
     * Cria a partir de um valor em reais (ex.: 12.5 ou "12.50").
     */
    public static function fromDecimal(int|float|string|null $amount): self
    {
        if ($amount === null || $amount === '') {
            return self::zero();
        }

        if (is_string($amount)) {
            if (! is_numeric($amount)) {
                throw new InvalidArgumentException("Valor monetário inválido: {$amount}");
            }
            $amount = (float) $amount;
        }

        return new self((int) round($amount * 100, 0, PHP_ROUND_HALF_UP));
    }

    /**
     * Interpreta texto digitado pelo usuário, ex.: "R$ 1.234,56", "1234,56" ou "1234.56".
     */
    public static function parse(string $value): self
    {
        $clean = trim(str_replace(['R$', ' ', "\u{00A0}"], '', $value));

        if (str_contains($clean, ',')) {
            $clean = str_replace(',', '.', str_replace('.', '', $clean));
        }

        if (! preg_match('/^(-?)(\d+)(?:\.(\d{1,2}))?$/', $clean, $matches)) {
            throw new InvalidArgumentException("Valor monetário inválido: {$value}");
        }

        $cents = ((int) $matches[2]) * 100 + (int) str_pad($matches[3] ?? '', 2, '0');

        return new self($matches[1] === '-' ? -$cents : $cents);
    }

    public function plus(self $other): self
    {
        return new self($this->cents + $other->cents);
    }

    public function minus(self $other): self
    {
        return new self($this->cents - $other->cents);
    }

    public function times(int $multiplier): self
    {
        return new self($this->cents * $multiplier);
    }

    /**
     * Aplica um percentual (ex.: 12.5 para 12,5%) com arredondamento comercial.
     */
    public function percentage(float $percent): self
    {
        return new self((int) round($this->cents * $percent / 100, 0, PHP_ROUND_HALF_UP));
    }

    public function negate(): self
    {
        return new self(-$this->cents);
    }

    public function abs(): self
    {
        return new self(abs($this->cents));
    }

    /**
     * Divide o valor em partes sem perder centavos; o resto vai para as primeiras parcelas.
     *
     * @return array<int, self>
     */
    public function allocate(int $parts): array
    {
        if ($parts < 1) {
            throw new InvalidArgumentException('O número de parcelas deve ser pelo menos 1.');
        }

        $sign = $this->cents < 0 ? -1 : 1;
        $absolute = abs($this->cents);
        $base = intdiv($absolute, $parts);
        $remainder = $absolute % $parts;

        $result = [];
        for ($i = 0; $i < $parts; $i++) {
            $result[] = new self($sign * ($base + ($i < $remainder ? 1 : 0)));
        }

        return $result;
    }

    public function isZero(): bool
    {
        return $this->cents === 0;
    }

    public function isPositive(): bool
    {
        return $this->cents > 0;
    }

    public function isNegative(): bool
    {
        return $this->cents < 0;
    }

    public function equals(self $other): bool
    {
        return $this->cents === $other->cents;
    }

    public function greaterThan(self $other): bool
    {
        return $this->cents > $other->cents;
    }

    public function lessThan(self $other): bool
    {
        return $this->cents < $other->cents;
    }

    /**
     * Valor em reais com ponto decimal, ex.: "1234.56".
     */
    public function toDecimal(): string
    {
        return ($this->cents < 0 ? '-' : '').number_format(abs($this->cents) / 100, 2, '.', '');
    }

    /**
     * Formato brasileiro, ex.: "R$ 1.234,56".
     */
    public function format(): string
    {
        return ($this->cents < 0 ? '-' : '').'R$ '.number_format(abs($this->cents) / 100, 2, ',', '.');
    }

    public function jsonSerialize(): int
    {
        return $this->cents;
    }

    public function __toString(): string
    {
        return $this->format();
    }
}
