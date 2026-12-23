<?php

namespace Knppy\Ubl\Aggregate;

final readonly class OrderLineReference
{
    public function __construct(
        public string $lineId,
    ) {}
}
