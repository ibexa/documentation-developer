---
description: Region Search Criteria
month_change: true
---

# Region Search Criteria reference

Region Search Criteria are only supported by [Region Search (`RegionServiceInterface::findRegions`)](price_api.md#regions).

With these Criteria you can filter the regions defined in [configuration](product_catalog_configuration.md#vat-rates) by their identifier.

## Region Search Criteria

|Search Criterion|Search based on|
|-----|-----|
|[RegionIdentifierCriterion](regionidentifier_criterion.md)|Region identifier|

To combine several Criteria, use the [`LogicalAnd`](/api/php_api/php_api_reference/classes/Ibexa-Contracts-CoreSearch-Values-Query-Criterion-LogicalAnd.html) and [`LogicalOr`](/api/php_api/php_api_reference/classes/Ibexa-Contracts-CoreSearch-Values-Query-Criterion-LogicalOr.html) Criteria.

## Sort Clauses

Region Search doesn't support Sort Clauses.
Regions are returned in the order in which they're defined in configuration.
