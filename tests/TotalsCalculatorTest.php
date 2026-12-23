<?php

use Knppy\Ubl\Aggregate\ClassifiedTaxCategory;
use Knppy\Ubl\Aggregate\InvoiceLine;
use Knppy\Ubl\Aggregate\Item;
use Knppy\Ubl\Aggregate\Price;
use Knppy\Ubl\Basic\Amount;
use Knppy\Ubl\Basic\Quantity;
use Knppy\Ubl\Calculation\TotalsCalculator;
use Knppy\Ubl\Calculation\VatExemption;
use Knppy\Ubl\Code\CurrencyCode;
use Knppy\Ubl\Code\UnitCode;
use Knppy\Ubl\Code\VatCategoryCode;
use Knppy\Ubl\Code\VatExemptionReasonCode;
use Knppy\Ubl\Exception\CurrencyMismatchException;
use Knppy\Ubl\Exception\MissingExchangeRateException;

function line(string $amount, VatCategoryCode $category = VatCategoryCode::StandardRate, ?string $percent = '21'): InvoiceLine
{
    return new InvoiceLine(
        id: '1',
        invoicedQuantity: new Quantity(1, UnitCode::Piece),
        lineExtensionAmount: new Amount($amount, CurrencyCode::EUR),
        item: new Item('Item', new ClassifiedTaxCategory($category, $percent)),
        price: new Price(new Amount($amount, CurrencyCode::EUR)),
    );
}

it('calculates VAT over the summed amount per rate, not per line', function () {
    // Per line 0.07 × 21% rounds to 0.01 three times, over the sum it is 0.04.
    $totals = TotalsCalculator::calculate(CurrencyCode::EUR, [line('0.07'), line('0.07'), line('0.07')]);

    expect((string) $totals->taxTotals[0]->taxAmount->value)->toBe('0.04')
        ->and((string) $totals->legalMonetaryTotal->payableAmount->value)->toBe('0.25');
});

it('groups equal rates written differently', function () {
    $totals = TotalsCalculator::calculate(CurrencyCode::EUR, [line('10', percent: '21'), line('10', percent: '21.00')]);

    expect($totals->taxTotals[0]->taxSubtotals)->toHaveCount(1);
});

it('leaves out the rate and the VAT outside the scope of tax', function () {
    $totals = TotalsCalculator::calculate(
        CurrencyCode::EUR,
        [line('100', VatCategoryCode::OutsideScope, null)],
        exemptions: [new VatExemption(VatCategoryCode::OutsideScope, VatExemptionReasonCode::VATEX_EU_O)],
    );

    $category = $totals->taxTotals[0]->taxSubtotals[0]->taxCategory;

    expect($category->percent)->toBeNull()
        ->and($category->taxExemptionReasonCode)->toBe(VatExemptionReasonCode::VATEX_EU_O)
        ->and((string) $totals->taxTotals[0]->taxAmount->value)->toBe('0.00');
});

it('subtracts what is prepaid and adds the rounding amount', function () {
    $totals = TotalsCalculator::calculate(
        CurrencyCode::EUR,
        [line('100')],
        prepaidAmount: new Amount('21', CurrencyCode::EUR),
        payableRoundingAmount: new Amount('-0.02', CurrencyCode::EUR),
    );

    expect((string) $totals->legalMonetaryTotal->payableAmount->value)->toBe('99.98');
});

it('adds the VAT in the accounting currency', function () {
    $totals = TotalsCalculator::calculate(
        CurrencyCode::EUR,
        [line('100')],
        taxCurrency: CurrencyCode::SEK,
        exchangeRate: '11.2345',
    );

    expect($totals->taxTotals)->toHaveCount(2)
        ->and((string) $totals->taxTotals[1]->taxAmount->value)->toBe('235.92')
        ->and($totals->taxTotals[1]->taxAmount->currency)->toBe(CurrencyCode::SEK)
        ->and($totals->taxTotals[1]->taxSubtotals)->toBe([]);
});

it('requires an exchange rate for another accounting currency', function () {
    TotalsCalculator::calculate(CurrencyCode::EUR, [line('100')], taxCurrency: CurrencyCode::SEK);
})->throws(MissingExchangeRateException::class);

it('refuses a line in another currency', function () {
    TotalsCalculator::calculate(CurrencyCode::USD, [line('100')]);
})->throws(CurrencyMismatchException::class);
