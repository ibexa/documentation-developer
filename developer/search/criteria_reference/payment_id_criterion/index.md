# Payment Id Criterion

Payment Id Search Criterion

Packages: Commerce SDK

The `Id` Search Criterion searches for payments based on the payment ID.

## Arguments

- `id` - integer that represents the payment ID

## Example

### PHP

```php
use Ibexa\Contracts\Payment\Payment\PaymentQuery;
use Ibexa\Contracts\Payment\Payment\Query\Criterion\Id;

$query = new PaymentQuery(
    new Id(2)
);
```
