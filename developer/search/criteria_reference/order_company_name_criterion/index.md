# Order CompanyName Criterion

Order CompanyName Search Criterion

Packages: Commerce SDK

The `CompanyNameCriterion` Search Criterion searches for orders based on the name of the company.

## Arguments

- `company_name` - string that represents a name of the company

## Example

### PHP

```php
use Ibexa\Contracts\OrderManagement\Value\Order\OrderQuery;
use Ibexa\Contracts\OrderManagement\Value\Order\Query\Criterion\CompanyNameCriterion;

$query = new OrderQuery(
    new CompanyNameCriterion('IBM')
);
```
