---
description: CatalogIdentifier Search Criterion
month_change: true
---

# CatalogIdentifier Criterion

The [`CatalogIdentifier` Search Criterion](/api/php_api/php_api_reference/classes/Ibexa-Contracts-ProductCatalog-Values-Catalog-Query-Criterion-CatalogIdentifier.html) searches for catalogs by their identifier.

## Arguments

- `identifier` - string representing the catalog identifier, or array of strings to search for catalogs with any of the given identifiers

## Example

### PHP

``` php
use Ibexa\Contracts\ProductCatalog\Values\Catalog\CatalogQuery;
use Ibexa\Contracts\ProductCatalog\Values\Catalog\Query\Criterion\CatalogIdentifier;

$query = new CatalogQuery(
    new CatalogIdentifier(['desk_promo', 'chair_promo'])
);
```

### REST API

=== "XML"

    ```xml
    <CatalogQuery>
        <Query>
            <CatalogIdentifierCriterion>catalog_1</CatalogIdentifierCriterion>
        </Query>
    </CatalogQuery>
    ```

=== "JSON"

    ```json
    {
        "CatalogQuery": {
            "Query": {
                "CatalogIdentifierCriterion": "catalog_1"
            }
        }
    }
    ```
