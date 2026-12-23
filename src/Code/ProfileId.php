<?php

namespace Knppy\Ubl\Code;

/**
 * Business process of the document (BT-23).
 */
enum ProfileId: string
{
    case Billing = 'urn:fdc:peppol.eu:2017:poacc:billing:01:1.0';
    case BillingWithResponse = 'urn:peppol:bis:billing_with_response';
}
