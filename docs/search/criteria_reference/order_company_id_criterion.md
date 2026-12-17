---
description: Order CompanyId Search Criterion
month_change: true
---

# Order CompanyId Criterion

The [`CompanyIdCriterion` Search Criterion](/api/php_api/php_api_reference/classes/Ibexa-Contracts-OrderManagement-Value-Order-Query-Criterion-CompanyIdCriterion.html) searches for orders based on the ID of the company associated with the order.

## Arguments

- `value` - int or array of ints that represents the ID(s) of the company
- (optional) `operator` - one of the `FieldValueCriterion::COMPARISON_*` constants, default `COMPARISON_EQ`

## Example

### PHP

``` php
use Ibexa\Contracts\OrderManagement\Value\Order\OrderQuery;
use Ibexa\Contracts\OrderManagement\Value\Order\Query\Criterion\CompanyIdCriterion;

$query = new OrderQuery(
    new CompanyIdCriterion(57)
);
```

`CompanyIdCriterion` Criterion accepts also multiple values:

``` php
use Ibexa\Contracts\CoreSearch\Values\Query\Criterion\FieldValueCriterion;
use Ibexa\Contracts\OrderManagement\Value\Order\OrderQuery;
use Ibexa\Contracts\OrderManagement\Value\Order\Query\Criterion\CompanyIdCriterion;

$query = new OrderQuery(
    new CompanyIdCriterion([57, 58], FieldValueCriterion::COMPARISON_IN)
);
```
