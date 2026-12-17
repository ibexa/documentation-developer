---
description: URL wildcard MatchAll Criterion
month_change: true
---

# URL wildcard MatchAll Criterion

The [`MatchAll` URL wildcard Criterion](/api/php_api/php_api_reference/classes/Ibexa-Contracts-Core-Repository-Values-Content-URLWildcard-Query-Criterion-MatchAll.html) matches all URL wildcards.

## Arguments

None.

## Example

``` php
use Ibexa\Contracts\Core\Repository\Values\Content\URLWildcard\Query\Criterion;
use Ibexa\Contracts\Core\Repository\Values\Content\URLWildcard\URLWildcardQuery;

$query = new URLWildcardQuery();
$query->filter = new Criterion\MatchAll();
```
