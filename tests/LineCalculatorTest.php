<?php

use Knppy\Ubl\Aggregate\LineAllowanceCharge;
use Knppy\Ubl\Aggregate\Price;
use Knppy\Ubl\Basic\Amount;
use Knppy\Ubl\Basic\Quantity;
use Knppy\Ubl\Calculation\LineCalculator;
use Knppy\Ubl\Code\CurrencyCode;
use Knppy\Ubl\Code\UnitCode;
use Knppy\Ubl\Exception\CurrencyMismatchException;

function lineAmount(string $quantity, string $price, ?string $baseQuantity = null, array $allowanceCharges = []): string
{
    return (string) LineCalculator::lineExtensionAmount(
        new Quantity($quantity, UnitCode::Piece),
        new Price(
            new Amount($price, CurrencyCode::EUR),
            $baseQuantity === null ? null : new Quantity($baseQuantity, UnitCode::Piece),
        ),
        $allowanceCharges,
    )->value;
}

it('rounds half up to two decimals', function (string $quantity, string $price, string $expected) {
    expect(lineAmount($quantity, $price))->toBe($expected);
})->with([
    'down' => ['1', '1.004', '1.00'],
    'half' => ['1', '1.005', '1.01'],
    'negative half' => ['-1', '1.005', '-1.01'],
    'many decimals' => ['3', '0.3333', '1.00'],
]);

it('divides by the base quantity without losing precision first', function () {
    expect(lineAmount('7', '10', '3'))->toBe('23.33')
        ->and(lineAmount('1500', '12.50', '1000'))->toBe('18.75');
});

it('adds charges and subtracts allowances', function () {
    expect(lineAmount('2', '100', allowanceCharges: [
        new LineAllowanceCharge(chargeIndicator: true, amount: new Amount('5', CurrencyCode::EUR)),
        new LineAllowanceCharge(chargeIndicator: false, amount: new Amount('20.50', CurrencyCode::EUR)),
    ]))->toBe('184.50');
});

it('refuses an allowance in another currency', function () {
    lineAmount('1', '100', allowanceCharges: [
        new LineAllowanceCharge(chargeIndicator: false, amount: new Amount('5', CurrencyCode::USD)),
    ]);
})->throws(CurrencyMismatchException::class);

it('calculates a percentage of a base amount', function () {
    $amount = LineCalculator::percentageAmount(new Amount('33.33', CurrencyCode::EUR), '2.5');

    expect((string) $amount->value)->toBe('0.83')
        ->and($amount->currency)->toBe(CurrencyCode::EUR);
});
