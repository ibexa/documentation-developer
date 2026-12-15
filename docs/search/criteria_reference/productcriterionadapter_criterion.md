---
description: ProductCriterionAdapter Search Criterion
month_change: true
---

# ProductCriterionAdapter Criterion

The [`ProductCriterionAdapter` Search Criterion](/api/php_api/php_api_reference/classes/Ibexa-Contracts-ProductCatalog-Values-Content-Query-Criterion-ProductCriterionAdapter.html) wraps a [Product Search Criterion](product_search_criteria.md),
so that you can use it to search for content items or locations that represent products.

## Arguments

- `criterion` - [`CriterionInterface`](/api/php_api/php_api_reference/classes/Ibexa-Contracts-ProductCatalog-Values-Product-Query-CriterionInterface.html) object representing the Product Search Criterion to wrap

## Limitations

The `ProductCriterionAdapter` Criterion isn't available in [Repository filtering](search_api.md#repository-filtering).

The support of the wrapped Product Search Criterion depends on the search engine.

## Example

### PHP

``` php
use Ibexa\Contracts\Core\Repository\Values\Content\Query;
use Ibexa\Contracts\ProductCatalog\Values\Content\Query\Criterion\ProductCriterionAdapter;
use Ibexa\Contracts\ProductCatalog\Values\Product\Query\Criterion;

$query = new Query();
$query->query = new ProductCriterionAdapter(
    new Criterion\LogicalAnd([
        new Criterion\ColorAttribute('color', ['red', 'blue']),
        new Criterion\IntegerAttribute('size', 42),
    ])
);
```

You can also use it to filter product variants by attributes with [`ProductVariantQuery`](product_api.md#product-variants).
