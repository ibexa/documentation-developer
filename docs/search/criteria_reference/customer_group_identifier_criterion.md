---
description: Customer Group CustomerGroupIdentifier Search Criterion
month_change: true
---

# Customer Group CustomerGroupIdentifier Criterion

The [`CustomerGroupIdentifier` Search Criterion](/api/php_api/php_api_reference/classes/Ibexa-Contracts-ProductCatalog-Values-CustomerGroup-Query-Criterion-CustomerGroupIdentifier.html) searches for customer groups based on their identifier.

## Arguments

- `identifier` - string representing the customer group identifier
- (optional) `operator` - one of the `FieldValueCriterion::COMPARISON_*` constants, default `COMPARISON_EQ`

## Example

### PHP

``` php
use Ibexa\Contracts\ProductCatalog\Values\CustomerGroup\CustomerGroupQuery;
use Ibexa\Contracts\ProductCatalog\Values\CustomerGroup\Query\Criterion\CustomerGroupIdentifier;

$query = new CustomerGroupQuery(
    new CustomerGroupIdentifier('wholesale')
);
```
