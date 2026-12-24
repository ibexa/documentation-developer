---
description: Shipping Method ShippingMethodIdentifier Search Criterion
month_change: true
---

# Shipping Method ShippingMethodIdentifier Criterion

The [`ShippingMethodIdentifier` Search Criterion](/api/php_api/php_api_reference/classes/Ibexa-Contracts-Shipping-Value-ShippingMethod-Query-Criterion-ShippingMethodIdentifier.html) searches for shipping methods based on their identifier.

## Arguments

- `identifier` - string or array of strings representing the shipping method identifier(s)

## Example

### PHP

``` php
use Ibexa\Contracts\Shipping\Value\ShippingMethod\Query\Criterion\ShippingMethodIdentifier;
use Ibexa\Contracts\Shipping\Value\ShippingMethod\ShippingMethodQuery;

$query = new ShippingMethodQuery(
    new ShippingMethodIdentifier(['standard', 'express'])
);
```
