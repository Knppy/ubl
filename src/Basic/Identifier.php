<?php

namespace Knppy\Ubl\Basic;

use BackedEnum;
use Knppy\Ubl\Code\ElectronicAddressScheme;
use Knppy\Ubl\Code\IdentifierScheme;

/**
 * An identifier, optionally qualified by the scheme it belongs to.
 *
 * Use an ElectronicAddressScheme for endpoint identifiers and an IdentifierScheme for
 * party, legal entity, location and item identifiers.
 */
final readonly class Identifier
{
    public ?string $schemeId;

    public function __construct(
        public string $value,
        ElectronicAddressScheme|IdentifierScheme|string|null $schemeId = null,
    ) {
        $this->schemeId = $schemeId instanceof BackedEnum ? $schemeId->value : $schemeId;
    }
}
