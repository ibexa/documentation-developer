---
description: Currency CurrencyCode Sort Clause
month_change: true
---

# Currency CurrencyCode Sort Clause

The [`CurrencyCode` Sort Clause](/api/php_api/php_api_reference/classes/Ibexa-Contracts-ProductCatalog-Values-Currency-Query-SortClause-CurrencyCode.html) sorts search results by currency code.

## Arguments

- (optional) `sortDirection` - `CurrencyCode` constant, either `CurrencyCode::SORT_ASC` or `CurrencyCode::SORT_DESC`

## Example

``` php
use Ibexa\Contracts\ProductCatalog\Values\Currency\CurrencyQuery;
use Ibexa\Contracts\ProductCatalog\Values\Currency\Query\Criterion\IsCurrencyEnabledCriterion;
use Ibexa\Contracts\ProductCatalog\Values\Currency\Query\SortClause\CurrencyCode;

$query = new CurrencyQuery(
    new IsCurrencyEnabledCriterion(),
    [
        new CurrencyCode(CurrencyCode::SORT_ASC),
    ]
);
```
