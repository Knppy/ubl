<?php

namespace Knppy\Ubl\Aggregate;

final readonly class FinancialInstitutionBranch
{
    /**
     * @param  string  $id  BIC or a national clearing code.
     */
    public function __construct(
        public string $id,
    ) {}
}
