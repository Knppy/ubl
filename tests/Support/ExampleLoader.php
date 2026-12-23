<?php

namespace Knppy\Ubl\Tests\Support;

use BackedEnum;
use Brick\Math\BigDecimal;
use DateTimeImmutable;
use Knppy\Ubl\Basic\Amount;
use Knppy\Ubl\Basic\BinaryObject;
use Knppy\Ubl\Basic\Identifier;
use Knppy\Ubl\Basic\ItemClassificationCode;
use Knppy\Ubl\Basic\PaymentMeansCode;
use Knppy\Ubl\Basic\Quantity;
use Knppy\Ubl\Code\AllowanceReasonCode;
use Knppy\Ubl\Code\ChargeReasonCode;
use Knppy\Ubl\Code\CurrencyCode;
use Knppy\Ubl\Code\ItemClassificationScheme;
use Knppy\Ubl\Code\MimeCode;
use Knppy\Ubl\Code\PaymentMeansType;
use Knppy\Ubl\CreditNote;
use Knppy\Ubl\Invoice;
use RuntimeException;
use SimpleXMLElement;

/**
 * Reads an official example into the data objects, failing on anything they cannot hold.
 *
 * This is test support, not a parser: it only needs to understand the official examples.
 */
final class ExampleLoader
{
    private const array NAMESPACES = [
        'cac' => 'urn:oasis:names:specification:ubl:schema:xsd:CommonAggregateComponents-2',
        'cbc' => 'urn:oasis:names:specification:ubl:schema:xsd:CommonBasicComponents-2',
    ];

    public static function load(string $file): Invoice|CreditNote
    {
        $xml = simplexml_load_file($file);

        if ($xml === false) {
            throw new RuntimeException("Could not read {$file}.");
        }

        /** @var Invoice|CreditNote */
        return self::aggregate($xml->getName() === 'Invoice' ? Invoice::class : CreditNote::class, $xml);
    }

    /**
     * @param  class-string  $class
     */
    private static function aggregate(string $class, SimpleXMLElement $element): object
    {
        $arguments = [];

        foreach (self::NAMESPACES as $prefix => $namespace) {
            foreach ($element->children($namespace) as $child) {
                $term = $prefix.':'.$child->getName();
                $property = Specification::property($class, $term)
                    ?? throw new RuntimeException("{$class} cannot hold {$term}.");
                $name = $property->getName();
                $type = ltrim((string) $property->getType(), '?');

                if ($type === 'array') {
                    $arguments[$name][] = self::aggregate(Specification::itemClass($class, $name), $child);
                } elseif (isset($arguments[$name])) {
                    throw new RuntimeException("{$class} can hold only one {$term}.");
                } else {
                    $arguments[$name] = self::value($type, $child, $element);
                }
            }
        }

        // The price allowance fixes its own indicator.
        if (str_ends_with($class, 'PriceAllowanceCharge')) {
            unset($arguments['chargeIndicator']);
        }

        return new $class(...$arguments);
    }

    private static function value(string $type, SimpleXMLElement $element, SimpleXMLElement $parent): mixed
    {
        $text = trim((string) $element);
        $attributes = array_map(strval(...), iterator_to_array($element->attributes()));

        // Union of the two reason code lists, the charge indicator decides which applies.
        if (str_contains($type, '|') && str_contains($type, 'ReasonCode')) {
            $isCharge = (string) $parent->children(self::NAMESPACES['cbc'])->ChargeIndicator === 'true';

            return $isCharge ? ChargeReasonCode::from($text) : AllowanceReasonCode::from($text);
        }

        return match (true) {
            $type === 'string' => $text,
            $type === 'bool' => $text === 'true',
            $type === DateTimeImmutable::class => new DateTimeImmutable($text),
            $type === BigDecimal::class => BigDecimal::of($text),
            $type === Amount::class => new Amount($text, CurrencyCode::from($attributes['currencyID'])),
            $type === Quantity::class => new Quantity($text, $attributes['unitCode'] ?? null),
            $type === Identifier::class => new Identifier($text, $attributes['schemeID'] ?? null),
            $type === BinaryObject::class => new BinaryObject($text, MimeCode::from($attributes['mimeCode']), $attributes['filename']),
            $type === PaymentMeansCode::class => new PaymentMeansCode(PaymentMeansType::from($text), $attributes['name'] ?? null),
            $type === ItemClassificationCode::class => new ItemClassificationCode(
                $text,
                ItemClassificationScheme::from($attributes['listID']),
                $attributes['listVersionID'] ?? null,
            ),
            is_a($type, BackedEnum::class, true) => $type::from($text),
            default => self::aggregate($type, $element),
        };
    }
}
