<?php

namespace Knppy\Ubl\Aggregate;

use Knppy\Ubl\Basic\Amount;
use Knppy\Ubl\Basic\Quantity;

final readonly class Price
{
    /**
     * @param  Amount  $priceAmount  Net price, may have more than two decimals.
     * @param  Quantity|null  $baseQuantity  Number of units the price applies to, one when left out.
     */
    public function __construct(
        public Amount $priceAmount,
        public ?Quantity $baseQuantity = null,
        public ?PriceAllowanceCharge $allowanceCharge = null,
    ) {}
}
