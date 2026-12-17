---
description: Site Factory MatchTreeRootLocationIds Criterion
month_change: true
---

# Site Factory MatchTreeRootLocationIds Criterion

The [`MatchTreeRootLocationIds` Site Factory Criterion](/api/php_api/php_api_reference/classes/Ibexa-Contracts-SiteFactory-Values-Query-Criterion-MatchTreeRootLocationIds.html) matches public accesses whose tree root is one of the provided locations.

Only `PublicAccessServiceInterface::loadPublicAccesses()` supports this Criterion, and only as the Criterion of the query, not inside a `LogicalAnd`.
`SiteServiceInterface::loadSites()` throws a `NotImplementedException` when you use it.

## Arguments

- `treeRootLocationIds` - array of location IDs

## Example

``` php
use Ibexa\Contracts\SiteFactory\Values\Query\Criterion;
use Ibexa\Contracts\SiteFactory\Values\Site\SiteQuery;

$query = new SiteQuery();
$query->criteria = new Criterion\MatchTreeRootLocationIds([42, 43]);
```
