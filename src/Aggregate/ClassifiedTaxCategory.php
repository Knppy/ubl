<?php

namespace Knppy\Ubl\Aggregate;

use Brick\Math\BigDecimal;
use Knppy\Ubl\Code\VatCategoryCode;

/**
 * VAT category of an invoiced item (BG-30).
 */
final readonly class ClassifiedTaxCategory
{
    public ?BigDecimal $percent;

    /**
     * @param  BigDecimal|int|string|null  $percent  Left out for category O.
     */
    public function __construct(
        public VatCategoryCode $id,
        BigDecimal|int|string|null $percent = null,
        public TaxScheme $taxScheme = new TaxScheme,
    ) {
        $this->percent = $percent === null ? null : BigDecimal::of($percent);
    }
}
