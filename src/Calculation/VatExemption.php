<?php

namespace Knppy\Ubl\Calculation;

use Knppy\Ubl\Code\VatCategoryCode;
use Knppy\Ubl\Code\VatExemptionReasonCode;

/**
 * Why a VAT category is exempt, for the VAT breakdown (BT-120 and BT-121).
 */
final readonly class VatExemption
{
    public function __construct(
        public VatCategoryCode $category,
        public ?VatExemptionReasonCode $reasonCode = null,
        public ?string $reason = null,
    ) {}
}
