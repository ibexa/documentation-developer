# Payment Method Enabled Criterion

Payment Method Enabled Search Criterion

Packages: Commerce SDK

The `Enabled` Search Criterion searches for payment methods based on whether the payment method is enabled or not.

## Arguments

- `value` - whether the payment method is enabled

## Example

### PHP

```php
use Ibexa\Contracts\Payment\PaymentMethod\PaymentMethodQuery;
use Ibexa\Contracts\Payment\PaymentMethod\Query\Criterion\Enabled;

$query = new PaymentMethodQuery(
    new Enabled(true)
);
```
