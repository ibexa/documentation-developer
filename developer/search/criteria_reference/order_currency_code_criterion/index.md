# Order CurrencyCode Criterion

Order CurrencyCode Search Criterion

Packages: Commerce SDK

The `CurrencyCodeCriterion` Search Criterion searches for orders based on the currency code.

## Arguments

- `currency_code` - string that represents a currency code

## Example

### PHP

```php
use Ibexa\Contracts\OrderManagement\Value\Order\OrderQuery;
use Ibexa\Contracts\OrderManagement\Value\Order\Query\Criterion\CurrencyCodeCriterion;

$query = new OrderQuery(
    new CurrencyCodeCriterion('USD')
);
```
