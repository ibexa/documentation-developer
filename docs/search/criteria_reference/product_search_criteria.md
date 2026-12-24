---
description: Product Search Criteria
page_type: reference
month_change: false
---

# Product Search Criteria reference

Product Search Criteria are supported by [product and product variant search](product_api.md#products) with the following methods:

- `ProductServiceInterface::findProducts()`
- `ProductServiceInterface::findProductVariants()`
- `ProductServiceInterface::findVariants()`

Search Criterion let you filter product by specific attributes, for example, color, availability, or price.

## Product Search Criteria

To query for products coming from [[= pim_product_name =]], see [[[= pim_product_name =]] Search API](/product_catalog/quable/quable_api.md#search-for-products) for details about the integration.

|Search Criterion|Search based on|Local product catalog|[[= pim_product_name =]]|
|-----|-----|-----|-----|
|[AttributeGroupIdentifier](attributegroupidentifier_criterion.md)|Value of product's attribute group identifier| &#10004;| |
|[AttributeName](attributename_criterion.md)|Value of product's attribute name| &#10004;| |
|[BasePrice](baseprice_criterion.md)|Product's base price| &#10004;| |
|[BasePriceRange](basepricerange_criterion.md)|Product's base price within a range| &#10004;| |
|[CheckboxAttribute](checkboxattribute_criterion.md)|Value of product's checkbox attribute| &#10004;| |
|[ColorAttribute](colorattribute_criterion.md)|Value of product's color attribute| &#10004;| |
|[CreatedAt](createdat_criterion.md)|Date and time when product was created| &#10004;| &#10004;|
|[CreatedAtRange](createdatrange_criterion.md)|Date and time range when product was created| &#10004;| |
|[CustomPrice](customprice_criterion.md)|Product's custom price| &#10004;| |
|[DateTimeAttribute](datetimeattribute_criterion.md)|Value of product's date and time attribute| &#10004;| |
|[DateTimeAttributeRange](datetimeattributerange_criterion.md)|Value of product's date and time attribute and given time range| &#10004;| |
|[FloatAttribute](floatattribute_criterion.md)|Value of product's float attribute| &#10004;| |
|[FloatAttributeRange](floatattributerange_criterion.md)|Value of product's float attribute| &#10004;| |
|[IntegerAttribute](integerattribute_criterion.md)|Value of product's integer attribute| &#10004;| |
|[IntegerAttributeRange](integerattributerange_criterion.md)|Value of product's integer attribute| &#10004;| |
|[IsVirtual](isvirtual_criterion.md)|Product type (virtual or physical)| &#10004;| |
|[LogicalAnd](logicaland_criterion.md)|Composite criterion to group multiple criteria using the AND condition| &#10004;| &#10004;|
|[LogicalNot](logicalnot_criterion.md)|Composite criterion to negate a criterion| &#10004;| |
|[LogicalOr](logicalor_criterion.md)|Composite criterion to group multiple criteria using the OR condition| &#10004;| |
|[MatchAll](matchall_criterion.md)|All products| &#10004;| &#10004;|
|[MatchNone](matchnone_criterion.md)|No products| &#10004;| |
|[ProductAvailability](productavailability_criterion.md)|Product's availability| &#10004;| |
|[ProductCategory](productcategory_criterion.md)|Product category assigned to product| &#10004;| &#10004;|
|[ProductCategorySubtree](productcategorysubtree_criterion.md)|Product category subtree assigned to product| &#10004;| &#10004;|
|[ProductCode](productcode_criterion.md)|Product's code| &#10004;| &#10004;|
|[ProductName](productname_criterion.md)|Product's name| &#10004;| &#10004;|
|[ProductStock](productstock_criterion.md)|Product's numerical stock| &#10004;| |
|[ProductStockRange](productstockrange_criterion.md)|Product's numerical stock| &#10004;| |
|[ProductType](producttype_criterion.md)|Product type| &#10004;| &#10004;|
|[RangeMeasurementAttributeMaximum](rangemeasurementattributemaximum_criterion.md)|Maximum value of product's measurement range attribute| &#10004;| |
|[RangeMeasurementAttributeMinimum](rangemeasurementattributeminimum_criterion.md)|Minimum value of product's measurement range attribute| &#10004;| |
|[SelectionAttribute](selectionattribute_criterion.md)|Value of product's selection attribute| &#10004;| |
|[SimpleMeasurementAttribute](simplemeasurementattribute_criterion.md)|Value of product's single measurement attribute| &#10004;| |
|[SymbolAttribute](symbolattribute_criterion.md)|Value of product's symbol attribute| &#10004;| |
|[UpdatedAt](updated_at_criterion.md)|Product modification date| &#10004;| &#10004;|
|[UpdatedAtRange](updated_at_range_criterion.md)|Product modification date range| &#10004;| |

## Combine Product and Catalog Search Criteria

No product Search Criterion matches products based on the catalog they belong to.
A catalog doesn't contain a list of products: it stores product Search Criteria, and its products are the ones that match them.
To get those Criteria, use [`CatalogInterface::getQuery()`](/api/php_api/php_api_reference/classes/Ibexa-Contracts-ProductCatalog-Values-CatalogInterface.html#method_getQuery).

To search for products within a catalog, combine the catalog's Criteria with your own by using the `LogicalAnd` Criterion.
For an example with a single catalog, see [Get products in catalog](catalog_api.md#get-products-in-catalog).

To search for products within several catalogs, first find the catalogs with [Catalog Search Criteria](catalog_search_criteria.md).
Then, combine their Criteria with the `LogicalOr` Criterion.
If no catalog matches, don't run the product search: a `LogicalOr` Criterion with no Criteria isn't supported.

The following example finds the products whose name starts with "Standing" in published catalogs whose name starts with "Acme":

```php
use Ibexa\Contracts\CoreSearch\Values\Query\Criterion\FieldValueCriterion;
use Ibexa\Contracts\CoreSearch\Values\Query\Criterion\LogicalAnd;
use Ibexa\Contracts\ProductCatalog\CatalogServiceInterface;
use Ibexa\Contracts\ProductCatalog\ProductServiceInterface;
use Ibexa\Contracts\ProductCatalog\Values\Catalog\CatalogQuery;
use Ibexa\Contracts\ProductCatalog\Values\Catalog\Query\Criterion\CatalogName;
use Ibexa\Contracts\ProductCatalog\Values\Catalog\Query\Criterion\CatalogStatus;
use Ibexa\Contracts\ProductCatalog\Values\Product\ProductQuery;
use Ibexa\Contracts\ProductCatalog\Values\Product\Query\Criterion;

// ...

/** @var CatalogServiceInterface $catalogService */
$catalogs = $catalogService->findCatalogs(new CatalogQuery(
    new LogicalAnd(
        new CatalogStatus('published'),
        new CatalogName('Acme', FieldValueCriterion::COMPARISON_STARTS_WITH)
    )
));

$catalogCriteria = [];
foreach ($catalogs as $catalog) {
    $catalogCriteria[] = $catalog->getQuery();
}

if ($catalogCriteria !== []) {
    /** @var ProductServiceInterface $productService */
    $products = $productService->findProducts(new ProductQuery(
        null,
        new Criterion\LogicalAnd([
            new Criterion\LogicalOr($catalogCriteria),
            new Criterion\ProductName('Standing*'),
        ])
    ));
}
```

Notice that the [`ProductQuery`](/api/php_api/php_api_reference/classes/Ibexa-Contracts-ProductCatalog-Values-Product-ProductQuery.html#method___construct) doesn't use a filter (first argument) but a query (second argument).
