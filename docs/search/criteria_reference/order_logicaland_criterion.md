---
description: Order LogicalAnd Search Criterion
month_change: true
---

# Order LogicalAnd Criterion

The [`LogicalAnd` Search Criterion](/api/php_api/php_api_reference/classes/Ibexa-Contracts-OrderManagement-Value-Order-Query-Criterion-LogicalAnd.html) matches orders if all provided Criteria match.

## Arguments

- `criteria` - a set of Criteria combined by the logical operator

## Example

### PHP

``` php
use Ibexa\Contracts\OrderManagement\Value\Order\OrderQuery;
use Ibexa\Contracts\OrderManagement\Value\Order\Query\Criterion\CurrencyCodeCriterion;
use Ibexa\Contracts\OrderManagement\Value\Order\Query\Criterion\LogicalAnd;
use Ibexa\Contracts\OrderManagement\Value\Order\Query\Criterion\StatusCriterion;

$query = new OrderQuery(
    new LogicalAnd(
        new StatusCriterion('pending'),
        new CurrencyCodeCriterion('USD')
    )
);
```
