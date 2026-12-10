# Payment Method UpdatedAt Criterion

Payment Method UpdatedAt Search Criterion

Packages: Commerce SDK

The `UpdatedAt` Search Criterion searches for payment methods based on the date when their status was updated.

## Arguments

- `updatedAt` - date to be matched, provided as a `DateTimeInterface` object
- `operator` - optional operator string (EQ, GT, GTE, LT, LTE)

## Example

### PHP

```php
use Ibexa\Contracts\Payment\PaymentMethod\PaymentMethodQuery;
use Ibexa\Contracts\Payment\PaymentMethod\Query\Criterion\UpdatedAt;

$criteria = new UpdatedAt(
    new DateTime('2023-03-01')
);
$query = new PaymentMethodQuery($criteria);
```
