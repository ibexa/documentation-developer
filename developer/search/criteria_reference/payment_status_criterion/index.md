# Payment Status Criterion

Payment Status Search Criterion

Packages: Commerce SDK

The `Status` Search Criterion searches for payments based on payment status.

## Arguments

- `status` - string that represents the status of the payment, takes values defined in payment processing workflow

## Example

### PHP

```php
use Ibexa\Contracts\Payment\Payment\PaymentQuery;
use Ibexa\Contracts\Payment\Payment\Query\Criterion\Status;

$query = new PaymentQuery(
    new Status('failed')
);
```
