<?php

namespace Knppy\Ubl\Aggregate;

/**
 * The payee (BG-10), when payment goes to someone other than the seller.
 */
final readonly class PayeeParty
{
    public function __construct(
        public PartyName $partyName,
        public ?PartyIdentification $partyIdentification = null,
        public ?PayeePartyLegalEntity $partyLegalEntity = null,
    ) {}
}
