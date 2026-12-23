<?php

namespace Knppy\Ubl\Calculation;

use Knppy\Ubl\Aggregate\LegalMonetaryTotal;
use Knppy\Ubl\Aggregate\TaxTotal;

final readonly class Totals
{
    /**
     * @param  list<TaxTotal>  $taxTotals
     */
    public function __construct(
        public array $taxTotals,
        public LegalMonetaryTotal $legalMonetaryTotal,
    ) {}
}
