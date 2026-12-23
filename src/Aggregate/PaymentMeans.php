<?php

namespace Knppy\Ubl\Aggregate;

use DateTimeImmutable;
use Knppy\Ubl\Basic\PaymentMeansCode;

/**
 * Payment instructions (BG-16).
 */
final readonly class PaymentMeans
{
    /**
     * @param  DateTimeImmutable|null  $paymentDueDate  Credit notes only, an invoice has its own due date.
     */
    public function __construct(
        public PaymentMeansCode $paymentMeansCode,
        public ?DateTimeImmutable $paymentDueDate = null,
        public ?string $paymentId = null,
        public ?CardAccount $cardAccount = null,
        public ?PayeeFinancialAccount $payeeFinancialAccount = null,
        public ?PaymentMandate $paymentMandate = null,
    ) {}
}
