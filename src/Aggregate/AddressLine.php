<?php

namespace Knppy\Ubl\Aggregate;

final readonly class AddressLine
{
    public function __construct(
        public string $line,
    ) {}
}
