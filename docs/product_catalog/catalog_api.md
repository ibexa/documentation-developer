---
description: Use PHP API to get information about and manage product catalogs.
---

# Catalog API

To get information about product catalogs and manage them, use `CatalogServiceInterface`.

## Get catalog

To get a single catalog, use `Ibexa\Contracts\ProductCatalog\CatalogServiceInterface::getCatalog()` and provide it with catalog ID, or `CatalogServiceInterface::getCatalogByIdentifier()` and pass the identifier:

``` php
[[= include_code('code_samples/api/product_catalog/src/Command/CatalogCommand.php', 78, 79, remove_indent=True) =]]
```

## Find catalogs

To search for catalogs, use [`CatalogServiceInterface::findCatalogs()`](/api/php_api/php_api_reference/classes/Ibexa-Contracts-ProductCatalog-CatalogServiceInterface.html#method_findCatalogs) and provide it with a [`CatalogQuery`](/api/php_api/php_api_reference/classes/Ibexa-Contracts-ProductCatalog-Values-Catalog-CatalogQuery.html).
The query takes a Search Criterion, a list of Sort Clauses, a limit, and an offset.

In the following example, you find published catalogs whose name starts with "Desk", newest first:

``` php
[[= include_code('code_samples/api/product_catalog/src/Command/CatalogCommand.php', 9, 10) =]]
[[= include_code('code_samples/api/product_catalog/src/Command/CatalogCommand.php', 14, 14) =]]
[[= include_code('code_samples/api/product_catalog/src/Command/CatalogCommand.php', 16, 18) =]]
[[= include_code('code_samples/api/product_catalog/src/Command/CatalogCommand.php', 21, 21) =]]

// ...

[[= include_code('code_samples/api/product_catalog/src/Command/CatalogCommand.php', 96, 108, remove_indent=True) =]]
```

For the list of available Criteria and Sort Clauses, see [Catalog Search Criteria reference](catalog_search_criteria.md) and [Catalog Sort Clauses reference](catalog_sort_clauses.md).

## Get products in catalog

To get products from a catalog, request the product query from the catalog object with `Ibexa\Contracts\ProductCatalog\Values\CatalogInterface::getQuery()`.
Then, create a new `ProductQuery` based on it and run a product search with `ProductServiceInterface::findProduct()`:

``` php
[[= include_code('code_samples/api/product_catalog/src/Command/CatalogCommand.php', 82, 87, remove_indent=True) =]]
```

## Create catalog

To create a catalog, you need to prepare a `CatalogCreateStruct` that contains: identifier, name, description, and Criteria for filtering products.
Then, pass this struct to `CatalogServiceInterface::createCatalog()`:

``` php
[[= include_code('code_samples/api/product_catalog/src/Command/CatalogCommand.php', 61, 75, remove_indent=True) =]]
```

## Update catalog

Use `CatalogServiceInterface::updateCatalog()` to update an existing catalog.
You must pass the catalog object and a `CatalogUpdateStruct` to the method.
In the following example, you update the catalog to publish it:

``` php
[[= include_code('code_samples/api/product_catalog/src/Command/CatalogCommand.php', 90, 93, remove_indent=True) =]]
```
