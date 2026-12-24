---
description: Shipping Method ShippingMethodRegion Search Criterion
month_change: true
---

# Shipping Method ShippingMethodRegion Criterion

The [`ShippingMethodRegion` Search Criterion](/api/php_api/php_api_reference/classes/Ibexa-Contracts-Shipping-Value-ShippingMethod-Query-Criterion-ShippingMethodRegion.html) searches for shipping methods based on the region where they're available.

## Arguments

- `region` - `RegionInterface` object representing the region
- (optional) `operator` - one of the `FieldValueCriterion::COMPARISON_*` constants, default `COMPARISON_EQ`

## Example

### PHP

``` php
use Ibexa\Contracts\ProductCatalog\RegionServiceInterface;
use Ibexa\Contracts\Shipping\Value\ShippingMethod\Query\Criterion\ShippingMethodRegion;
use Ibexa\Contracts\Shipping\Value\ShippingMethod\ShippingMethodQuery;

/** @var RegionServiceInterface $regionService */
$region = $regionService->getRegion('default');

$query = new ShippingMethodQuery(
    new ShippingMethodRegion($region)
);
```
