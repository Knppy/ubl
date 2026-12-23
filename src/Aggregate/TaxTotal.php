<?php

namespace Knppy\Ubl\Aggregate;

use Knppy\Ubl\Basic\Amount;

final readonly class TaxTotal
{
    /**
     * @param  list<TaxSubtotal>  $taxSubtotals  Left out on the total in the VAT accounting currency.
     */
    public function __construct(
        public Amount $taxAmount,
        public array $taxSubtotals = [],
    ) {}
}
