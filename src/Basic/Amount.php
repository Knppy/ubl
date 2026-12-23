<?php

namespace Knppy\Ubl\Basic;

use Brick\Math\BigDecimal;
use Knppy\Ubl\Code\CurrencyCode;

final readonly class Amount
{
    public BigDecimal $value;

    public function __construct(
        BigDecimal|int|string $value,
        public CurrencyCode $currency,
    ) {
        $this->value = BigDecimal::of($value);
    }
}
