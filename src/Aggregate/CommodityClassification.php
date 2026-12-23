<?php

namespace Knppy\Ubl\Aggregate;

use Knppy\Ubl\Basic\ItemClassificationCode;

final readonly class CommodityClassification
{
    public function __construct(
        public ItemClassificationCode $itemClassificationCode,
    ) {}
}
