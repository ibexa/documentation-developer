# Payment CreatedAt Sort Clause

Payment CreatedAt Sort Clause

Packages: Commerce SDK

The `CreatedAt` Sort Clause sorts search results by the date and time when the payment was created.

## Arguments

- (optional) `sortDirection` - `CreatedAt` constant, either `CreatedAt::SORT_ASC` or `CreatedAt::SORT_DESC`

## Example

```php
use Ibexa\Contracts\Payment\Payment\PaymentQuery;
use Ibexa\Contracts\Payment\Payment\Query\SortClause\CreatedAt;

$criteria = null;

$paymentQuery = new PaymentQuery(
    $criteria,
    [
        new CreatedAt(
            CreatedAt::SORT_ASC
        ),
    ]
);
```
