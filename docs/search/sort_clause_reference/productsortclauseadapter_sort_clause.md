---
description: ProductSortClauseAdapter Sort Clause
month_change: true
---

# ProductSortClauseAdapter Sort Clause

The [`ProductSortClauseAdapter` Sort Clause](/api/php_api/php_api_reference/classes/Ibexa-Contracts-ProductCatalog-Values-Content-Query-SortClause-ProductSortClauseAdapter.html) wraps a [Product Sort Clause](product_sort_clauses.md),
so that you can use it to sort content items or locations that represent products.

## Arguments

- `sortClause` - [`SortClause`](/api/php_api/php_api_reference/classes/Ibexa-Contracts-ProductCatalog-Values-Product-Query-SortClause.html) object representing the Product Sort Clause to wrap, with its own sort direction

## Limitations

The `ProductSortClauseAdapter` Sort Clause isn't available in [Repository filtering](search_api.md#repository-filtering).

The support of the wrapped Product Sort Clause depends on the search engine.

## Example

``` php
use Ibexa\Contracts\Core\Repository\Values\Content\Query;
use Ibexa\Contracts\ProductCatalog\Values\Content\Query\Criterion\IsProductBased;
use Ibexa\Contracts\ProductCatalog\Values\Content\Query\SortClause\ProductSortClauseAdapter;
use Ibexa\Contracts\ProductCatalog\Values\Product\Query\SortClause\ProductName;

$query = new Query();
$query->query = new IsProductBased();
$query->sortClauses = [
    new ProductSortClauseAdapter(
        new ProductName(ProductName::SORT_ASC)
    ),
];
```
