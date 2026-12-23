<?php

namespace Knppy\Ubl\Aggregate;

final readonly class CardAccount
{
    /**
     * @param  string  $primaryAccountNumberId  Never the full card number, only the last 4 to 6 digits.
     */
    public function __construct(
        public string $primaryAccountNumberId,
        public string $networkId,
        public ?string $holderName = null,
    ) {}
}
