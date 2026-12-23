<?php

namespace Knppy\Ubl\Exception;

use InvalidArgumentException;
use Knppy\Ubl\Code\CurrencyCode;
use Knppy\Ubl\Contract\Exception;

final class MissingExchangeRateException extends InvalidArgumentException implements Exception
{
    public static function for(CurrencyCode $currency): self
    {
        return new self("An exchange rate to {$currency->value} is required.");
    }
}
