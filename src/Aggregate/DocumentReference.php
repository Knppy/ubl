<?php

namespace Knppy\Ubl\Aggregate;

/**
 * Reference to a despatch advice, receiving advice, tender or contract.
 */
final readonly class DocumentReference
{
    public function __construct(
        public string $id,
    ) {}
}
