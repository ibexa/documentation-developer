# Order CustomerName Criterion

Order CustomerName Search Criterion

Packages: Commerce SDK

The `CustomerNameCriterion` Search Criterion searches for orders based on the name of the customer.

## Arguments

- `user_name` - string that represents a name of the customer

## Example

### PHP

```php
use Ibexa\Contracts\OrderManagement\Value\Order\OrderQuery;
use Ibexa\Contracts\OrderManagement\Value\Order\Query\Criterion\CustomerNameCriterion;

$query = new OrderQuery(
    new CustomerNameCriterion('john')
);
```
