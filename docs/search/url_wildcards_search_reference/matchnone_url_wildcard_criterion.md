---
description: URL wildcard MatchNone Criterion
month_change: true
---

# URL wildcard MatchNone Criterion

The [`MatchNone` URL wildcard Criterion](/api/php_api/php_api_reference/classes/Ibexa-Contracts-Core-Repository-Values-Content-URLWildcard-Query-Criterion-MatchNone.html) matches no URL wildcards.

## Arguments

None.

## Example

``` php
use Ibexa\Contracts\Core\Repository\Values\Content\URLWildcard\Query\Criterion;
use Ibexa\Contracts\Core\Repository\Values\Content\URLWildcard\URLWildcardQuery;

$query = new URLWildcardQuery();
$query->filter = new Criterion\MatchNone();
```
