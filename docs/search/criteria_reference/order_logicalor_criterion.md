---
description: Order LogicalOr Search Criterion
month_change: true
---

# Order LogicalOr Criterion

The [`LogicalOr` Search Criterion](/api/php_api/php_api_reference/classes/Ibexa-Contracts-OrderManagement-Value-Order-Query-Criterion-LogicalOr.html) matches orders if at least one of the provided Criteria matches.

## Arguments

- `criteria` - a set of Criteria combined by the logical operator

## Example

### PHP

``` php
use Ibexa\Contracts\OrderManagement\Value\Order\OrderQuery;
use Ibexa\Contracts\OrderManagement\Value\Order\Query\Criterion\CompanyIdCriterion;
use Ibexa\Contracts\OrderManagement\Value\Order\Query\Criterion\LogicalOr;
use Ibexa\Contracts\OrderManagement\Value\Order\Query\Criterion\StatusCriterion;

$query = new OrderQuery(
    new LogicalOr(
        new StatusCriterion('pending'),
        new CompanyIdCriterion(57)
    )
);
```
