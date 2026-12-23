<?php

namespace Knppy\Ubl\Tests\Support;

use ReflectionClass;
use ReflectionProperty;

/**
 * The downloaded specification and how its names map onto the data objects.
 */
final class Specification
{
    public const string EXAMPLES = __DIR__.'/../../build/peppol/3.1.0/rules/examples';

    /**
     * Finds the property for an element ("cbc:EndpointID") or attribute ("@schemeID").
     *
     * @param  class-string  $class
     */
    public static function property(string $class, string $term): ?ReflectionProperty
    {
        $name = (string) preg_replace('/^(@|c[ab]c:)/', '', $term);
        $name = $name === 'currencyID' ? 'currency' : $name;
        $name = lcfirst(str_replace(['URI', 'ID'], ['Uri', 'Id'], $name));

        foreach ([$name, $name.'s', (string) preg_replace('/y$/', 'ies', $name)] as $candidate) {
            if (property_exists($class, $candidate)) {
                return new ReflectionProperty($class, $candidate);
            }
        }

        return null;
    }

    /**
     * The class of the items of a list property, taken from the constructor docblock.
     *
     * @param  class-string  $class
     * @return class-string
     */
    public static function itemClass(string $class, string $property): string
    {
        $docblock = (string) new ReflectionClass($class)->getConstructor()?->getDocComment();

        preg_match('/list<(\w+)>\s+\$'.$property.'\b/', $docblock, $matches);

        /** @var class-string */
        return 'Knppy\\Ubl\\Aggregate\\'.$matches[1];
    }
}
