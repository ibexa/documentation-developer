---
description: Shipment Search Criteria
edition: commerce
---

# Shipment Search Criteria reference

Shipment Search Criteria are only supported by [Shipment Search (`ShipmentService::findShipments`)](shipment_api.md#get-multiple-shipments).

With these Criteria you can filter shipments by their shipment identifier, shipment creation date, shipment status, shipping method, and more.

## Shipment Search Criteria

|Search Criterion|Search based on|
|-----|-----|
|[CreatedAt](shipment_createdat_criterion.md)|Date and time when shipment was created|
|[Currency](shipment_currency_criterion.md)|Currency code|
|[Id](shipment_id_criterion.md)|Shipment ID|
|[Identifier](shipment_identifier_criterion.md)|Shipment identifier|
|[LogicalAnd](shipment_logicaland_criterion.md)|Logical AND criterion that matches if all the provided Criteria match|
|[LogicalOr](shipment_logicalor_criterion.md)|Logical OR criterion that matches if at least one of the provided Criteria matches|
|[Order](shipment_order_criterion.md)|Associated order|
|[Owner](shipment_owner_criterion.md)|Owner based on the user reference|
|[ShippingMethod](shipment_shipping_method_criterion.md)|Shipping method applied to the shipment|
|[Status](shipment_status_criterion.md)|Status of the shipment|
|[UpdatedAt](shipment_updatedat_criterion.md)|Date and time when status of the shipment was updated|
