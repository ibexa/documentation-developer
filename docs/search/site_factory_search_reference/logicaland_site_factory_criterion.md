---
description: Site Factory LogicalAnd Criterion
month_change: true
---

# Site Factory LogicalAnd Criterion

The [`LogicalAnd` Site Factory Criterion](/api/php_api/php_api_reference/classes/Ibexa-Contracts-SiteFactory-Values-Query-Criterion-LogicalAnd.html) matches if all the provided Criteria match.

Only `SiteServiceInterface::loadSites()` supports this Criterion.
`PublicAccessServiceInterface::loadPublicAccesses()` ignores it and returns all public accesses.

## Arguments

- `criteria` - one or more Site Factory Criteria, as separate arguments

## Example

``` php
use Ibexa\Contracts\SiteFactory\Values\Query\Criterion;
use Ibexa\Contracts\SiteFactory\Values\Site\SiteQuery;

$query = new SiteQuery();
$query->criteria = new Criterion\LogicalAnd(
    new Criterion\MatchName('Shop'),
    new Criterion\MatchLanguages(['eng-GB']),
);
```
