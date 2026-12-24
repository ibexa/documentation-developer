---
description: CatalogName Search Criterion
month_change: true
---

# CatalogName Criterion

The [`CatalogName` Search Criterion](/api/php_api/php_api_reference/classes/Ibexa-Contracts-ProductCatalog-Values-Catalog-Query-Criterion-CatalogName.html) searches for catalogs by their name, in any language.

## Arguments

- `name` - string representing the catalog name
- (optional) `operator` - one of the `FieldValueCriterion::COMPARISON_*` constants, default `COMPARISON_EQ`

## Example

### PHP

``` php
use Ibexa\Contracts\CoreSearch\Values\Query\Criterion\FieldValueCriterion;
use Ibexa\Contracts\ProductCatalog\Values\Catalog\CatalogQuery;
use Ibexa\Contracts\ProductCatalog\Values\Catalog\Query\Criterion\CatalogName;

$query = new CatalogQuery(
    new CatalogName('Desk', FieldValueCriterion::COMPARISON_STARTS_WITH)
);
```

### REST API

=== "XML"

    ```xml
    <CatalogQuery>
        <Query>
            <CatalogNameCriterion>Furniture</CatalogNameCriterion>
        </Query>
    </CatalogQuery>
    ```

=== "JSON"

    ```json
    {
        "CatalogQuery": {
            "Query": {
                "CatalogNameCriterion": "Furniture"
            }
        }
    }
    ```
