---
description: Customer Group CustomerGroupName Search Criterion
month_change: true
---

# Customer Group CustomerGroupName Criterion

The [`CustomerGroupName` Search Criterion](/api/php_api/php_api_reference/classes/Ibexa-Contracts-ProductCatalog-Values-CustomerGroup-Query-Criterion-CustomerGroupName.html) searches for customer groups based on their name.

## Arguments

- `name` - string representing the customer group name
- (optional) `operator` - one of the `FieldValueCriterion::COMPARISON_*` constants, default `COMPARISON_EQ`

## Example

### PHP

``` php
use Ibexa\Contracts\CoreSearch\Values\Query\Criterion\FieldValueCriterion;
use Ibexa\Contracts\ProductCatalog\Values\CustomerGroup\CustomerGroupQuery;
use Ibexa\Contracts\ProductCatalog\Values\CustomerGroup\Query\Criterion\CustomerGroupName;

$query = new CustomerGroupQuery(
    new CustomerGroupName('Whole', FieldValueCriterion::COMPARISON_STARTS_WITH)
);
```
