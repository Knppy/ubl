<?php

namespace Knppy\Ubl\Aggregate;

/**
 * The buyer (BG-7).
 */
final readonly class CustomerParty
{
    public function __construct(
        public Party $party,
    ) {}
}
