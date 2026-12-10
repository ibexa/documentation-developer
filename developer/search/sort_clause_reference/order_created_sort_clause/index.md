# Order Created Sort Clause

Order Created Sort Clause

Packages: Commerce SDK

The `Created` Sort Clause sorts search results by the date and time when the order was created.

## Arguments

- (optional) `sortDirection` - `Created` constant, either `Created::SORT_ASC` or `Created::SORT_DESC`

## Example

```php
use Ibexa\Contracts\OrderManagement\Value\Order\OrderQuery;
use Ibexa\Contracts\OrderManagement\Value\Order\Query\SortClause\Created;

$criteria = null;

$orderQuery = new OrderQuery(
    $criteria,
    [
        new Created(
            Created::SORT_ASC
        ),
    ]
);
```
