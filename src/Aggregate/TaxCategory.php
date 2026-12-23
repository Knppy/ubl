<?php

namespace Knppy\Ubl\Aggregate;

use Brick\Math\BigDecimal;
use Knppy\Ubl\Code\VatCategoryCode;
use Knppy\Ubl\Code\VatExemptionReasonCode;

/**
 * VAT category of a document level allowance or charge, or of a VAT breakdown.
 */
final readonly class TaxCategory
{
    public ?BigDecimal $percent;

    /**
     * @param  BigDecimal|int|string|null  $percent  Left out for category O.
     * @param  VatExemptionReasonCode|null  $taxExemptionReasonCode  VAT breakdown only.
     * @param  string|null  $taxExemptionReason  VAT breakdown only.
     */
    public function __construct(
        public VatCategoryCode $id,
        BigDecimal|int|string|null $percent = null,
        public ?VatExemptionReasonCode $taxExemptionReasonCode = null,
        public ?string $taxExemptionReason = null,
        public TaxScheme $taxScheme = new TaxScheme,
    ) {
        $this->percent = $percent === null ? null : BigDecimal::of($percent);
    }
}
