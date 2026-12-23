<?php

namespace Knppy\Ubl\Aggregate;

use Knppy\Ubl\Code\CountryCode;

/**
 * A cac:Country or cac:OriginCountry.
 */
final readonly class Country
{
    public function __construct(
        public CountryCode $identificationCode,
    ) {}
}
