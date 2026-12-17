---
description: Site Factory Search Criteria
month_change: true
---

# Site Factory Search Criteria reference

Site Factory Search Criteria are supported by the following methods, which both take a [`SiteQuery`](/api/php_api/php_api_reference/classes/Ibexa-Contracts-SiteFactory-Values-Site-SiteQuery.html):

- [`SiteServiceInterface::loadSites()`](/api/php_api/php_api_reference/classes/Ibexa-Contracts-SiteFactory-Service-SiteServiceInterface.html#method_loadSites) returns the sites created with Site Factory,
  followed by the siteaccesses listed in the `page_builder.siteaccess_list` configuration.
- [`PublicAccessServiceInterface::loadPublicAccesses()`](/api/php_api/php_api_reference/classes/Ibexa-Contracts-SiteFactory-Service-PublicAccessServiceInterface.html#method_loadPublicAccesses) returns the public accesses of the sites created with Site Factory.

Set a Criterion as the `criteria` property of the `SiteQuery`, and use its `limit` (25 by default) and `offset` properties to paginate the results.
The default Criterion is [MatchAll](matchall_site_factory_criterion.md).

``` php
use Ibexa\Contracts\SiteFactory\Service\SiteServiceInterface;
use Ibexa\Contracts\SiteFactory\Values\Query\Criterion;
use Ibexa\Contracts\SiteFactory\Values\Site\SiteQuery;

/** @var SiteServiceInterface $siteService */
$query = new SiteQuery();
$query->criteria = new Criterion\MatchName('Shop');
$query->limit = 10;

$siteList = $siteService->loadSites($query);
```

|Search Criterion|Search based on|`loadSites()`|`loadPublicAccesses()`|
|-----|-----|:-----:|:-----:|
|[LogicalAnd](logicaland_site_factory_criterion.md)|All the provided Criteria match|&#10004;||
|[MatchAll](matchall_site_factory_criterion.md)|All sites or public accesses|&#10004;|&#10004;|
|[MatchLanguages](matchlanguages_site_factory_criterion.md)|Languages of the site|&#10004;||
|[MatchName](matchname_site_factory_criterion.md)|Name of the site|&#10004;||
|[MatchTreeRootLocationIds](matchtreerootlocationids_site_factory_criterion.md)|Tree root location of the public access||&#10004;|

## Sorting

Site Factory search doesn't support Sort Clauses.

- `loadSites()` returns the sites created with Site Factory by descending ID, so the most recently created first, then the siteaccesses in their configuration order.
- `loadPublicAccesses()` returns the public accesses by descending ID, so the most recently created first.
