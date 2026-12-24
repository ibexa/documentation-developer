---
description: Shipment Order Search Criterion
month_change: true
---

# Shipment Order Criterion

The [`Order` Search Criterion](/api/php_api/php_api_reference/classes/Ibexa-Contracts-Shipping-Shipment-Query-Criterion-Order.html) searches for shipments based on the associated order.

## Arguments

- `value` - `OrderInterface` object or array of `OrderInterface` objects representing the associated order(s)

## Example

### PHP

``` php
use Ibexa\Contracts\OrderManagement\OrderServiceInterface;
use Ibexa\Contracts\Shipping\Shipment\Query\Criterion\Order;
use Ibexa\Contracts\Shipping\Shipment\ShipmentQuery;

/** @var OrderServiceInterface $orderService */
$order = $orderService->getOrder(4);

$query = new ShipmentQuery(
    new Order($order)
);
```
