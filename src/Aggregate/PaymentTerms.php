<?php

namespace Knppy\Ubl\Aggregate;

final readonly class PaymentTerms
{
    public function __construct(
        public string $note,
    ) {}
}
