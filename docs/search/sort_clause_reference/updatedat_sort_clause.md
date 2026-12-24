---
description: UpdatedAt Sort Clause
month_change: true
---

# UpdatedAt Sort Clause

The [`UpdatedAt` Sort Clause](/api/php_api/php_api_reference/classes/Ibexa-Contracts-ProductCatalog-Values-Product-Query-SortClause-UpdatedAt.html) sorts search results by the date and time of the last update of a product.

## Arguments

- (optional) `sortDirection` - `UpdatedAt` constant, either `UpdatedAt::SORT_ASC` or `UpdatedAt::SORT_DESC`

## Example

``` php
use Ibexa\Contracts\ProductCatalog\Values\Product\ProductQuery;
use Ibexa\Contracts\ProductCatalog\Values\Product\Query\SortClause\UpdatedAt;

$productQuery = new ProductQuery(
    null,
    null,
    [
        new UpdatedAt(
            UpdatedAt::SORT_DESC
        ),
    ]
);
```
