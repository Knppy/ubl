<?php

namespace Knppy\Ubl\Aggregate;

use DateTimeImmutable;

final readonly class Delivery
{
    public function __construct(
        public ?DateTimeImmutable $actualDeliveryDate = null,
        public ?DeliveryLocation $deliveryLocation = null,
        public ?DeliveryParty $deliveryParty = null,
    ) {}
}
