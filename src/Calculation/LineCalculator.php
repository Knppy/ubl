<?php

namespace Knppy\Ubl\Calculation;

use Brick\Math\BigDecimal;
use Brick\Math\RoundingMode;
use Knppy\Ubl\Aggregate\LineAllowanceCharge;
use Knppy\Ubl\Aggregate\Price;
use Knppy\Ubl\Basic\Amount;
use Knppy\Ubl\Basic\Quantity;
use Knppy\Ubl\Exception\CurrencyMismatchException;

/**
 * Calculates the amounts of a single line, rounding half up to two decimals.
 */
final class LineCalculator
{
    /**
     * The line net amount (BT-131): quantity × price ÷ base quantity, plus charges, minus allowances.
     *
     * @param  list<LineAllowanceCharge>  $allowanceCharges
     *
     * @throws CurrencyMismatchException
     */
    public static function lineExtensionAmount(Quantity $quantity, Price $price, array $allowanceCharges = []): Amount
    {
        $currency = $price->priceAmount->currency;
        $baseQuantity = $price->baseQuantity === null ? BigDecimal::of(1) : $price->baseQuantity->value;

        $total = $quantity->value
            ->multipliedBy($price->priceAmount->value)
            ->dividedBy($baseQuantity, 2, RoundingMode::HalfUp);

        foreach ($allowanceCharges as $allowanceCharge) {
            if ($allowanceCharge->amount->currency !== $currency) {
                throw CurrencyMismatchException::between($currency, $allowanceCharge->amount->currency);
            }

            $total = $allowanceCharge->chargeIndicator
                ? $total->plus($allowanceCharge->amount->value)
                : $total->minus($allowanceCharge->amount->value);
        }

        return new Amount($total->toScale(2, RoundingMode::HalfUp), $currency);
    }

    /**
     * The amount of an allowance or charge given as a percentage of a base amount.
     */
    public static function percentageAmount(Amount $baseAmount, BigDecimal|int|string $percentage): Amount
    {
        return new Amount(
            $baseAmount->value->multipliedBy($percentage)->dividedBy(100, 2, RoundingMode::HalfUp),
            $baseAmount->currency,
        );
    }
}
