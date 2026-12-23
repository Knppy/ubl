<?php

namespace Knppy\Ubl\Aggregate;

/**
 * A cac:PostalAddress or cac:Address.
 */
final readonly class Address
{
    public function __construct(
        public Country $country,
        public ?string $streetName = null,
        public ?string $additionalStreetName = null,
        public ?string $cityName = null,
        public ?string $postalZone = null,
        public ?string $countrySubentity = null,
        public ?AddressLine $addressLine = null,
    ) {}
}
