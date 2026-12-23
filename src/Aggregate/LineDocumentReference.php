<?php

namespace Knppy\Ubl\Aggregate;

use Knppy\Ubl\Basic\Identifier;

/**
 * The invoiced object identifier of a line (BT-128).
 */
final readonly class LineDocumentReference
{
    public function __construct(
        public Identifier $id,
        public string $documentTypeCode = '130',
    ) {}
}
