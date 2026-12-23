<?php

namespace Knppy\Ubl\Aggregate;

final readonly class AdditionalItemProperty
{
    public function __construct(
        public string $name,
        public string $value,
    ) {}
}
