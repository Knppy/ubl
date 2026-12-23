<?php

namespace Knppy\Ubl\Aggregate;

use Knppy\Ubl\Basic\BinaryObject;

final readonly class Attachment
{
    public function __construct(
        public ?BinaryObject $embeddedDocumentBinaryObject = null,
        public ?ExternalReference $externalReference = null,
    ) {}
}
