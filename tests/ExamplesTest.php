<?php

use Knppy\Ubl\Aggregate\CreditNoteLine;
use Knppy\Ubl\Aggregate\TaxSubtotal;
use Knppy\Ubl\Basic\Amount;
use Knppy\Ubl\Calculation\LineCalculator;
use Knppy\Ubl\Calculation\TotalsCalculator;
use Knppy\Ubl\Calculation\VatExemption;
use Knppy\Ubl\CreditNote;
use Knppy\Ubl\Invoice;
use Knppy\Ubl\Tests\Support\ExampleLoader;
use Knppy\Ubl\Tests\Support\Specification;

$examples = [];

foreach (glob(Specification::EXAMPLES.'/*.xml') ?: [] as $file) {
    $examples[basename($file, '.xml')] = [$file];
}

/**
 * Amount as a string with two decimals, so that 25 and 25.00 compare equal.
 */
function money(?Amount $amount): ?string
{
    return $amount === null ? null : (string) $amount->value->toScale(2);
}

/**
 * @param  list<TaxSubtotal>  $subtotals
 * @return array<string, array{?string, ?string}>
 */
function breakdown(array $subtotals): array
{
    $breakdown = [];

    foreach ($subtotals as $subtotal) {
        $key = $subtotal->taxCategory->id->value.' '.$subtotal->taxCategory->percent?->strippedOfTrailingZeros();
        $breakdown[$key] = [money($subtotal->taxableAmount), money($subtotal->taxAmount)];
    }

    ksort($breakdown);

    return $breakdown;
}

it('has the official examples, run "composer generate" when this fails', function () {
    expect(glob(Specification::EXAMPLES.'/*.xml'))->not->toBeEmpty();
});

it('can hold everything in the official example', function (string $file) {
    expect(ExampleLoader::load($file))->toBeInstanceOf(
        str_contains((string) file_get_contents($file), '<CreditNote') ? CreditNote::class : Invoice::class,
    );
})->with($examples);

it('calculates the line amounts of the official example', function (string $file) {
    foreach (ExampleLoader::load($file)->lines() as $line) {
        $quantity = $line instanceof CreditNoteLine ? $line->creditedQuantity : $line->invoicedQuantity;

        expect(money(LineCalculator::lineExtensionAmount($quantity, $line->price, $line->allowanceCharges)))
            ->toBe(money($line->lineExtensionAmount), "line {$line->id}");
    }
})->with($examples);

it('calculates the totals of the official example', function (string $file) {
    $document = ExampleLoader::load($file);
    $expected = $document->legalMonetaryTotal;
    $expectedSubtotals = $document->taxTotals[0]->taxSubtotals;

    $totals = TotalsCalculator::calculate(
        currency: $document->documentCurrencyCode,
        lines: $document->lines(),
        allowanceCharges: $document->allowanceCharges,
        exemptions: array_map(fn (TaxSubtotal $subtotal) => new VatExemption(
            $subtotal->taxCategory->id,
            $subtotal->taxCategory->taxExemptionReasonCode,
            $subtotal->taxCategory->taxExemptionReason,
        ), $expectedSubtotals),
        prepaidAmount: $expected->prepaidAmount,
        payableRoundingAmount: $expected->payableRoundingAmount,
    );

    expect(breakdown($totals->taxTotals[0]->taxSubtotals))->toBe(breakdown($expectedSubtotals))
        ->and(money($totals->taxTotals[0]->taxAmount))->toBe(money($document->taxTotals[0]->taxAmount));

    foreach (get_object_vars($expected) as $property => $amount) {
        expect(money($totals->legalMonetaryTotal->{$property}))->toBe(money($amount), $property);
    }
})->with($examples);
