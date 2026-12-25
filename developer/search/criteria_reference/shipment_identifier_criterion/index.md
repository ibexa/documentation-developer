# Shipment Identifier Criterion

Shipment Identifier Search Criterion

Packages: Commerce SDK

The `Identifier` Search Criterion searches for shipments based on the shipment identifier.

## Arguments

- `identifier` - string that represents the shipment identifier

## Example

### PHP

```php
use Ibexa\Contracts\Shipping\Shipment\Query\Criterion\Identifier;
use Ibexa\Contracts\Shipping\Shipment\ShipmentQuery;

$query = new ShipmentQuery(
    new Identifier('f1t7z-3rb3rt')
);
```
