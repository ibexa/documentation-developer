# Shipment UpdatedAt Criterion

Shipment UpdatedAt Search Criterion

Packages: Commerce SDK

The `UpdatedAt` Search Criterion searches for shipments based on the date when their status was updated.

## Arguments

- `updatedAt` - date to be matched, provided as a `DateTimeInterface` object
- `operator` - optional operator string (EQ, GT, GTE, LT, LTE)

## Example

### PHP

```php
use Ibexa\Contracts\Shipping\Shipment\Query\Criterion\UpdatedAt;
use Ibexa\Contracts\Shipping\Shipment\ShipmentQuery;

$criteria = new UpdatedAt(
    new DateTime('2023-03-01'),
    'GTE'
);

$query = new ShipmentQuery($criteria);
```
