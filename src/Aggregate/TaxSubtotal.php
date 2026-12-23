<?php

namespace Knppy\Ubl\Aggregate;

use Knppy\Ubl\Basic\Amount;

/**
 * One line of the VAT breakdown (BG-23).
 */
final readonly class TaxSubtotal
{
    public function __construct(
        public Amount $taxableAmount,
        public Amount $taxAmount,
        public TaxCategory $taxCategory,
    ) {}
}
