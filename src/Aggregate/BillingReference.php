<?php

namespace Knppy\Ubl\Aggregate;

/**
 * Reference to a preceding invoice (BG-3).
 */
final readonly class BillingReference
{
    public function __construct(
        public InvoiceDocumentReference $invoiceDocumentReference,
    ) {}
}
