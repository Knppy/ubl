<?php

namespace Knppy\Ubl\Aggregate;

use Knppy\Ubl\Basic\Identifier;

final readonly class DeliveryLocation
{
    public function __construct(
        public ?Identifier $id = null,
        public ?Address $address = null,
    ) {}
}
