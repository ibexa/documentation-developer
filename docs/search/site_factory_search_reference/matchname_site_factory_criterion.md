---
description: Site Factory MatchName Criterion
month_change: true
---

# Site Factory MatchName Criterion

The [`MatchName` Site Factory Criterion](/api/php_api/php_api_reference/classes/Ibexa-Contracts-SiteFactory-Values-Query-Criterion-MatchName.html) matches sites whose name contains the provided string.

A Site Factory site matches if its name contains the string.
A siteaccess from the `page_builder.siteaccess_list` configuration matches if its name contains the string, case-sensitive.

Only `SiteServiceInterface::loadSites()` supports this Criterion.
`PublicAccessServiceInterface::loadPublicAccesses()` ignores it and returns all public accesses.

## Arguments

- `name` - string that the site name must contain

## Example

``` php
use Ibexa\Contracts\SiteFactory\Values\Query\Criterion;
use Ibexa\Contracts\SiteFactory\Values\Site\SiteQuery;

$query = new SiteQuery();
$query->criteria = new Criterion\MatchName('Shop');
```
