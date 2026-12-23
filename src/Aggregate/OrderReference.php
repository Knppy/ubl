<?php

namespace Knppy\Ubl\Aggregate;

final readonly class OrderReference
{
    public function __construct(
        public string $id,
        public ?string $salesOrderId = null,
    ) {}
}
