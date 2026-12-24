---
description: Catalog CatalogId Sort Clause
month_change: true
---

# Catalog CatalogId Sort Clause

The [`CatalogId` Sort Clause](/api/php_api/php_api_reference/classes/Ibexa-Contracts-ProductCatalog-Values-Catalog-Query-SortClause-CatalogId.html) sorts search results by catalog ID.

## Arguments

- (optional) `sortDirection` - `CatalogId` constant, either `CatalogId::SORT_ASC` or `CatalogId::SORT_DESC`

## Example

``` php
use Ibexa\Contracts\ProductCatalog\Values\Catalog\CatalogQuery;
use Ibexa\Contracts\ProductCatalog\Values\Catalog\Query\Criterion\CatalogStatus;
use Ibexa\Contracts\ProductCatalog\Values\Catalog\Query\SortClause\CatalogId;

$query = new CatalogQuery(
    new CatalogStatus('published'),
    [
        new CatalogId(CatalogId::SORT_DESC),
    ]
);
```
