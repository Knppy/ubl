<?php

use Knppy\Ubl\Basic\BinaryObject;
use Knppy\Ubl\Basic\Identifier;
use Knppy\Ubl\Basic\Quantity;
use Knppy\Ubl\Code\ElectronicAddressScheme;
use Knppy\Ubl\Code\MimeCode;
use Knppy\Ubl\Code\UnitCode;

it('stores the value of a scheme or unit code enum', function () {
    expect(new Identifier('1', ElectronicAddressScheme::Eas0106)->schemeId)->toBe('0106')
        ->and(new Quantity(1, UnitCode::Hour)->unitCode)->toBe('HUR')
        ->and(new Quantity(1, 'XZZ')->unitCode)->toBe('XZZ');
});

it('base64 encodes the contents of a file', function () {
    expect(BinaryObject::fromContents('a,b', MimeCode::Csv, 'a.csv')->content)->toBe(base64_encode('a,b'));
});
