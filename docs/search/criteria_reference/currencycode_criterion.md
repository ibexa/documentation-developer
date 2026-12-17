---
description: CurrencyCode Search Criterion
---

# CurrencyCode Criterion

The [`CurrencyCodeCriterion` Search Criterion](/api/php_api/php_api_reference/classes/Ibexa-Contracts-ProductCatalog-Values-Currency-Query-Criterion-CurrencyCodeCriterion.html) searches for currencies by their codes.

## Arguments

- `code` - string representing the currency code
- (optional) `operator` - one of the `FieldValueCriterion::COMPARISON_*` constants, default `COMPARISON_EQ`

## Example

### PHP

``` php
use Ibexa\Contracts\ProductCatalog\Values\Currency\CurrencyQuery;
use Ibexa\Contracts\ProductCatalog\Values\Currency\Query\Criterion\CurrencyCodeCriterion;

$query = new CurrencyQuery(
    new CurrencyCodeCriterion('EUR')
);
```
