<?php

namespace Knppy\Ubl\Basic;

use Brick\Math\BigDecimal;
use Knppy\Ubl\Code\UnitCode;

final readonly class Quantity
{
    public BigDecimal $value;

    public ?string $unitCode;

    public function __construct(BigDecimal|int|string $value, UnitCode|string|null $unitCode)
    {
        $this->value = BigDecimal::of($value);
        $this->unitCode = $unitCode instanceof UnitCode ? $unitCode->value : $unitCode;
    }
}
