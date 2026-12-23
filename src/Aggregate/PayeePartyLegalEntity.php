<?php

namespace Knppy\Ubl\Aggregate;

use Knppy\Ubl\Basic\Identifier;

final readonly class PayeePartyLegalEntity
{
    public function __construct(
        public Identifier $companyId,
    ) {}
}
