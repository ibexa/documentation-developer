---
description: Shipping Method Search Criteria
month_change: true
---

# Shipping Method Search Criteria reference

Shipping Method Search Criteria are only supported by [Shipping Method Search (`ShippingMethodServiceInterface::findShippingMethods`)](shipping_method_api.md#get-multiple-shipping-methods).

With these Criteria you can filter shipping methods by their identifier, name, type, region, and status.

## Shipping Method Search Criteria

|Search Criterion|Search based on|
|-----|-----|
|[IsShippingMethodEnabledCriterion](shipping_method_enabled_criterion.md)|Whether the shipping method is enabled|
|[ShippingMethodIdentifier](shipping_method_identifier_criterion.md)|Shipping method identifier|
|[ShippingMethodName](shipping_method_name_criterion.md)|Shipping method name|
|[ShippingMethodRegion](shipping_method_region_criterion.md)|Region where the shipping method is available|
|[ShippingMethodType](shipping_method_type_criterion.md)|Shipping method type|
