<?php

/**
 * Generates the code list enums in src/Code and the element paths in tests/Fixtures
 * from a tagged release of OpenPEPPOL/peppol-bis-invoice-3.
 *
 * Usage: composer generate
 */
const SPEC_VERSION = '3.1.0';

$root = dirname(__DIR__);
$spec = fetchSpec($root.'/build/peppol', SPEC_VERSION);

/*
 * Enum name => [code list, how case names are derived, overrides per code].
 *
 * "name" derives the case name from the code's name, which reads well for short lists.
 * The other styles derive it from the code itself, which stays stable for long lists.
 */
$enums = [
    'CurrencyCode' => ['ISO4217_2015', 'code', []],
    'CountryCode' => ['ISO3166-1_Alpha2', 'code', ['1A' => 'Kosovo']],
    'InvoiceTypeCode' => ['UNCL1001-inv', 'name', []],
    'CreditNoteTypeCode' => ['UNCL1001-cn', 'name', []],
    'VatCategoryCode' => ['UNCL5305', 'name', [
        'AE' => 'ReverseCharge',
        'B' => 'TransferredVat',
        'E' => 'Exempt',
        'G' => 'FreeExport',
        'K' => 'IntraCommunitySupply',
        'L' => 'CanaryIslandsTax',
        'M' => 'CeutaAndMelillaTax',
        'O' => 'OutsideScope',
        'S' => 'StandardRate',
        'Z' => 'ZeroRated',
    ]],
    'VatExemptionReasonCode' => ['VATEX', 'underscore', []],
    'PaymentMeansType' => ['UNCL4461', 'name', [
        '51' => 'FrenchTelereglement',
        '98' => 'JapaneseElectronicallyRecordedMonetaryClaims',
    ]],
    'ElectronicAddressScheme' => ['eas', 'Eas', []],
    'IdentifierScheme' => ['icd', 'Icd', []],
    'AllowanceReasonCode' => ['UNCL5189', 'name', ['60' => 'ManufacturersConsumerDiscount']],
    'ChargeReasonCode' => ['UNCL7161', 'code', []],
    'ItemClassificationScheme' => ['UNCL7143', 'code', []],
    'InvoicePeriodDescriptionCode' => ['UNCL2005', 'name', []],
    'MimeCode' => ['MimeCode', 'name', [
        'application/pdf' => 'Pdf',
        'application/vnd.oasis.opendocument.spreadsheet' => 'Ods',
        'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet' => 'Xlsx',
        'image/jpeg' => 'Jpeg',
        'image/png' => 'Png',
        'text/csv' => 'Csv',
    ]],
];

foreach ($enums as $enum => [$list, $style, $overrides]) {
    writeEnum($root.'/src/Code/'.$enum.'.php', $enum, $list, $style, $overrides, readCodes("{$spec}/structure/codelist/{$list}.xml"));
}

$paths = [];

foreach (['Invoice' => 'ubl-invoice', 'CreditNote' => 'ubl-creditnote'] as $document => $file) {
    $structure = loadXml("{$spec}/structure/syntax/{$file}.xml");
    $paths[$document] = [];

    collectPaths($structure->Document, '', "{$spec}/structure/syntax", $paths[$document]);
}

writeSyntaxPaths($root.'/tests/Fixtures/syntax-paths.php', $paths);

/**
 * Downloads and unpacks the specification once, returning its directory.
 */
function fetchSpec(string $directory, string $version): string
{
    $target = "{$directory}/{$version}";

    if (is_dir("{$target}/structure")) {
        return $target;
    }

    if (! is_dir($directory) && ! mkdir($directory, recursive: true)) {
        throw new RuntimeException("Could not create {$directory}.");
    }

    $archive = "{$directory}/{$version}.zip";
    $contents = file_get_contents("https://github.com/OpenPEPPOL/peppol-bis-invoice-3/archive/refs/tags/{$version}.zip");

    if ($contents === false || file_put_contents($archive, $contents) === false) {
        throw new RuntimeException("Could not download the {$version} specification.");
    }

    $zip = new ZipArchive;

    if ($zip->open($archive) !== true || ! $zip->extractTo($directory) || ! $zip->close()) {
        throw new RuntimeException("Could not unpack {$archive}.");
    }

    if (! rename("{$directory}/peppol-bis-invoice-3-{$version}", $target)) {
        throw new RuntimeException("Could not move the specification to {$target}.");
    }

    return $target;
}

function loadXml(string $file): SimpleXMLElement
{
    $xml = simplexml_load_file($file);

    if ($xml === false) {
        throw new RuntimeException("Could not read {$file}.");
    }

    return $xml;
}

/**
 * @return array<string, string> code => name
 */
function readCodes(string $file): array
{
    $codes = [];

    foreach (loadXml($file)->Code as $code) {
        $codes[trim((string) $code->Id)] = trim((string) preg_replace('/\s+/', ' ', (string) $code->Name));
    }

    return $codes;
}

function caseName(string $code, string $name, string $style): string
{
    $case = match ($style) {
        'name' => str_replace(' ', '', ucwords(strtolower(trim((string) preg_replace('/[^A-Za-z0-9]+/', ' ', str_replace("'", '', $name)))))),
        'code' => $code,
        'underscore' => trim((string) preg_replace('/[^A-Za-z0-9]+/', '_', $code), '_'),
        default => $style.$code,
    };

    if (preg_match('/^[A-Za-z_][A-Za-z0-9_]*$/', $case) !== 1) {
        throw new RuntimeException("Code \"{$code}\" needs an override, \"{$case}\" is not a valid case name.");
    }

    return $case;
}

/**
 * @param  array<int|string, string>  $overrides
 * @param  array<int|string, string>  $codes
 */
function writeEnum(string $file, string $enum, string $list, string $style, array $overrides, array $codes): void
{
    $cases = [];

    foreach ($codes as $code => $name) {
        $code = (string) $code;
        $case = $overrides[$code] ?? caseName($code, $name, $style);

        if (isset($cases[$case])) {
            throw new RuntimeException("{$enum} has two codes named {$case}.");
        }

        $comment = $name === $code ? '' : '    /** '.str_replace('*/', '* /', $name)." */\n";
        $cases[$case] = $comment."    case {$case} = ".var_export($code, true).';';
    }

    $version = SPEC_VERSION;
    $body = implode("\n", $cases);

    file_put_contents($file, <<<PHP
    <?php

    namespace Knppy\\Ubl\\Code;

    /**
     * Code list {$list} of Peppol BIS Billing {$version}.
     *
     * Generated by tools/generate.php, do not edit by hand.
     */
    enum {$enum}: string
    {
    {$body}
    }

    PHP);
}

/**
 * Collects every element and attribute path with its cardinality, following includes.
 *
 * @param  array<string, string>  $paths
 */
function collectPaths(SimpleXMLElement $node, string $prefix, string $directory, array &$paths): void
{
    foreach ($node->children() as $child) {
        if ($child->getName() === 'Include') {
            $included = loadXml($directory.'/'.trim((string) $child));

            if ($included->getName() === 'Element') {
                collectElement($included, $prefix, $directory, $paths);
            } else {
                collectPaths($included, $prefix, $directory, $paths);
            }
        } elseif ($child->getName() === 'Element') {
            collectElement($child, $prefix, $directory, $paths);
        }
    }
}

/**
 * @param  array<string, string>  $paths
 */
function collectElement(SimpleXMLElement $element, string $prefix, string $directory, array &$paths): void
{
    $path = $prefix.trim((string) $element->Term);
    $paths[$path] = (string) $element['cardinality'] ?: '1..1';

    foreach ($element->Attribute as $attribute) {
        $paths[$path.'/@'.trim((string) $attribute->Term)] = (string) $attribute['usage'] === 'Optional' ? '0..1' : '1..1';
    }

    collectPaths($element, $path.'/', $directory, $paths);
}

/**
 * @param  array<string, array<string, string>>  $documents
 */
function writeSyntaxPaths(string $file, array $documents): void
{
    $body = '';

    foreach ($documents as $document => $paths) {
        $body .= "    '{$document}' => [\n";

        foreach ($paths as $path => $cardinality) {
            $body .= "        '{$path}' => '{$cardinality}',\n";
        }

        $body .= "    ],\n";
    }

    file_put_contents($file, <<<PHP
    <?php

    // Generated by tools/generate.php, do not edit by hand.

    return [
    {$body}];

    PHP);
}
