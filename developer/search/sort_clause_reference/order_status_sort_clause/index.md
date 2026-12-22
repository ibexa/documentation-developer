# Order Status Sort Clause

Order Status Sort Clause

Packages: Commerce SDK

The `Status` Sort Clause sorts search results by order status.

## Arguments

- (optional) `sortDirection` - `Status` constant, either `Status::SORT_ASC` or `Status::SORT_DESC`

## Example

```php
use Ibexa\Contracts\OrderManagement\Value\Order\OrderQuery;
use Ibexa\Contracts\OrderManagement\Value\Order\Query\SortClause\Status;

$criteria = null;

$orderQuery = new OrderQuery(
    $criteria,
    [
        new Status(
            Status::SORT_ASC
        ),
    ]
);
```
