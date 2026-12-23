<?php

namespace Knppy\Ubl\Aggregate;

/**
 * Direct debit information (BG-19).
 */
final readonly class PaymentMandate
{
    public function __construct(
        public ?string $id = null,
        public ?PayerFinancialAccount $payerFinancialAccount = null,
    ) {}
}
