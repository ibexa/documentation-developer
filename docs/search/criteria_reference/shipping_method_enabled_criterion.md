---
description: Shipping Method IsShippingMethodEnabledCriterion Search Criterion
month_change: true
---

# Shipping Method IsShippingMethodEnabledCriterion Criterion

The [`IsShippingMethodEnabledCriterion` Search Criterion](/api/php_api/php_api_reference/classes/Ibexa-Contracts-Shipping-Value-ShippingMethod-Query-Criterion-IsShippingMethodEnabledCriterion.html) searches for shipping methods based on whether they're enabled or not.

## Arguments

- (optional) `enabled` - bool representing whether to search for enabled (default `true`) or disabled (`false`) shipping methods

## Example

### PHP

``` php
use Ibexa\Contracts\Shipping\Value\ShippingMethod\Query\Criterion\IsShippingMethodEnabledCriterion;
use Ibexa\Contracts\Shipping\Value\ShippingMethod\ShippingMethodQuery;

$query = new ShippingMethodQuery(
    new IsShippingMethodEnabledCriterion()
);
```
