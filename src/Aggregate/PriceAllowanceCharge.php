<?php

namespace Knppy\Ubl\Aggregate;

use Knppy\Ubl\Basic\Amount;

/**
 * The discount on an item price (BT-147), with the gross price (BT-148) as base amount.
 */
final readonly class PriceAllowanceCharge
{
    /**
     * A price can only carry an allowance.
     */
    public bool $chargeIndicator;

    public function __construct(
        public Amount $amount,
        public ?Amount $baseAmount = null,
    ) {
        $this->chargeIndicator = false;
    }
}
