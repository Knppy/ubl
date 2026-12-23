<?php

namespace Knppy\Ubl\Aggregate;

use Brick\Math\BigDecimal;
use Knppy\Ubl\Basic\Amount;
use Knppy\Ubl\Code\AllowanceReasonCode;
use Knppy\Ubl\Code\ChargeReasonCode;

/**
 * An allowance (BG-20) or charge (BG-21) on document level.
 */
final readonly class AllowanceCharge
{
    public ?BigDecimal $multiplierFactorNumeric;

    /**
     * @param  bool  $chargeIndicator  True for a charge, false for an allowance.
     * @param  BigDecimal|int|string|null  $multiplierFactorNumeric  A percentage of the base amount.
     */
    public function __construct(
        public bool $chargeIndicator,
        public Amount $amount,
        public TaxCategory $taxCategory,
        public AllowanceReasonCode|ChargeReasonCode|null $allowanceChargeReasonCode = null,
        public ?string $allowanceChargeReason = null,
        BigDecimal|int|string|null $multiplierFactorNumeric = null,
        public ?Amount $baseAmount = null,
    ) {
        $this->multiplierFactorNumeric = $multiplierFactorNumeric === null ? null : BigDecimal::of($multiplierFactorNumeric);
    }
}
