---
description: ProductStock Sort Clause
month_change: true
---

# ProductStock Sort Clause

The [`ProductStock` Sort Clause](/api/php_api/php_api_reference/classes/Ibexa-Contracts-ProductCatalog-Values-Product-Query-SortClause-ProductStock.html) sorts search results by the product's stock.

Products with infinite stock are ranked as higher values than products with finite stock (for example, with descending order they're returned first).

## Arguments

- (optional) `sortDirection` - `ProductStock` constant, either `ProductStock::SORT_ASC` or `ProductStock::SORT_DESC`

## Example

``` php
use Ibexa\Contracts\ProductCatalog\Values\Product\ProductQuery;
use Ibexa\Contracts\ProductCatalog\Values\Product\Query\SortClause\ProductStock;

$productQuery = new ProductQuery(
    null,
    null,
    [
        new ProductStock(
            ProductStock::SORT_DESC
        ),
    ]
);
```
