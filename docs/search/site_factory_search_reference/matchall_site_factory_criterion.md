---
description: Site Factory MatchAll Criterion
month_change: true
---

# Site Factory MatchAll Criterion

The [`MatchAll` Site Factory Criterion](/api/php_api/php_api_reference/classes/Ibexa-Contracts-SiteFactory-Values-Query-Criterion-MatchAll.html) matches all sites or public accesses. It's the default Criterion of a `SiteQuery`.

## Arguments

None.

## Example

``` php
use Ibexa\Contracts\SiteFactory\Values\Query\Criterion;
use Ibexa\Contracts\SiteFactory\Values\Site\SiteQuery;

$query = new SiteQuery();
$query->criteria = new Criterion\MatchAll();
```
