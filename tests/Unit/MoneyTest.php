<?php

declare(strict_types=1);

use App\Support\Money;

test('cria valores a partir de centavos e de decimais sem erro de arredondamento', function () {
    expect(Money::fromCents(1999)->cents)->toBe(1999)
        ->and(Money::fromDecimal(19.99)->cents)->toBe(1999)
        ->and(Money::fromDecimal('0.1')->cents)->toBe(10)
        ->and(Money::fromDecimal(null)->isZero())->toBeTrue();
});

test('interpreta texto digitado em formato brasileiro', function () {
    expect(Money::parse('R$ 1.234,56')->cents)->toBe(123456)
        ->and(Money::parse('1234,5')->cents)->toBe(123450)
        ->and(Money::parse('1234.56')->cents)->toBe(123456)
        ->and(Money::parse('-10,00')->cents)->toBe(-1000)
        ->and(Money::parse('150')->cents)->toBe(15000);
});

test('rejeita texto monetário inválido', function () {
    Money::parse('abc');
})->throws(InvalidArgumentException::class);

test('formata em reais no padrão brasileiro', function () {
    expect(Money::fromCents(123456)->format())->toBe('R$ 1.234,56')
        ->and(Money::fromCents(-5)->format())->toBe('-R$ 0,05')
        ->and(Money::fromCents(123456)->toDecimal())->toBe('1234.56')
        ->and((string) Money::zero())->toBe('R$ 0,00');
});

test('soma, subtrai e compara valores imutáveis', function () {
    $a = Money::fromCents(1000);
    $b = Money::fromCents(250);

    expect($a->plus($b)->cents)->toBe(1250)
        ->and($a->minus($b)->cents)->toBe(750)
        ->and($a->cents)->toBe(1000)
        ->and($a->greaterThan($b))->toBeTrue()
        ->and($b->lessThan($a))->toBeTrue()
        ->and($a->equals(Money::fromCents(1000)))->toBeTrue()
        ->and($b->negate()->isNegative())->toBeTrue();
});

test('calcula percentual com arredondamento comercial', function () {
    expect(Money::fromCents(10000)->percentage(30)->cents)->toBe(3000)
        ->and(Money::fromCents(1050)->percentage(12.5)->cents)->toBe(131)
        ->and(Money::fromCents(999)->percentage(50)->cents)->toBe(500);
});

test('divide em parcelas sem perder centavos', function () {
    $parts = Money::fromCents(10000)->allocate(3);

    expect(array_map(fn (Money $m): int => $m->cents, $parts))->toBe([3334, 3333, 3333])
        ->and(array_sum(array_map(fn (Money $m): int => $m->cents, $parts)))->toBe(10000);
});

test('exige pelo menos uma parcela', function () {
    Money::fromCents(100)->allocate(0);
})->throws(InvalidArgumentException::class);
