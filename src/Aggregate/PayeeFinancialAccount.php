<?php

namespace Knppy\Ubl\Aggregate;

final readonly class PayeeFinancialAccount
{
    /**
     * @param  string  $id  IBAN or another account identifier.
     */
    public function __construct(
        public string $id,
        public ?string $name = null,
        public ?FinancialInstitutionBranch $financialInstitutionBranch = null,
    ) {}
}
