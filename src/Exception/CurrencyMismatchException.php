<?php

namespace Knppy\Ubl\Exception;

use InvalidArgumentException;
use Knppy\Ubl\Code\CurrencyCode;
use Knppy\Ubl\Contract\Exception;

final class CurrencyMismatchException extends InvalidArgumentException implements Exception
{
    public static function between(CurrencyCode $expected, CurrencyCode $actual): self
    {
        return new self("Expected an amount in {$expected->value}, got {$actual->value}.");
    }
}
