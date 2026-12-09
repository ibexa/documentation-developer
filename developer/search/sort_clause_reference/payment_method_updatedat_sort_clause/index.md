# Payment Method UpdatedAt Sort Clause

Payment Method UpdatedAt Sort Clause

Packages: Commerce SDK

The `UpdatedAt` Sort Clause sorts search results by the date and time when payment method status was updated.

## Arguments

- (optional) `sortDirection` - `UpdatedAt` constant, either `UpdatedAt::SORT_ASC` or `UpdatedAt::SORT_DESC`

## Example

```php
use Ibexa\Contracts\Payment\PaymentMethod\PaymentMethodQuery;
use Ibexa\Contracts\Payment\PaymentMethod\Query\SortClause\UpdatedAt;

$criteria = null;

$paymentMethodQuery = new PaymentMethodQuery(
    $criteria,
    [
        new UpdatedAt(
            UpdatedAt::SORT_DESC
        ),
    ]
);
```
