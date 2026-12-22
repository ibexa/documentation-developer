# Order Source Criterion

Order Source Search Criterion

Packages: Commerce SDK

The `SourceCriterion` Search Criterion searches for orders based on the source of the order.

## Arguments

- `source` - string that represents the source of the order

## Example

### PHP

```php
use Ibexa\Contracts\OrderManagement\Value\Order\OrderQuery;
use Ibexa\Contracts\OrderManagement\Value\Order\Query\Criterion\SourceCriterion;

$query = new OrderQuery(
    new SourceCriterion('local_shop')
);
```
