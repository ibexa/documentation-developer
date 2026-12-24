---
description: BasePriceRange Search Criterion
month_change: true
---

# BasePriceRange Criterion

The [`BasePriceRange` Search Criterion](/api/php_api/php_api_reference/classes/Ibexa-Contracts-ProductCatalog-Values-Product-Query-Criterion-BasePriceRange.html) searches for products by their base price within a defined range.

## Arguments

- (optional) `min` - a `Money\Money` object representing the minimum price, inclusive
- (optional) `max` - a `Money\Money` object representing the maximum price, inclusive

You must provide at least one of `min` or `max`.
When you provide both, they must use the same currency.

## Limitations

The `BasePriceRange` Criterion isn't available in the Legacy Search engine.

## Example

### PHP

``` php
use Ibexa\Contracts\ProductCatalog\Values\Product\ProductQuery;
use Ibexa\Contracts\ProductCatalog\Values\Product\Query\Criterion\BasePriceRange;
use Money\Money;

$query = new ProductQuery(
    null,
    new BasePriceRange(
        Money::EUR(10000),
        Money::EUR(20000)
    )
);
```

``` php
use Ibexa\Contracts\ProductCatalog\Values\Product\ProductQuery;
use Ibexa\Contracts\ProductCatalog\Values\Product\Query\Criterion\BasePriceRange;
use Money\Money;

$query = new ProductQuery(
    null,
    new BasePriceRange(
        null,
        Money::EUR(5000)
    )
);
```
