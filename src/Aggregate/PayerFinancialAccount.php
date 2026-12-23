<?php

namespace Knppy\Ubl\Aggregate;

final readonly class PayerFinancialAccount
{
    public function __construct(
        public string $id,
    ) {}
}
