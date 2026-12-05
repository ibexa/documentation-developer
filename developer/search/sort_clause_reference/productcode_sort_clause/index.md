# ProductCode Sort Clause

ProductCode Sort Clause

The `ProductCode` Sort Clause sorts search results by the product code.

## Arguments

- (optional) `sortDirection` - Query or LocationQuery constant, either `Query::SORT_ASC` or `Query::SORT_DESC`

## Example

```php
use Ibexa\Contracts\ProductCatalog\Values\Product\ProductQuery;
use Ibexa\Contracts\ProductCatalog\Values\Product\Query\SortClause\ProductCode;

$query = new ProductQuery(
    null,
    null,
    [
        new ProductCode(),
    ]
);
```
