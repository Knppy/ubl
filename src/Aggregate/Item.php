<?php

namespace Knppy\Ubl\Aggregate;

final readonly class Item
{
    /**
     * @param  list<CommodityClassification>  $commodityClassifications
     * @param  list<AdditionalItemProperty>  $additionalItemProperties
     */
    public function __construct(
        public string $name,
        public ClassifiedTaxCategory $classifiedTaxCategory,
        public ?string $description = null,
        public ?BuyersItemIdentification $buyersItemIdentification = null,
        public ?SellersItemIdentification $sellersItemIdentification = null,
        public ?StandardItemIdentification $standardItemIdentification = null,
        public ?Country $originCountry = null,
        public array $commodityClassifications = [],
        public array $additionalItemProperties = [],
    ) {}
}
