---
description: Shipping Method ShippingMethodName Search Criterion
month_change: true
---

# Shipping Method ShippingMethodName Criterion

The [`ShippingMethodName` Search Criterion](/api/php_api/php_api_reference/classes/Ibexa-Contracts-Shipping-Value-ShippingMethod-Query-Criterion-ShippingMethodName.html) searches for shipping methods based on their name.

## Arguments

- `name` - string representing the shipping method name
- (optional) `operator` - one of the `FieldValueCriterion::COMPARISON_*` constants, default `COMPARISON_EQ`

## Example

### PHP

``` php
use Ibexa\Contracts\CoreSearch\Values\Query\Criterion\FieldValueCriterion;
use Ibexa\Contracts\Shipping\Value\ShippingMethod\Query\Criterion\ShippingMethodName;
use Ibexa\Contracts\Shipping\Value\ShippingMethod\ShippingMethodQuery;

$query = new ShippingMethodQuery(
    new ShippingMethodName('Express', FieldValueCriterion::COMPARISON_STARTS_WITH)
);
```
