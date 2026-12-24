---
description: Catalog Search Criteria
month_change: true
---

# Catalog Search Criteria reference

Catalog Search Criteria are only supported by [Catalog Search (`CatalogServiceInterface::findCatalogs`)](catalog_api.md#find-catalogs).

With these Criteria you can filter catalogs by their identifier, name, or status.
To combine them, use the `LogicalAnd` and `LogicalOr` Criteria from the `Ibexa\Contracts\CoreSearch\Values\Query\Criterion` namespace.

To search for products based on a catalog, use the catalog's product query, as described in [Get products in catalog](catalog_api.md#get-products-in-catalog).

## Catalog Search Criteria

|Search Criterion|Search based on|
|-----|-----|
|[CatalogIdentifier](catalogidentifier_criterion.md)|Catalog identifier|
|[CatalogName](catalogname_criterion.md)|Catalog name|
|[CatalogStatus](catalogstatus_criterion.md)|Catalog status|
