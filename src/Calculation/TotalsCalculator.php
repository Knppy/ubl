<?php

namespace Knppy\Ubl\Calculation;

use Brick\Math\BigDecimal;
use Brick\Math\RoundingMode;
use Knppy\Ubl\Aggregate\AllowanceCharge;
use Knppy\Ubl\Aggregate\LegalMonetaryTotal;
use Knppy\Ubl\Aggregate\TaxCategory;
use Knppy\Ubl\Aggregate\TaxScheme;
use Knppy\Ubl\Aggregate\TaxSubtotal;
use Knppy\Ubl\Aggregate\TaxTotal;
use Knppy\Ubl\Basic\Amount;
use Knppy\Ubl\Code\CurrencyCode;
use Knppy\Ubl\Code\VatCategoryCode;
use Knppy\Ubl\Contract\DocumentLine;
use Knppy\Ubl\Exception\CurrencyMismatchException;
use Knppy\Ubl\Exception\MissingExchangeRateException;

/**
 * Calculates the VAT breakdown and document totals.
 *
 * VAT is calculated per category and rate over the summed taxable amount, not per line.
 */
final class TotalsCalculator
{
    /**
     * @param  CurrencyCode  $currency  The document currency.
     * @param  list<DocumentLine>  $lines
     * @param  list<AllowanceCharge>  $allowanceCharges  Document level.
     * @param  list<VatExemption>  $exemptions
     * @param  CurrencyCode|null  $taxCurrency  The VAT accounting currency, when it differs from the document currency.
     * @param  BigDecimal|int|string|null  $exchangeRate  Value of one unit of the document currency in the VAT accounting currency.
     *
     * @throws CurrencyMismatchException
     * @throws MissingExchangeRateException
     */
    public static function calculate(
        CurrencyCode $currency,
        array $lines,
        array $allowanceCharges = [],
        array $exemptions = [],
        ?Amount $prepaidAmount = null,
        ?Amount $payableRoundingAmount = null,
        ?CurrencyCode $taxCurrency = null,
        BigDecimal|int|string|null $exchangeRate = null,
    ): Totals {
        /** @var array<string, array{category: VatCategoryCode, percent: BigDecimal|null, scheme: TaxScheme, taxable: BigDecimal}> $groups */
        $groups = [];

        $lineTotal = BigDecimal::zero();
        $allowanceTotal = null;
        $chargeTotal = null;

        foreach ($lines as $line) {
            $amount = self::value($line->lineExtensionAmount, $currency);
            $lineTotal = $lineTotal->plus($amount);

            $category = $line->item->classifiedTaxCategory;
            self::addToGroup($groups, $category->id, $category->percent, $category->taxScheme, $amount);
        }

        foreach ($allowanceCharges as $allowanceCharge) {
            $amount = self::value($allowanceCharge->amount, $currency);

            if ($allowanceCharge->chargeIndicator) {
                $chargeTotal = ($chargeTotal ?? BigDecimal::zero())->plus($amount);
            } else {
                $allowanceTotal = ($allowanceTotal ?? BigDecimal::zero())->plus($amount);
                $amount = $amount->negated();
            }

            $category = $allowanceCharge->taxCategory;
            self::addToGroup($groups, $category->id, $category->percent, $category->taxScheme, $amount);
        }

        $taxSubtotals = [];
        $taxTotal = BigDecimal::zero();

        foreach ($groups as $group) {
            $tax = $group['taxable']
                ->multipliedBy($group['percent'] ?? 0)
                ->dividedBy(100, 2, RoundingMode::HalfUp);
            $taxTotal = $taxTotal->plus($tax);
            $exemption = array_find($exemptions, fn (VatExemption $exemption): bool => $exemption->category === $group['category']);

            $taxSubtotals[] = new TaxSubtotal(
                taxableAmount: self::amount($group['taxable'], $currency),
                taxAmount: self::amount($tax, $currency),
                taxCategory: new TaxCategory(
                    id: $group['category'],
                    percent: $group['percent'],
                    taxExemptionReasonCode: $exemption?->reasonCode,
                    taxExemptionReason: $exemption?->reason,
                    taxScheme: $group['scheme'],
                ),
            );
        }

        $taxExclusive = $lineTotal->minus($allowanceTotal ?? 0)->plus($chargeTotal ?? 0);
        $taxInclusive = $taxExclusive->plus($taxTotal);

        $payable = $taxInclusive;

        if ($prepaidAmount !== null) {
            $payable = $payable->minus(self::value($prepaidAmount, $currency));
        }

        if ($payableRoundingAmount !== null) {
            $payable = $payable->plus(self::value($payableRoundingAmount, $currency));
        }

        $taxTotals = [new TaxTotal(self::amount($taxTotal, $currency), $taxSubtotals)];

        if ($taxCurrency !== null && $taxCurrency !== $currency) {
            if ($exchangeRate === null) {
                throw MissingExchangeRateException::for($taxCurrency);
            }

            $taxTotals[] = new TaxTotal(self::amount($taxTotal->multipliedBy($exchangeRate), $taxCurrency));
        }

        return new Totals($taxTotals, new LegalMonetaryTotal(
            lineExtensionAmount: self::amount($lineTotal, $currency),
            taxExclusiveAmount: self::amount($taxExclusive, $currency),
            taxInclusiveAmount: self::amount($taxInclusive, $currency),
            payableAmount: self::amount($payable, $currency),
            allowanceTotalAmount: $allowanceTotal === null ? null : self::amount($allowanceTotal, $currency),
            chargeTotalAmount: $chargeTotal === null ? null : self::amount($chargeTotal, $currency),
            prepaidAmount: $prepaidAmount,
            payableRoundingAmount: $payableRoundingAmount,
        ));
    }

    /**
     * @param  array<string, array{category: VatCategoryCode, percent: BigDecimal|null, scheme: TaxScheme, taxable: BigDecimal}>  $groups
     */
    private static function addToGroup(
        array &$groups,
        VatCategoryCode $category,
        ?BigDecimal $percent,
        TaxScheme $scheme,
        BigDecimal $amount,
    ): void {
        // Category O has no rate; every other category needs one in the breakdown.
        $percent = $category === VatCategoryCode::OutsideScope ? null : ($percent ?? BigDecimal::zero());
        $key = $category->value.'|'.$percent?->strippedOfTrailingZeros();

        $groups[$key] ??= ['category' => $category, 'percent' => $percent, 'scheme' => $scheme, 'taxable' => BigDecimal::zero()];
        $groups[$key]['taxable'] = $groups[$key]['taxable']->plus($amount);
    }

    private static function value(Amount $amount, CurrencyCode $currency): BigDecimal
    {
        if ($amount->currency !== $currency) {
            throw CurrencyMismatchException::between($currency, $amount->currency);
        }

        return $amount->value;
    }

    private static function amount(BigDecimal $value, CurrencyCode $currency): Amount
    {
        return new Amount($value->toScale(2, RoundingMode::HalfUp), $currency);
    }
}
