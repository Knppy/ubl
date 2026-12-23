<?php

namespace Knppy\Ubl\Aggregate;

use Knppy\Ubl\Basic\Amount;

/**
 * Document totals (BG-22).
 */
final readonly class LegalMonetaryTotal
{
    public function __construct(
        public Amount $lineExtensionAmount,
        public Amount $taxExclusiveAmount,
        public Amount $taxInclusiveAmount,
        public Amount $payableAmount,
        public ?Amount $allowanceTotalAmount = null,
        public ?Amount $chargeTotalAmount = null,
        public ?Amount $prepaidAmount = null,
        public ?Amount $payableRoundingAmount = null,
    ) {}
}
