<?php

namespace Knppy\Ubl\Aggregate;

final readonly class PartyTaxScheme
{
    public function __construct(
        public string $companyId,
        public TaxScheme $taxScheme = new TaxScheme,
    ) {}
}
