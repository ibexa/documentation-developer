---
description: CatalogStatus Search Criterion
month_change: true
---

# CatalogStatus Criterion

The [`CatalogStatus` Search Criterion](/api/php_api/php_api_reference/classes/Ibexa-Contracts-ProductCatalog-Values-Catalog-Query-Criterion-CatalogStatus.html) searches for catalogs by their status.

## Arguments

- `status` - string representing the catalog status: `draft`, `published`, or `archived`
- (optional) `operator` - one of the `FieldValueCriterion::COMPARISON_*` constants, default `COMPARISON_EQ`

## Example

### PHP

``` php
use Ibexa\Contracts\ProductCatalog\Values\Catalog\CatalogQuery;
use Ibexa\Contracts\ProductCatalog\Values\Catalog\Query\Criterion\CatalogStatus;

$query = new CatalogQuery(
    new CatalogStatus('published')
);
```

### REST API

=== "XML"

    ```xml
    <CatalogQuery>
        <Query>
            <CatalogStatusCriterion>published</CatalogStatusCriterion>
        </Query>
    </CatalogQuery>
    ```

=== "JSON"

    ```json
    {
        "CatalogQuery": {
            "Query": {
                "CatalogStatusCriterion": "published"
            }
        }
    }
    ```
