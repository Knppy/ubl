<?php

namespace Knppy\Ubl\Aggregate;

use Knppy\Ubl\Basic\Identifier;

final readonly class PartyIdentification
{
    public function __construct(
        public Identifier $id,
    ) {}
}
