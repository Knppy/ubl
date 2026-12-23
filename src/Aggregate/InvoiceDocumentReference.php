<?php

namespace Knppy\Ubl\Aggregate;

use DateTimeImmutable;

final readonly class InvoiceDocumentReference
{
    public function __construct(
        public string $id,
        public ?DateTimeImmutable $issueDate = null,
    ) {}
}
