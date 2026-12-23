<?php

namespace Knppy\Ubl\Aggregate;

final readonly class PartyName
{
    public function __construct(
        public string $name,
    ) {}
}
