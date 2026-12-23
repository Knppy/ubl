<?php

namespace Knppy\Ubl\Aggregate;

use DateTimeImmutable;
use Knppy\Ubl\Code\InvoicePeriodDescriptionCode;

/**
 * Invoicing period of a document (BG-14) or of a line (BG-26).
 */
final readonly class InvoicePeriod
{
    /**
     * @param  InvoicePeriodDescriptionCode|null  $descriptionCode  Only allowed on document level.
     */
    public function __construct(
        public ?DateTimeImmutable $startDate = null,
        public ?DateTimeImmutable $endDate = null,
        public ?InvoicePeriodDescriptionCode $descriptionCode = null,
    ) {}
}
