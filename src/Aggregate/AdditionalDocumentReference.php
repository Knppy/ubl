<?php

namespace Knppy\Ubl\Aggregate;

use Knppy\Ubl\Basic\Identifier;

/**
 * A supporting document (BG-24) or the invoiced object identifier (BT-18).
 */
final readonly class AdditionalDocumentReference
{
    /**
     * @param  string|null  $documentTypeCode  "130" marks the invoiced object identifier. On a credit note "50" marks a project reference.
     */
    public function __construct(
        public Identifier $id,
        public ?string $documentTypeCode = null,
        public ?string $documentDescription = null,
        public ?Attachment $attachment = null,
    ) {}
}
