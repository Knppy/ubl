<?php

namespace Knppy\Ubl\Basic;

use Knppy\Ubl\Code\ItemClassificationScheme;

final readonly class ItemClassificationCode
{
    public function __construct(
        public string $value,
        public ItemClassificationScheme $listId,
        public ?string $listVersionId = null,
    ) {}
}
