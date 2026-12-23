<?php

namespace Knppy\Ubl;

use DateTimeImmutable;
use Knppy\Ubl\Aggregate\AdditionalDocumentReference;
use Knppy\Ubl\Aggregate\AllowanceCharge;
use Knppy\Ubl\Aggregate\BillingReference;
use Knppy\Ubl\Aggregate\CreditNoteLine;
use Knppy\Ubl\Aggregate\CustomerParty;
use Knppy\Ubl\Aggregate\Delivery;
use Knppy\Ubl\Aggregate\DocumentReference;
use Knppy\Ubl\Aggregate\InvoiceLine;
use Knppy\Ubl\Aggregate\InvoicePeriod;
use Knppy\Ubl\Aggregate\LegalMonetaryTotal;
use Knppy\Ubl\Aggregate\OrderReference;
use Knppy\Ubl\Aggregate\PayeeParty;
use Knppy\Ubl\Aggregate\PaymentMeans;
use Knppy\Ubl\Aggregate\PaymentTerms;
use Knppy\Ubl\Aggregate\SupplierParty;
use Knppy\Ubl\Aggregate\TaxRepresentativeParty;
use Knppy\Ubl\Aggregate\TaxTotal;
use Knppy\Ubl\Code\CurrencyCode;
use Knppy\Ubl\Code\ProfileId;

/**
 * What an invoice and a credit note have in common.
 */
interface BillingDocument
{
    public string $id { get; }

    public DateTimeImmutable $issueDate { get; }

    public CurrencyCode $documentCurrencyCode { get; }

    public SupplierParty $accountingSupplierParty { get; }

    public CustomerParty $accountingCustomerParty { get; }

    /** @var list<TaxTotal> */
    public array $taxTotals { get; }

    public LegalMonetaryTotal $legalMonetaryTotal { get; }

    public string $customizationId { get; }

    public ProfileId $profileId { get; }

    public ?string $note { get; }

    public ?DateTimeImmutable $taxPointDate { get; }

    public ?CurrencyCode $taxCurrencyCode { get; }

    public ?string $accountingCost { get; }

    public ?string $buyerReference { get; }

    public ?InvoicePeriod $invoicePeriod { get; }

    public ?OrderReference $orderReference { get; }

    /** @var list<BillingReference> */
    public array $billingReferences { get; }

    public ?DocumentReference $despatchDocumentReference { get; }

    public ?DocumentReference $receiptDocumentReference { get; }

    public ?DocumentReference $originatorDocumentReference { get; }

    public ?DocumentReference $contractDocumentReference { get; }

    /** @var list<AdditionalDocumentReference> */
    public array $additionalDocumentReferences { get; }

    public ?PayeeParty $payeeParty { get; }

    public ?TaxRepresentativeParty $taxRepresentativeParty { get; }

    public ?Delivery $delivery { get; }

    /** @var list<PaymentMeans> */
    public array $paymentMeans { get; }

    public ?PaymentTerms $paymentTerms { get; }

    /** @var list<AllowanceCharge> */
    public array $allowanceCharges { get; }

    /**
     * @return list<InvoiceLine>|list<CreditNoteLine>
     */
    public function lines(): array;
}
