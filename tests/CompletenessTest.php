<?php

use Knppy\Ubl\CreditNote;
use Knppy\Ubl\Invoice;
use Knppy\Ubl\Tests\Support\Specification;

/**
 * Walks the element paths of the specification through the data objects.
 *
 * @return array{problems: list<string>, visited: array<class-string, array<string, true>>}
 */
function walkSpecification(): array
{
    $documents = require __DIR__.'/Fixtures/syntax-paths.php';
    $problems = [];
    $visited = [];

    foreach ($documents as $document => $paths) {
        $root = $document === 'Invoice' ? Invoice::class : CreditNote::class;

        foreach ($paths as $path => $cardinality) {
            $class = $root;
            $segments = explode('/', $path);

            foreach ($segments as $index => $segment) {
                $property = Specification::property($class, $segment);

                if ($property === null) {
                    $problems[] = "{$document}: {$path} has no property on {$class}";

                    continue 2;
                }

                $visited[$class][$property->getName()] = true;
                $type = $property->getType();

                if ($index === count($segments) - 1) {
                    $isList = (string) $type === 'array';
                    $repeats = ! str_ends_with($cardinality, '..1');

                    if ($repeats && ! $isList) {
                        $problems[] = "{$document}: {$path} repeats but is not a list";
                    }

                    if ($cardinality === '1..1' && ! str_starts_with($segment, '@') && $type->allowsNull()) {
                        $problems[] = "{$document}: {$path} is required but nullable";
                    }

                    continue;
                }

                $class = (string) $type === 'array'
                    ? Specification::itemClass($class, $property->getName())
                    : ltrim((string) $type, '?');
            }
        }
    }

    return ['problems' => $problems, 'visited' => $visited];
}

it('has a property for every element of the specification, with a matching cardinality', function () {
    expect(walkSpecification()['problems'])->toBe([]);
});

it('has no properties the specification does not know', function () {
    $unknown = [];

    foreach (walkSpecification()['visited'] as $class => $visited) {
        foreach (new ReflectionClass($class)->getProperties() as $property) {
            // The element content of a basic type has no path of its own.
            if (isset($visited[$property->getName()]) || in_array($property->getName(), ['value', 'content'], true)) {
                continue;
            }

            $unknown[] = $class.'::'.$property->getName();
        }
    }

    expect($unknown)->toBe([]);
});
