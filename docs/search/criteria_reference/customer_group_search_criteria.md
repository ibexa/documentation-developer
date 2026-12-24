---
description: Customer Group Search Criteria
month_change: true
---

# Customer Group Search Criteria reference

Customer Group Search Criteria are only supported by [Customer Group Search (`CustomerGroupServiceInterface::findCustomerGroups`)](/api/php_api/php_api_reference/classes/Ibexa-Contracts-ProductCatalog-CustomerGroupServiceInterface.html#method_findCustomerGroups).

With these Criteria you can filter customer groups by their identifier or name.

To search for content items, such as users, based on the customer group they belong to, use the [CustomerGroupId](customergroupid_criterion.md) content Search Criterion instead.

## Customer Group Search Criteria

|Search Criterion|Search based on|
|-----|-----|
|[CustomerGroupIdentifier](customer_group_identifier_criterion.md)|Customer group identifier|
|[CustomerGroupName](customer_group_name_criterion.md)|Customer group name|
