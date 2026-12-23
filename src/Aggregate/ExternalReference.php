<?php

namespace Knppy\Ubl\Aggregate;

final readonly class ExternalReference
{
    public function __construct(
        public string $uri,
    ) {}
}
