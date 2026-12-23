<?php

namespace Knppy\Ubl;

use DateTimeImmutable;
use Knppy\Ubl\Aggregate\AdditionalDocumentReference;
use Knppy\Ubl\Aggregate\AllowanceCharge;
use Knppy\Ubl\Aggregate\BillingReference;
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
use Knppy\Ubl\Aggregate\ProjectReference;
use Knppy\Ubl\Aggregate\SupplierParty;
use Knppy\Ubl\Aggregate\TaxRepresentativeParty;
use Knppy\Ubl\Aggregate\TaxTotal;
use Knppy\Ubl\Code\CurrencyCode;
use Knppy\Ubl\Code\InvoiceTypeCode;
use Knppy\Ubl\Code\ProfileId;

final readonly class Invoice implements BillingDocument
{
    /**
     * @param  list<TaxTotal>  $taxTotals  Two when the VAT accounting currency differs.
     * @param  list<InvoiceLine>  $invoiceLines  At least one.
     * @param  list<BillingReference>  $billingReferences
     * @param  list<AdditionalDocumentReference>  $additionalDocumentReferences
     * @param  list<PaymentMeans>  $paymentMeans
     * @param  list<AllowanceCharge>  $allowanceCharges  Document level.
     */
    public function __construct(
        public string $id,
        public DateTimeImmutable $issueDate,
        public CurrencyCode $documentCurrencyCode,
        public SupplierParty $accountingSupplierParty,
        public CustomerParty $accountingCustomerParty,
        public array $taxTotals,
        public LegalMonetaryTotal $legalMonetaryTotal,
        public array $invoiceLines,
        public string $customizationId = Peppol::CUSTOMIZATION_ID,
        public ProfileId $profileId = ProfileId::Billing,
        public ?DateTimeImmutable $dueDate = null,
        public InvoiceTypeCode $invoiceTypeCode = InvoiceTypeCode::CommercialInvoice,
        public ?string $note = null,
        public ?DateTimeImmutable $taxPointDate = null,
        public ?CurrencyCode $taxCurrencyCode = null,
        public ?string $accountingCost = null,
        public ?string $buyerReference = null,
        public ?InvoicePeriod $invoicePeriod = null,
        public ?OrderReference $orderReference = null,
        public array $billingReferences = [],
        public ?DocumentReference $despatchDocumentReference = null,
        public ?DocumentReference $receiptDocumentReference = null,
        public ?DocumentReference $originatorDocumentReference = null,
        public ?DocumentReference $contractDocumentReference = null,
        public array $additionalDocumentReferences = [],
        public ?ProjectReference $projectReference = null,
        public ?PayeeParty $payeeParty = null,
        public ?TaxRepresentativeParty $taxRepresentativeParty = null,
        public ?Delivery $delivery = null,
        public array $paymentMeans = [],
        public ?PaymentTerms $paymentTerms = null,
        public array $allowanceCharges = [],
    ) {}

    public function lines(): array
    {
        return $this->invoiceLines;
    }
}
