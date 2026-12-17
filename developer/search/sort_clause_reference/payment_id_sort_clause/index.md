# Payment Id Sort Clause

Payment Id Sort Clause

Packages: Commerce SDK

The `Id` Sort Clause sorts search results by payment ID.

## Arguments

- (optional) `sortDirection` - `Id` constant, either `Id::SORT_ASC` or `Id::SORT_DESC`

## Example

```php
use Ibexa\Contracts\Payment\Payment\PaymentQuery;
use Ibexa\Contracts\Payment\Payment\Query\SortClause\Id;

$criteria = null;

$paymentQuery = new PaymentQuery(
    $criteria,
    [
        new Id(
            Id::SORT_ASC
        ),
    ]
);
```
