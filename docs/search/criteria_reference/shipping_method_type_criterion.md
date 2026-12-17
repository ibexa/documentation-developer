---
description: Shipping Method ShippingMethodType Search Criterion
month_change: true
---

# Shipping Method ShippingMethodType Criterion

The [`ShippingMethodType` Search Criterion](/api/php_api/php_api_reference/classes/Ibexa-Contracts-Shipping-Value-ShippingMethod-Query-Criterion-ShippingMethodType.html) searches for shipping methods based on their type.

## Arguments

- `type` - `ShippingMethodTypeInterface` object representing the shipping method type
- (optional) `operator` - one of the `FieldValueCriterion::COMPARISON_*` constants, default `COMPARISON_EQ`

## Example

### PHP

``` php
use Ibexa\Contracts\Shipping\Value\ShippingMethod\Query\Criterion\ShippingMethodType as ShippingMethodTypeCriterion;
use Ibexa\Contracts\Shipping\Value\ShippingMethod\ShippingMethodQuery;
use Ibexa\Shipping\Value\ShippingMethodType;

$query = new ShippingMethodQuery(
    new ShippingMethodTypeCriterion(
        new ShippingMethodType('flat_rate')
    )
);
```
