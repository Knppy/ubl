<?php

namespace Knppy\Ubl\Basic;

use Knppy\Ubl\Code\PaymentMeansType;

final readonly class PaymentMeansCode
{
    public function __construct(
        public PaymentMeansType $value,
        public ?string $name = null,
    ) {}
}
