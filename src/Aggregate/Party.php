<?php

namespace Knppy\Ubl\Aggregate;

use Knppy\Ubl\Basic\Identifier;

final readonly class Party
{
    /**
     * @param  list<PartyIdentification>  $partyIdentifications  A buyer may have at most one.
     * @param  list<PartyTaxScheme>  $partyTaxSchemes  A seller may have two (VAT and tax registration), a buyer one.
     */
    public function __construct(
        public Identifier $endpointId,
        public Address $postalAddress,
        public PartyLegalEntity $partyLegalEntity,
        public array $partyIdentifications = [],
        public ?PartyName $partyName = null,
        public array $partyTaxSchemes = [],
        public ?Contact $contact = null,
    ) {}
}
