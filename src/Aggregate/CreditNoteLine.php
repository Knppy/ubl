<?php

namespace Knppy\Ubl\Aggregate;

use Knppy\Ubl\Basic\Amount;
use Knppy\Ubl\Basic\Quantity;
use Knppy\Ubl\Contract\DocumentLine;

final readonly class CreditNoteLine implements DocumentLine
{
    /**
     * @param  list<LineAllowanceCharge>  $allowanceCharges
     */
    public function __construct(
        public string $id,
        public Quantity $creditedQuantity,
        public Amount $lineExtensionAmount,
        public Item $item,
        public Price $price,
        public ?string $note = null,
        public ?string $accountingCost = null,
        public ?InvoicePeriod $invoicePeriod = null,
        public ?OrderLineReference $orderLineReference = null,
        public ?LineDocumentReference $documentReference = null,
        public array $allowanceCharges = [],
    ) {}
}
