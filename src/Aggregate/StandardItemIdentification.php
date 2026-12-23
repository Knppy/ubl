<?php

namespace Knppy\Ubl\Aggregate;

use Knppy\Ubl\Basic\Identifier;

final readonly class StandardItemIdentification
{
    /**
     * @param  Identifier  $id  Requires a scheme, e.g. IdentifierScheme::Icd0160 for a GTIN.
     */
    public function __construct(
        public Identifier $id,
    ) {}
}
