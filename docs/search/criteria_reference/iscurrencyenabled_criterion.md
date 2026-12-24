---
description: IsCurrencyEnabledCriterion Search Criterion
---

# IsCurrencyEnabledCriterion Criterion

The [`IsCurrencyEnabledCriterion` Search Criterion](/api/php_api/php_api_reference/classes/Ibexa-Contracts-ProductCatalog-Values-Currency-Query-Criterion-IsCurrencyEnabledCriterion.html) searches for currencies that are enabled in the system.

## Arguments

- (optional) `enabled` - bool representing whether to search for enabled (default `true`),
or disabled Currencies (`false`)

## Example

### PHP

``` php
use Ibexa\Contracts\ProductCatalog\Values\Currency\CurrencyQuery;
use Ibexa\Contracts\ProductCatalog\Values\Currency\Query\Criterion\IsCurrencyEnabledCriterion;

$query = new CurrencyQuery(
    new IsCurrencyEnabledCriterion()
);
```
