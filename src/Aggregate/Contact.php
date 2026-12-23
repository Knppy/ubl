<?php

namespace Knppy\Ubl\Aggregate;

final readonly class Contact
{
    public function __construct(
        public ?string $name = null,
        public ?string $telephone = null,
        public ?string $electronicMail = null,
    ) {}
}
