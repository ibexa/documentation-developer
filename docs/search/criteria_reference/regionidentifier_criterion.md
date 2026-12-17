---
description: RegionIdentifier Search Criterion
month_change: true
---

# RegionIdentifier Criterion

The [`RegionIdentifierCriterion` Search Criterion](/api/php_api/php_api_reference/classes/Ibexa-Contracts-ProductCatalog-Values-Region-Query-Criterion-RegionIdentifierCriterion.html) searches for regions by their identifiers.

## Arguments

- `value` - string representing the region identifier, or array of strings with the `COMPARISON_IN` or `COMPARISON_NIN` operator
- (optional) `operator` - one of the `FieldValueCriterion::COMPARISON_*` constants, default `COMPARISON_EQ`

The default operator is `COMPARISON_EQ`, even when you pass an array.
To search for several identifiers, pass the `COMPARISON_IN` operator explicitly.

The comparison is case-sensitive.

## Examples

### PHP

``` php
use Ibexa\Contracts\ProductCatalog\Values\Region\Query\Criterion\RegionIdentifierCriterion;
use Ibexa\Contracts\ProductCatalog\Values\Region\RegionQuery;

$query = new RegionQuery(
    new RegionIdentifierCriterion('poland')
);
```

``` php
use Ibexa\Contracts\CoreSearch\Values\Query\Criterion\FieldValueCriterion;
use Ibexa\Contracts\ProductCatalog\Values\Region\Query\Criterion\RegionIdentifierCriterion;
use Ibexa\Contracts\ProductCatalog\Values\Region\RegionQuery;

$query = new RegionQuery(
    new RegionIdentifierCriterion(['poland', 'germany'], FieldValueCriterion::COMPARISON_IN)
);
```
