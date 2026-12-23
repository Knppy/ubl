<?php

namespace Knppy\Ubl\Contract;

use Knppy\Ubl\Aggregate\Item;
use Knppy\Ubl\Basic\Amount;

/**
 * What an invoice line and a credit note line have in common.
 */
interface DocumentLine
{
    public string $id { get; }

    public Amount $lineExtensionAmount { get; }

    public Item $item { get; }
}
