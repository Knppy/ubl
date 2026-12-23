# knppy/ubl

Data objects, code lists and totals calculation for [Peppol BIS Billing 3.0](https://docs.peppol.eu/poacc/billing/3.0/) e-invoices (release 3.1.0), based on UBL and EN 16931.

The package is framework-agnostic and does **not** read or write XML, and does **not** validate documents against the Peppol business rules. Serialization lives in a framework specific package; validate the resulting XML with the official Schematron.

## Requirements

PHP 8.4 or higher.

## Installation

```bash
composer require knppy/ubl
```

## Usage

```php
use Knppy\Ubl\Aggregate\Address;
use Knppy\Ubl\Aggregate\ClassifiedTaxCategory;
use Knppy\Ubl\Aggregate\Country;
use Knppy\Ubl\Aggregate\CustomerParty;
use Knppy\Ubl\Aggregate\InvoiceLine;
use Knppy\Ubl\Aggregate\Item;
use Knppy\Ubl\Aggregate\Party;
use Knppy\Ubl\Aggregate\PartyLegalEntity;
use Knppy\Ubl\Aggregate\PartyTaxScheme;
use Knppy\Ubl\Aggregate\PayeeFinancialAccount;
use Knppy\Ubl\Aggregate\PaymentMeans;
use Knppy\Ubl\Aggregate\Price;
use Knppy\Ubl\Aggregate\SupplierParty;
use Knppy\Ubl\Basic\Amount;
use Knppy\Ubl\Basic\Identifier;
use Knppy\Ubl\Basic\PaymentMeansCode;
use Knppy\Ubl\Basic\Quantity;
use Knppy\Ubl\Calculation\LineCalculator;
use Knppy\Ubl\Calculation\TotalsCalculator;
use Knppy\Ubl\Code\CountryCode;
use Knppy\Ubl\Code\CurrencyCode;
use Knppy\Ubl\Code\ElectronicAddressScheme;
use Knppy\Ubl\Code\IdentifierScheme;
use Knppy\Ubl\Code\PaymentMeansType;
use Knppy\Ubl\Code\UnitCode;
use Knppy\Ubl\Code\VatCategoryCode;
use Knppy\Ubl\Invoice;

$supplier = new SupplierParty(new Party(
    endpointId: new Identifier('12345678', ElectronicAddressScheme::Eas0106),
    postalAddress: new Address(new Country(CountryCode::NL), streetName: 'Dorpsstraat 1', cityName: 'Utrecht', postalZone: '3511 AA'),
    partyLegalEntity: new PartyLegalEntity('Acme B.V.', new Identifier('12345678', IdentifierScheme::Icd0106)),
    partyTaxSchemes: [new PartyTaxScheme('NL123456789B01')],
));

$customer = new CustomerParty(new Party(
    endpointId: new Identifier('87654321', ElectronicAddressScheme::Eas0106),
    postalAddress: new Address(new Country(CountryCode::NL), streetName: 'Markt 2', cityName: 'Delft', postalZone: '2611 GP'),
    partyLegalEntity: new PartyLegalEntity('Klant B.V.', new Identifier('87654321', IdentifierScheme::Icd0106)),
));

$quantity = new Quantity('7.5', UnitCode::Hour);
$price = new Price(new Amount('95.00', CurrencyCode::EUR));

$line = new InvoiceLine(
    id: '1',
    invoicedQuantity: $quantity,
    lineExtensionAmount: LineCalculator::lineExtensionAmount($quantity, $price),
    item: new Item('Consultancy', new ClassifiedTaxCategory(VatCategoryCode::StandardRate, 21)),
    price: $price,
);

$totals = TotalsCalculator::calculate(CurrencyCode::EUR, [$line]);

$invoice = new Invoice(
    id: '2026-0001',
    issueDate: new DateTimeImmutable('2026-12-23'),
    dueDate: new DateTimeImmutable('2027-01-22'),
    documentCurrencyCode: CurrencyCode::EUR,
    buyerReference: 'PO-4711',
    accountingSupplierParty: $supplier,
    accountingCustomerParty: $customer,
    paymentMeans: [new PaymentMeans(
        new PaymentMeansCode(PaymentMeansType::SepaCreditTransfer),
        paymentId: '2026-0001',
        payeeFinancialAccount: new PayeeFinancialAccount('NL91ABNA0417164300'),
    )],
    taxTotals: $totals->taxTotals,
    legalMonetaryTotal: $totals->legalMonetaryTotal,
    invoiceLines: [$line],
);
```

`CreditNote` works the same way, with `CreditNoteLine`, `creditedQuantity` and `creditNoteLines`. Both implement `BillingDocument`.

## How the objects map to UBL

| UBL | PHP |
| --- | --- |
| Element `cac:PartyLegalEntity` | Class `Aggregate\PartyLegalEntity` |
| Element `cbc:EndpointID` | Property `$endpointId` |
| Repeating element `cac:InvoiceLine` | List property `$invoiceLines` |

Where an element has a different shape depending on where it is used, there is a class per shape, such as `AllowanceCharge`, `LineAllowanceCharge` and `PriceAllowanceCharge`.

A serializer is responsible for the element order. Use named arguments when constructing objects, as the parameter order does not follow the document order.

## Numbers

All numbers are [`brick/math`](https://github.com/brick/math) `BigDecimal` values. Pass strings or integers, and declare `strict_types` so that PHP cannot silently convert a float.

The calculators round half up to two decimals. VAT is calculated per category and rate over the summed amount. For exempt categories pass the reason:

```php
use Knppy\Ubl\Calculation\VatExemption;
use Knppy\Ubl\Code\VatExemptionReasonCode;

TotalsCalculator::calculate(CurrencyCode::EUR, [$line], exemptions: [
    new VatExemption(VatCategoryCode::ReverseCharge, VatExemptionReasonCode::VATEX_EU_AE),
]);
```

## Development

The code list enums in `src/Code` and the element paths in `tests/Fixtures` are generated from the [OpenPeppol repository](https://github.com/OpenPEPPOL/peppol-bis-invoice-3). The tests also use its examples, so generate once before running them:

```bash
composer generate
composer test
composer analyse
composer format
```

To move to a newer release, change `SPEC_VERSION` in `tools/generate.php` and the path in `tests/Support/Specification.php`.

## License

The MIT License (MIT). See [LICENSE.md](LICENSE.md).
