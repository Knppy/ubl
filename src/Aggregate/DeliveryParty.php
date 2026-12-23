<?php

namespace Knppy\Ubl\Aggregate;

final readonly class DeliveryParty
{
    public function __construct(
        public PartyName $partyName,
    ) {}
}
