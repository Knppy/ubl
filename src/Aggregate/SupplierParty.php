<?php

namespace Knppy\Ubl\Aggregate;

/**
 * The seller (BG-4).
 */
final readonly class SupplierParty
{
    public function __construct(
        public Party $party,
    ) {}
}
