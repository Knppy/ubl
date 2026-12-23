<?php

namespace Knppy\Ubl\Aggregate;

/**
 * The seller tax representative (BG-11).
 */
final readonly class TaxRepresentativeParty
{
    public function __construct(
        public PartyName $partyName,
        public Address $postalAddress,
        public PartyTaxScheme $partyTaxScheme,
    ) {}
}
