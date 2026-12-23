<?php

namespace Knppy\Ubl\Aggregate;

final readonly class TaxScheme
{
    public function __construct(
        public string $id = 'VAT',
    ) {}
}
