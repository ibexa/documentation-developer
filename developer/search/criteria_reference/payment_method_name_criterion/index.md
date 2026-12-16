# Payment Method Name Criterion

Payment Method Name Search Criterion

Packages: Commerce SDK

The `Name` Search Criterion searches for payment methods based on the existing payment method name.

## Arguments

- `name` - string that represents the payment method name

## Example

### PHP

```php
use Ibexa\Contracts\Payment\PaymentMethod\PaymentMethodQuery;
use Ibexa\Contracts\Payment\PaymentMethod\Query\Criterion\Name;

$query = new PaymentMethodQuery(
    new Name('Credit Card')
);
```
