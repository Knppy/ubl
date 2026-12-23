<?php

namespace Knppy\Ubl\Aggregate;

use Knppy\Ubl\Basic\Identifier;

final readonly class PartyLegalEntity
{
    /**
     * @param  string|null  $companyLegalForm  Only used for the seller.
     */
    public function __construct(
        public string $registrationName,
        public ?Identifier $companyId = null,
        public ?string $companyLegalForm = null,
    ) {}
}
